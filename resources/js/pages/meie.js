import '../app.js';
import { renderStackedBarChart, renderDistrictHorizontalChart } from '../charts/bar-chart.js';


import L from 'leaflet';
import 'leaflet.markercluster';
let map = null;          // global map reference
let meieCharts = {};

let meieMarkerCluster = null;
let meieMarkers = [];

// Destroy charts
function destroyMEIEChart(id) {
    if (meieCharts[id]) {
        meieCharts[id].destroy();
        delete meieCharts[id];
    }
    const container = document.querySelector(`#${id}`);
    if (container) container.innerHTML = '';
}

// Initialize map safely
export function initMEIEMap() {
    const mapEl = document.getElementById('map');
    if (!mapEl) return;           // container not found
    if (map) return;              // already initialized

    map = L.map(mapEl, { center: [31.5, 70.0], zoom: 5 });

    const baseLayers = {
        "Map": L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", { attribution: '&copy; OpenStreetMap contributors' }),
        "Satellite": L.tileLayer("https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}", { subdomains: ["mt0", "mt1", "mt2", "mt3"], attribution: "&copy; Google Satellite" })
    };

    baseLayers["Map"].addTo(map);
    L.control.layers(baseLayers).addTo(map);


    // Boundary

    fetch('/maps/pk.geojson')
        .then(res => res.json())
        .then(data => {
            const pakistanBoundary = L.geoJSON(data, {
                style: {
                    color: 'red',
                    weight: 2,
                    fillOpacity: 0.05
                }
            }).addTo(map);
        })
        .catch(err => console.error('Error loading Pakistan boundary:', err));
    const ResetControl = L.Control.extend({
        options: { position: "topleft" },
        onAdd() {
            const container = L.DomUtil.create("div", "leaflet-control leaflet-bar");
            const btn = L.DomUtil.create("button", "", container);
            btn.innerHTML = "RESET";
            btn.className = "bg-green-700 text-white px-3 py-1 m-1 rounded font-semibold shadow hover:bg-green-800";
            btn.onclick = () => {
                map.setView([31.5, 70.0], 5);
                meieMarkers.forEach(m => m.setIcon(m.originalIcon));
            };
            L.DomEvent.disableClickPropagation(container);
            return container;
        }
    });
    map.addControl(new ResetControl());

    // Marker CSS
    const style = document.createElement("style");
    style.innerHTML = `
        .custom-dot { display:block; width:12px; height:12px; border-radius:50%; border:2px solid #fff; box-shadow:0 0 2px rgba(0,0,0,0.3); }
        .custom-dot-blue { background:#2563eb; }
        .custom-dot-yellow { background:#f59e0b; }
        .custom-dot-orange { background:#FBB021; }
        .custom-dot-cyan { background:#00acc1; }
        .custom-dot-green { background:#2e7d32; }
        .custom-dot-gray { background:#777; }
        .leaflet-tooltip { font-weight:600; font-size:14px; color:#111; background:rgba(255,255,255,0.9); border-radius:6px; padding:4px 8px; }
    `;
    document.head.appendChild(style);
}

export function fetchMEIEMarkersWithFilters(filters = {}, showLoader = true) {
    initMEIEMap();
    if (!map) return;

    // 🔥 REMOVE OLD CLUSTER COMPLETELY
    if (meieMarkerCluster) {
        map.removeLayer(meieMarkerCluster);
        meieMarkerCluster.clearLayers();
        meieMarkerCluster = null;
    }
    meieMarkers = [];

    // 🔥 DESTROY OLD CHARTS
    destroyMEIEChart('activity');
    destroyMEIEChart('year');
    destroyMEIEChart('district');

    // 🔥 CREATE NEW CLUSTER
    meieMarkerCluster = L.markerClusterGroup({
        chunkedLoading: true,
        chunkInterval: 200,
        chunkDelay: 50,
        showCoverageOnHover: false,
        spiderfyOnMaxZoom: true,
        disableClusteringAtZoom: 14,
        iconCreateFunction: cluster => {
            const markers = cluster.getAllChildMarkers();
            const typeCount = {};

            markers.forEach(m => {
                const type = m.surveyType || 'default';
                typeCount[type] = (typeCount[type] || 0) + 1;
            });

            const dominantType = Object.entries(typeCount)
                .sort((a, b) => b[1] - a[1])[0][0];

            const colors = {
                'baseline-i': '#2563eb',
                'baseline-ii': '#f59e0b',
                'baseline-iii': '#FBB021',
                'monitoring': '#00acc1',
                'post-impact': '#2e7d32',
                'default': '#777'
            };

            return L.divIcon({
                html: `<div class="custom-cluster" style="background:${colors[dominantType] || '#2563eb'}">
                        ${cluster.getChildCount()}
                       </div>`,
                className: '',
                iconSize: L.point(40, 40)
            });
        }
    });

    if (showLoader) $('#loading-overlay').fadeIn('fast');

   return $.ajax({
        url: '/api/meie/fetch',
        type: 'GET',
        data: filters,
        dataType: 'json',
        success(res) {
            if (!res.success) return;

            // ✅ CHARTS (fresh instances)
            meieCharts.activity = renderStackedBarChart(
                "#stackedBarChart_activit",
                res.data,
                ['#1E5BBE', '#58B2F1', '#FBB021', '#2e7d32', '#ff9800'],
                res.phases
            );

            meieCharts.year = renderStackedBarChart(
                "#stackedBarChart_year",
                res.yearWiseProgress,
                ['#126c01', '#00acc1', '#d32f2f', '#f66d00'],
                res.financialYears
            );

            meieCharts.district = renderDistrictHorizontalChart(
                "#districtHorizontalChart",
                res.districts,
                res.districtTotals,
                '#008FFB'
            );

            // ✅ MAP MARKERS
            const surveyIcons = {
                "baseline-i": L.divIcon({ className: "custom-dot custom-dot-blue", iconSize: [12, 12] }),
                "baseline-ii": L.divIcon({ className: "custom-dot custom-dot-yellow", iconSize: [12, 12] }),
                "baseline-iii": L.divIcon({ className: "custom-dot custom-dot-orange", iconSize: [12, 12] }),
                "monitoring": L.divIcon({ className: "custom-dot custom-dot-cyan", iconSize: [12, 12] }),
                "post-impact": L.divIcon({ className: "custom-dot custom-dot-green", iconSize: [12, 12] }),
                "default": L.divIcon({ className: "custom-dot custom-dot-gray", iconSize: [12, 12] })
            };

            (res.mapData || []).forEach(p => {
                const lat = parseFloat(p.latitude);
                const lng = parseFloat(p.longitude);
                if (isNaN(lat) || isNaN(lng)) return;

                const key = p.survey_type?.toLowerCase().replace(/\s+/g, '-') ?? 'default';

                const marker = L.marker([lat, lng], {
                    icon: surveyIcons[key] || surveyIcons.default
                }).bindTooltip(
                    `<strong>${p.scheme_name ?? 'No Name'}</strong><br>
                     Survey Type: ${p.survey_type ?? 'N/A'}`,
                    { direction: "top", offset: [0, -10] }
                );

                marker.surveyType = key;
                meieMarkers.push(marker);
                meieMarkerCluster.addLayer(marker);
            });

            map.addLayer(meieMarkerCluster);
        },
        complete() {
            if (showLoader) $('#loading-overlay').fadeOut('slow');
        }
    });
}



$(document).ready(function () {
    if (document.querySelector('[data-is-meie-dashboard="true"]')) {
        fetchMEIEMarkersWithFilters({}, true);
    }
});
