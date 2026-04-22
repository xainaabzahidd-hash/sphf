import '../app.js';
import L from 'leaflet';
import 'leaflet.markercluster';
import { debounce } from '../delayLoader.js';

/* =========================
Global Variables
========================= */
let selectedComponent = 'plinth';
let watercourseMarkers = [];
let watercourseMarkersData = [];
const selectedValues = {
  "District": [],
  "Tehsil": [],
  "Residence": [],
  "Search": []
};
const allDistricts = [], allTehsils = [], allResidences = [], allSearch = [];
const activeRequests = {};

/* =========================
Map Initialization
========================= */
const map = L.map("map", { center: [31.5, 70.0], zoom: 5 });

const baseLayers = {
  "Map": L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: '&copy; OpenStreetMap contributors'
  }),
  "Satellite": L.tileLayer("https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}", {
    subdomains: ["mt0", "mt1", "mt2", "mt3"],
    attribution: "&copy; Google Satellite"
  })
};
baseLayers["Map"].addTo(map);
L.control.layers(baseLayers).addTo(map);

/* =========================
   Map Controls
========================= */
// Reset
const ResetControl = L.Control.extend({
  options: { position: "topleft" },
  onAdd() {
    const container = L.DomUtil.create("div", "leaflet-control leaflet-bar");
    const btn = L.DomUtil.create("button", "", container);
    btn.innerHTML = "RESET";
    btn.className = "bg-green-700 text-white px-3 py-1 m-1 rounded font-semibold shadow hover:bg-green-800";
    btn.onclick = () => {
      // Reset map view to Sindh boundary
      if (sindhLayer) {
        map.fitBounds(sindhLayer.getBounds(), { padding: [20, 20] });
      }

      // Reset marker icons
      watercourseMarkers.forEach(m => m.setIcon(m.originalIcon));

      // Clear details panel
      clearDetails();
    };
    L.DomEvent.disableClickPropagation(container);
    return container;
  }
});
map.addControl(new ResetControl());

// Fullscreen
const FullscreenControl = L.Control.extend({
  options: { position: "topleft" },
  onAdd() {
    const container = L.DomUtil.create("div", "leaflet-control leaflet-bar");
    const btn = L.DomUtil.create("button", "", container);
    btn.className = "bg-blue-600 text-white p-2 m-1 rounded-lg shadow hover:bg-blue-700";
    btn.innerHTML = "⛶";
    btn.onclick = () => {
      const mapEl = document.getElementById("map");
      !document.fullscreenElement ? mapEl.requestFullscreen() : document.exitFullscreen();
    };
    L.DomEvent.disableClickPropagation(container);
    return container;
  }
});
map.addControl(new FullscreenControl());

// Active Layer Label
const ActiveLayerControl = L.Control.extend({
  options: { position: "topright" },
  onAdd() {
    const div = L.DomUtil.create("div", "leaflet-control");
    div.style.cssText = "background:rgba(255,255,255,.9);padding:6px 8px;border-radius:6px;font-weight:600;font-size:13px;";
    div.innerHTML = "Layer: <span id='activeBaselayer'>Map</span>";
    L.DomEvent.disableClickPropagation(div);
    return div;
  }
});
map.addControl(new ActiveLayerControl());
map.on("baselayerchange", e => document.getElementById("activeBaselayer").textContent = e.name);

/* =========================
Boundary
========================= */
let sindhLayer; // store the layer globally

fetch('/maps/Sindh.json')
  .then(res => res.json())
  .then(data => {
    sindhLayer = L.geoJSON(data, {
      style: { color: 'red', weight: 2, fillOpacity: 0.05 }
    }).addTo(map);

    // Zoom the map to fit the Sindh boundary on initial load
    map.fitBounds(sindhLayer.getBounds(), { padding: [20, 20] });
  })
  .catch(err => console.error('Error loading boundary:', err));

/* =========================
Marker Icons (Original dots)
========================= */
const liningIcons = {
  1: L.divIcon({ className: "custom-dot custom-dot-blue", iconSize: [12, 12] }),
  2: L.divIcon({ className: "custom-dot custom-dot-yellow", iconSize: [12, 12] }),
  3: L.divIcon({ className: "custom-dot custom-dot-cyan", iconSize: [12, 12] }),
  4: L.divIcon({ className: "custom-dot custom-dot-red", iconSize: [12, 12] }),
  5: L.divIcon({ className: "custom-dot custom-dot-green", iconSize: [12, 12] }),
  6: L.divIcon({ className: "custom-dot custom-dot-purple", iconSize: [12, 12] })
};

