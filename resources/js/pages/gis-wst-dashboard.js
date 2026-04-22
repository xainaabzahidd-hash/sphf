import '../app.js';

//  previously written code without cluster
// const map = L.map("map", { center: [31.5, 70.0], zoom: 6 });

// // Base Layers
// const baseLayers = {
//   "Map": L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
//     attribution: '&copy; OpenStreetMap contributors'
//   }),
//   "Satellite": L.tileLayer("https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}", {
//     subdomains: ["mt0", "mt1", "mt2", "mt3"],
//     attribution: "&copy; Google Satellite"
//   })
// };
// baseLayers["Satellite"].addTo(map);
// L.control.layers(baseLayers).addTo(map);

// // ---------------- Map Controls ----------------
// // Reset Button
// const ResetControl = L.Control.extend({
//   options: { position: "topleft" },
//   onAdd: function () {
//     const container = L.DomUtil.create("div", "leaflet-control leaflet-bar p-0");
//     const btn = L.DomUtil.create("button", "reset-btn", container);
//     btn.type = "button";
//     btn.title = "Reset map view";
//     btn.innerHTML = "RESET";
//     btn.className = "bg-green-700 text-white px-3 py-1 m-1 rounded font-semibold shadow hover:bg-green-800";
//     L.DomEvent.disableClickPropagation(container);
//     L.DomEvent.on(btn, "click", function (e) {
//       e.preventDefault();
//       map.setView([31.5, 70.0], 6);
//       // Restore all WST marker icons
//       wstMarkers.forEach(m => m.setIcon(m.originalIcon));

//       // Clear all displayed details
//       const detailFields = [
//         '#totalWST',
//         '#zone_units',
//         '#district',
//         '#tehsil',
//         '#uc',
//         '#wst_name',
//         '#cca_acres',
//         '#storage_capacity_gallon',
//         '#design_discharge_lps',
//         '#commencement_date',
//         '#completion_date',
//         '#total_cost_rs',
//         '#govt_share_rs'
//       ];
//       detailFields.forEach(id => {
//         const el = document.querySelector(id);
//         if (el) el.textContent = '';
//       });

//     });
//     return container;
//   }
// });
// map.addControl(new ResetControl());

// // Active Layer Label
// const ActiveLayerControl = L.Control.extend({
//   options: { position: "topright" },
//   onAdd: function () {
//     const div = L.DomUtil.create("div", "leaflet-control active-layer p-2");
//     div.style.background = "rgba(255,255,255,0.9)";
//     div.style.marginRight = "5px";
//     div.style.marginTop = "5px";
//     div.style.borderRadius = "6px";
//     div.style.padding = "6px 8px";
//     div.style.boxShadow = "0 1px 4px rgba(0,0,0,0.3)";
//     div.style.fontWeight = "600";
//     div.style.fontSize = "13px";
//     div.innerHTML = "Layer: <span id='activeBaselayer'>Satellite</span>";
//     L.DomEvent.disableClickPropagation(div);
//     return div;
//   }
// });
// map.addControl(new ActiveLayerControl());

// map.on("baselayerchange", function (e) {
//   const labelEl = document.getElementById("activeBaselayer");
//   if (labelEl) labelEl.textContent = e.name || "Unknown";
// });

// // Fullscreen Button
// const FullscreenControl = L.Control.extend({
//   options: { position: "topleft" },
//   onAdd: function () {
//     const container = L.DomUtil.create("div", "leaflet-control leaflet-bar p-0");
//     const btn = L.DomUtil.create("button", "fullscreen-btn", container);
//     btn.type = "button";
//     btn.title = "Toggle Fullscreen";
//     btn.innerHTML = `
//       <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" 
//       stroke-width="2" stroke="currentColor" class="w-5 h-5">
//         <path stroke-linecap="round" stroke-linejoin="round" 
//         d="M3 8V5a2 2 0 0 1 2-2h3M21 8V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3M21 16v3a2 2 0 0 1-2 2h-3" />
//       </svg>`;
//     btn.className = "bg-blue-600 text-white p-2 m-1 rounded-lg shadow hover:bg-blue-700 transition flex items-center justify-center";
//     L.DomEvent.disableClickPropagation(container);
//     L.DomEvent.on(btn, "click", function (e) {
//       e.preventDefault();
//       const mapEl = document.getElementById("map");
//       if (!document.fullscreenElement) {
//         mapEl.requestFullscreen();
//       } else {
//         document.exitFullscreen();
//       }
//     });
//     return container;
//   }
// });
// map.addControl(new FullscreenControl());

// // ---------------- Marker Icons ----------------
// const liningIcons = {
//   1: L.divIcon({ className: "custom-dot custom-dot-blue", iconSize: [12, 12] }),
//   2: L.divIcon({ className: "custom-dot custom-dot-yellow", iconSize: [12, 12] }),
//   3: L.divIcon({ className: "custom-dot custom-dot-cyan", iconSize: [12, 12] }),
//   4: L.divIcon({ className: "custom-dot custom-dot-red", iconSize: [12, 12] }),
//   5: L.divIcon({ className: "custom-dot custom-dot-green", iconSize: [12, 12] }),
//   6: L.divIcon({ className: "custom-dot custom-dot-purple", iconSize: [12, 12] }),
// };

// // Custom marker styles
// const style = document.createElement("style");
// style.innerHTML = `
//   .custom-dot { display:block; width:12px; height:12px; border-radius:50%; border:2px solid #fff; box-shadow:0 0 2px rgba(0,0,0,0.3); }
//   .custom-dot-blue { background:#2563eb; }
//   .custom-dot-yellow { background:#f59e0b; }
//   .custom-dot-cyan { background:#00acc1; }
//   .custom-dot-red { background:#ef4444; }
//   .custom-dot-green { background:#10b981; }
//   .custom-dot-purple { background:#9333ea; }
//   .leaflet-tooltip { font-weight:600; font-size:16px; color:#111; background:rgba(255,255,255,0.9); border-radius:6px; padding:4px 6px; }
// `;
// style.innerHTML += `
//   .custom-dot-gray { background:#9ca3af; } /* Tailwind gray-400 */
// `;
// document.head.appendChild(style);

// // ---------------- WST Markers ----------------
// let wstMarkers = [];

// window.fetchWSTMarkersWithFilters = function (filters = {}, showLoader = true) {
//   // Remove previous markers
//   wstMarkers.forEach(marker => map.removeLayer(marker));
//   wstMarkers = [];

//   if (showLoader) {
//     $('#loading-overlay').fadeIn('fast');
//   }

//   $.ajax({
//     url: '/api/gis/wst/markers',
//     method: 'GET',
//     data: filters,
//     dataType: 'json',
//     success: function (res) {
//       if (res.success) {
//         $('#totalWST').text(res.totalWST);

//         res.data.forEach(marker => {
//           if (!marker.coordinates) return;
//           const coords = marker.coordinates.split(',').map(Number);
//           if (coords.some(c => isNaN(c))) {
//             console.warn('Invalid coordinates for marker', marker);
//             return;
//           }
//           const icon = liningIcons[marker.zone_id] || liningIcons[1];

//           const leafletMarker = L.marker(coords, { icon: icon })
//             .addTo(map)
//             .bindTooltip(`${marker.wst_name}<br>Zone: ${marker.zone_name}`, { direction: "top", offset: [0, -10] });

//           leafletMarker.originalIcon = icon;

//           // Click to fetch WST details
//           leafletMarker.on('click', function () {
//             fetchWatercourseDetails(marker.id);

//             wstMarkers.forEach(m => {
//               if (m !== leafletMarker) {
//                 m.setIcon(L.divIcon({
//                   className: 'custom-dot custom-dot-gray',
//                   iconSize: [12, 12]
//                 }));
//               } else {
//                 m.setIcon(m.originalIcon); // keep clicked marker color
//               }
//             });
//           });

//           wstMarkers.push(leafletMarker);
//         });
//       }
//       if (showLoader) {
//         $('#loading-overlay').fadeOut('slow');
//       }
//     },
//     error: function (err) {
//       console.error('Failed to fetch WST markers', err);
//     }
//   });
// };

// // ---------------- Initialize ----------------
// $(document).ready(function () {
//   // Initial load without filters
//   fetchWSTMarkersWithFilters({},true);