// Inject marker & cluster styles
const style = document.createElement("style");
style.innerHTML = `
.custom-dot{width:12px;height:12px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 2px rgba(0,0,0,.3)}
.custom-dot-blue{background:#2563eb}
.custom-dot-yellow{background:#f59e0b}
.custom-dot-cyan{background:#00acc1}
.custom-dot-red{background:#ef4444}
.custom-dot-green{background:#10b981}
.custom-dot-purple{background:#9333ea}
.custom-dot-gray{background:#9ca3af}
.custom-cluster{
width:40px;height:40px;border-radius:50%;
color:white;font-weight:bold;text-align:center;
display:flex;justify-content:center;align-items:center;
box-shadow:0 0 2px rgba(0,0,0,.3);font-size:14px;
}`;
document.head.appendChild(style);

/* =========================
Cluster Layer
========================= */
const watercourseCluster = L.markerClusterGroup({
  chunkedLoading: true,
  chunkInterval: 200,
  chunkDelay: 50,
  showCoverageOnHover: false,
  spiderfyOnMaxZoom: true,
  disableClusteringAtZoom: 14,
  iconCreateFunction: cluster => {
    const markers = cluster.getAllChildMarkers();
    const zoneCount = {};
    markers.forEach(m => {
      const zoneId = m.originalIcon?.options?.className.match(/custom-dot-(\w+)/)?.[1] || 'blue';
      zoneCount[zoneId] = (zoneCount[zoneId] || 0) + 1;
    });
    const dominantZone = Object.entries(zoneCount).sort((a, b) => b[1] - a[1])[0][0];
    const zoneColors = { blue: '#2563eb', yellow: '#f59e0b', cyan: '#00acc1', red: '#ef4444', green: '#10b981', purple: '#9333ea', gray: '#9ca3af' };
    const color = zoneColors[dominantZone] || '#2563eb';
    return L.divIcon({
      html: `<div class="custom-cluster" style="background:${color}">${cluster.getChildCount()}</div>`,
      className: '',
      iconSize: L.point(40, 40)
    });
  }
});
map.addLayer(watercourseCluster);

/* =========================
Helper Functions
========================= */
function clearDetails() {
  ['#uuid','#status', '#district', '#tehsil', '#residence', '#beneficiary_name', '#cnic', '#latitude', '#longitude'].forEach(id => $(id).text('-'));
}

function renderMarkers(data) {
  watercourseCluster.clearLayers();
  watercourseMarkers = [];
  data.forEach(m => {
    if (!m.latitude || !m.longitude) return;
    const marker = L.marker([Number(m.latitude), Number(m.longitude)], { icon: liningIcons[5] });
    marker.originalIcon = liningIcons[5];
    marker.bindTooltip(
      `<strong>Beneficiary:</strong> ${m.beneficiary_name ?? '-'}<br>
   <strong>District:</strong> ${m.district ?? '-'}<br>
   <strong>Tehsil:</strong> ${m.tehsil ?? '-'}`,
      { direction: "top", offset: [0, -10] } // optional, moves tooltip above marker
    );

    marker.on('click', () => fetchComponentDetails(m.id));
    watercourseMarkers.push(marker);
  });
  watercourseCluster.addLayers(watercourseMarkers);
  const fmt = n => Number(n || 0).toLocaleString('en-US');
  $('#totalWatercourse').text(fmt(data.length));
}

/* =========================
Fetch & Render Component Details
========================= */
function fetchComponentDetails(id) {
  $.get(`/api/gis/${selectedComponent}/${id}`, res => {
    if (!res.success) return;
    const d = res.data;
    clearDetails();
    $('#uuid').text(d.uuid ?? '-');
    $('#status').text(d.status ?? '-');
    $('#district').text(d.district ?? '-');
    $('#tehsil').text(d.tehsil ?? '-');
    $('#residence').text(d.residence ?? '-');
    $('#beneficiary_name').text(d.beneficiary_name ?? '-');
    $('#cnic').text(d.cnic ?? '-');
    $('#latitude').text(d.latitude ?? '-');
    $('#longitude').text(d.longitude ?? '-');
  });
}

/* =========================
Filters & Dropdowns
========================= */
function getSelected(title) {
  const $menuItem = $(`.kt-menu-title:contains(${title})`).closest(".kt-menu-item");
  const $items = $menuItem.find(".dropdown-list input.filter-item");
  const $checked = $items.filter(":checked");
  if ($checked.length === $items.length) return [];
  return $checked.map((i, el) => $(el).val()).get();
}

function populateDropdown(title, items = [], labelKey = "name", valueKey = "id") {
  const $menuItem = $(`.kt-menu-title:contains(${title})`).closest('.kt-menu-item');
  const $list = $menuItem.find('.dropdown-list');
  $list.empty();

  const prefix = title.toLowerCase();
  $list.append(`<li class="flex items-center px-3 py-2"><input id="${prefix}-all" type="checkbox" class="filter-all"><label for="${prefix}-all" class="ms-2 text-gray-700">Select All</label></li>`);

  $.each(items, (index, item) => {
    const inputId = `${prefix}-${index}`;
    $list.append(`<li class="flex items-center px-3 py-2"><input type="checkbox" id="${inputId}" value="${item[valueKey]}" class="filter-item" checked><label for="${inputId}" class="ms-2 text-gray-700">${item[labelKey]}</label></li>`);
  });

  const $all = $(`#${prefix}-all`);
  const $items = $list.find(".filter-item");
  $all.prop("checked", $items.length && $items.filter(":checked").length === $items.length);

  $all.on("change", () => debounce('filters', () => {
    selectedValues[title] = $all.is(":checked") ? [] : getSelected(title);
    fetchFiltersFromBackend(title);
    fetchMarkersWithFilters();
  }));

  $items.on("change", () => debounce('filters', () => {
    selectedValues[title] = getSelected(title);
    fetchFiltersFromBackend(title);
    fetchMarkersWithFilters();
  }));
}

function preserveAndPopulate(title, items, labelKey = "name", valueKey = "id") {
  const prevSelected = (selectedValues[title] || []).map(String);
  populateDropdown(title, items, labelKey, valueKey);
  const validIds = items.map(i => String(i[valueKey]));
  selectedValues[title] = prevSelected.filter(v => validIds.includes(v));
}

/* =========================
Fetch Filters from Backend
========================= */
let filterRequestCounter = 0;
function fetchFiltersFromBackend(changedFilter) {
  const currentRequest = ++filterRequestCounter;
  return $.get('/api/gis/filters', selectedValues, res => {
    if (!res.success) return;
    if (currentRequest !== filterRequestCounter) return;

    allDistricts.splice(0, allDistricts.length, ...(res.data.districts || []).map(d => ({ id: d, name: d })));
    allTehsils.splice(0, allTehsils.length, ...(res.data.tehsils || []).map(t => ({ id: t, name: t })));
    allResidences.splice(0, allResidences.length, ...(res.data.residences || []).map(r => ({ id: r, name: r })));
    allSearch.splice(0, allSearch.length, ...(res.data.searches || []).map(s => ({ id: s, name: s })));

    switch (changedFilter) {
      case "District":
        preserveAndPopulate("Tehsil", allTehsils);
        preserveAndPopulate("Residence", allResidences);
        preserveAndPopulate("Search", allSearch);
        break;
      case "Tehsil":
        preserveAndPopulate("Residence", allResidences);
        preserveAndPopulate("Search", allSearch);
        break;
      default:
        preserveAndPopulate("District", allDistricts);
        preserveAndPopulate("Tehsil", allTehsils);
        preserveAndPopulate("Residence", allResidences);
        preserveAndPopulate("Search", allSearch);
        break;
    }
  });
}

/* =========================
Fetch Markers
========================= */
function fetchMarkersWithFilters() {
  watercourseCluster.clearLayers();
  watercourseMarkers = [];
  $.get(`/api/gis/${selectedComponent}/markers`, selectedValues, res => {
    if (!res.success) return;
    watercourseMarkersData.splice(0, watercourseMarkersData.length, ...res.data);
    renderMarkers(res.data);
  });
}

/* =========================
Component Selection Click
========================= */
$(document).on('click', '.gis-item', function (e) {
  e.preventDefault();
  selectedComponent = $(this).data('type');
  $('.gis-item').removeClass('active-component');
  $(this).addClass('active-component');
  $('#totalWatercourse').prev('h3').text('TOTAL ' + selectedComponent.toUpperCase());
  watercourseCluster.clearLayers();
  watercourseMarkers = [];
  clearDetails();
  Object.keys(selectedValues).forEach(k => selectedValues[k] = []);
  fetchFiltersFromBackend();
  fetchMarkersWithFilters();
});

/* =========================
Reset Filters
========================= */
$('#reset-filters').on('click', () => {
  Object.keys(selectedValues).forEach(k => selectedValues[k] = []);
  fetchFiltersFromBackend();
  fetchMarkersWithFilters();
});

/* =========================
Initial Load
========================= */
$(document).ready(() => {
  fetchFiltersFromBackend();
  fetchMarkersWithFilters();
});