//   // Listen for filter changes from generic-filter.js
//   // if (typeof window.genericFilterChange === "function") {
//   //   window.genericFilterChange(filters => {
//   //     fetchWSTMarkersWithFilters(filters);
//   //   });
//   // }
// });


// function fetchWatercourseDetails(wSTId) {
//   $.ajax({
//     url: `/api/gis/wst/${wSTId}`,
//     method: 'GET',
//     success: function (res) {
//       if (res.success) {
//         console.log("reso", res);

//         const d = res.data;


//         const data = res.data;
//         // Display watercourse details as before
//         $('#zone_units').text(data.zone_units);
//         $('#district').text(data.district);
//         $('#tehsil').text(data.tehsil);
//         $('#uc').text(data.uc);
//         $('#wst_name').text(data.wst_name);
//         // $('#wua_president').text(data.wua_president);
//         $('#cca_acres').text(data.cca_acres);
//         $('#storage_capacity_gallon').text(data.storage_capacity_gallon);
//         $('#design_discharge_lps').text(data.design_discharge_lps);
//         $('#commencement_date').text(data.commencement_date);
//         $('#completion_date').text(data.completion_date);
//         $('#total_cost_rs').text(data.total_cost_rs);
//         $('#govt_share_rs').text(data.govt_share_rs);


//       }
//     },
//     error: function (err) {
//       console.error('Failed to fetch watercourse details', err);
//     }
//   });
// }




/* =========================
   Imports (Vite)
========================= */

import L from 'leaflet';
import 'leaflet.markercluster';

/* =========================
   Map Initialization
========================= */
const map = L.map("map", {
  center: [31.5, 70.0],
  zoom: 5
});

/* =========================
   Base Layers
========================= */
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
   Boundary Layer
========================= */
fetch('/maps/pk.geojson')
  .then(res => res.json())
  .then(data => {
    L.geoJSON(data, {
      style: {
        color: 'red',
        weight: 2,
        fillOpacity: 0.05
      }
    }).addTo(map);
  })
  .catch(err => console.error('Error loading Pakistan boundary:', err));

/* =========================
   Marker Icons
========================= */
const liningIcons = {
  1: L.divIcon({ className: "custom-dot custom-dot-blue", iconSize: [12, 12] }),
  2: L.divIcon({ className: "custom-dot custom-dot-yellow", iconSize: [12, 12] }),
  3: L.divIcon({ className: "custom-dot custom-dot-cyan", iconSize: [12, 12] }),
  4: L.divIcon({ className: "custom-dot custom-dot-red", iconSize: [12, 12] }),
  5: L.divIcon({ className: "custom-dot custom-dot-green", iconSize: [12, 12] }),
  6: L.divIcon({ className: "custom-dot custom-dot-purple", iconSize: [12, 12] })
};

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
}
`;
document.head.appendChild(style);

/* =========================
   WST Marker Cluster
========================= */
const wstCluster = L.markerClusterGroup({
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

    const dominantZone = Object.entries(zoneCount).sort((a,b) => b[1]-a[1])[0][0];
    const zoneColors = {
      blue: '#2563eb', yellow: '#f59e0b', cyan: '#00acc1',
      red: '#ef4444', green: '#10b981', purple: '#9333ea', gray: '#9ca3af'
    };
    const color = zoneColors[dominantZone] || '#2563eb';

    return L.divIcon({
      html: `<div class="custom-cluster" style="background:${color}">${cluster.getChildCount()}</div>`,
      className: '',
      iconSize: L.point(40, 40)
    });
  }
});
map.addLayer(wstCluster);

/* =========================
   Marker Array
========================= */
let wstMarkers = [];

/* =========================
   Fetch WST Markers
========================= */
window.fetchWSTMarkersWithFilters = function(filters = {}, showLoader = true) {
  // Remove previous markers
  wstCluster.clearLayers();
  wstMarkers = [];

  if (showLoader) $('#loading-overlay').fadeIn('fast');

 return $.get('/api/gis/wst/markers', filters, res => {
    if (res.success) {
      $('#totalWST').text(Number(res.totalWST).toLocaleString());

      const batch = [];
      res.data.forEach(m => {
        if (!m.coordinates) return;
        const coords = m.coordinates.split(',').map(Number);
        if (coords.some(isNaN)) return;

        const icon = liningIcons[m.zone_id] || liningIcons[1];
        const marker = L.marker(coords, { icon, title: m.wst_name || '' });

        // Save original icon
        marker.originalIcon = icon;

        // Tooltip for individual marker
        marker.bindTooltip(
          `<strong>WST:</strong> ${m.wst_name || 'N/A'}<br><strong>Zone:</strong> ${m.zone_name}`,
          { direction: "top", offset: [0, -10] }
        );

        // Click highlighting
        marker.on('click', () => {
          fetchWSTDetails(m.id);
          wstMarkers.forEach(x =>
            x !== marker
              ? x.setIcon(L.divIcon({ className: 'custom-dot custom-dot-gray', iconSize: [12, 12] }))
              : x.setIcon(x.originalIcon)
          );
        });

        wstMarkers.push(marker);
        batch.push(marker);
      });

      // Add new markers to cluster
      wstCluster.addLayers(batch);
    }

    if (showLoader) $('#loading-overlay').fadeOut('slow');
  }).fail(() => {
    console.error('Failed to load WST markers');
    $('#loading-overlay').fadeOut('fast');
  });
};

/* =========================
   Fetch WST Details
========================= */
function fetchWSTDetails(id) {
  $.get(`/api/gis/wst/${id}`, res => {
    if (!res.success) return;
    const d = res.data;
    $('#status').text(d.status);
    $('#zone_units').text(d.zone_units);
    $('#district').text(d.district);
    $('#tehsil').text(d.tehsil);
    $('#uc').text(d.uc);
    $('#wst_name').text(d.wst_name);
    $('#cca_acres').text(d.cca_acres);
    $('#storage_capacity_gallon').text(d.storage_capacity_gallon);
    $('#design_discharge_lps').text(d.design_discharge_lps);
    $('#commencement_date').text(d.commencement_date);
    $('#completion_date').text(d.completion_date);
    $('#total_cost_rs').text(d.total_cost_rs);
    $('#govt_share_rs').text(d.govt_share_rs);
  });
}

/* =========================
   Clear Details
========================= */
function clearDetails() {
  [
    '#zone_units', '#district', '#tehsil', '#uc', '#wst_name',
    '#cca_acres', '#storage_capacity_gallon', '#design_discharge_lps',
    '#commencement_date', '#completion_date', '#total_cost_rs', '#govt_share_rs', '#status'
  ].forEach(id => $(id).text('-'));
}

/* =========================
   Map Controls
========================= */
// Reset Control
const ResetControl = L.Control.extend({
  options: { position: "topleft" },
  onAdd() {
    const container = L.DomUtil.create("div", "leaflet-control leaflet-bar");
    const btn = L.DomUtil.create("button", "", container);
    btn.innerHTML = "RESET";
    btn.className = "bg-green-700 text-white px-3 py-1 m-1 rounded font-semibold shadow hover:bg-green-800";
    btn.onclick = () => {
      map.setView([31.5, 70.0], 5);
      wstMarkers.forEach(m => m.setIcon(m.originalIcon));
      clearDetails();
    };
    L.DomEvent.disableClickPropagation(container);
    return container;
  }
});
map.addControl(new ResetControl());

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
map.on("baselayerchange", e => {
  document.getElementById("activeBaselayer").textContent = e.name;
});

// Fullscreen Control
const FullscreenControl = L.Control.extend({
  options: { position: "topleft" },
  onAdd() {
    const container = L.DomUtil.create("div", "leaflet-control leaflet-bar");
    const btn = L.DomUtil.create("button", "", container);
    btn.className = "bg-blue-600 text-white p-2 m-1 rounded-lg shadow hover:bg-blue-700";
    btn.innerHTML = "⛶";
    btn.onclick = () => {
      const mapEl = document.getElementById("map");
      !document.fullscreenElement
        ? mapEl.requestFullscreen()
        : document.exitFullscreen();
    };
    L.DomEvent.disableClickPropagation(container);
    return container;
  }
});
map.addControl(new FullscreenControl);

/* =========================
   Initialize
========================= */
$(document).ready(() => {
  fetchWSTMarkersWithFilters({}, true);
});
