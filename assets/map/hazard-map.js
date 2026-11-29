/**
 * MapLibre GL JS integration (standalone module to keep existing layouts/scripts untouched).
 * - Imports named exports from ../maplibre/maplibre-gl.mjs and renders OpenStreetMap tiles.
 * - Plots window.CITY_REPORTS markers on #cityMap, flies to clicked report cards,
 *   and toggles the dashboard-area "Full view" layout via #cityMapExpandBtn.
 */
import * as maplibregl from '../maplibre/maplibre-gl.mjs';

function findCoords(item) {
    if (item.lng != null && item.lat != null) {
        return [Number(item.lng), Number(item.lat)];
    }
    return null;
}

const BALIWAG_BOUNDS = [
    [120.8499, 14.9068], // Southwest
    [120.9222, 15.0168], // Northeast
];

const BALIWAG_BOUNDARY_URL = new URL('./baliwag-boundary.geojson', import.meta.url).href;

function createOsmMap(container) {
    const map = new maplibregl.Map({
        container,
        style: {
            version: 8,
            sources: {
                osm: {
                    type: 'raster',
                    tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                    tileSize: 256,
                    attribution: '&copy; OpenStreetMap contributors',
                },
            },
            layers: [
                {
                    id: 'osm-tiles',
                    type: 'raster',
                    source: 'osm',
                },
            ],
        },
        bounds: BALIWAG_BOUNDS,
        fitBoundsOptions: { padding: 18 },
        minZoom: 11.5,
        maxBounds: [
            [120.835, 14.895], // Southwest (minimal surrounding margin)
            [120.938, 15.028], // Northeast (minimal surrounding margin)
        ],
    });

    map.on('load', () => {
        map.addSource('baliwag-boundary', {
            type: 'geojson',
            data: BALIWAG_BOUNDARY_URL,
        });

        map.addLayer({
            id: 'baliwag-outline',
            type: 'line',
            source: 'baliwag-boundary',
            paint: {
                'line-color': '#dc2626',
                'line-width': 2,
                'line-dasharray': [2, 2],
                'line-opacity': 0.85,
            },
        });
    });

    map.addControl(new maplibregl.NavigationControl(), 'top-right');
    return map;
}

function fitMapToCoords(map, coordsList) {
    if (!coordsList.length) return;
    if (coordsList.length === 1) {
        map.setCenter(coordsList[0]);
        map.setZoom(14.5);
        return;
    }
    const bounds = new maplibregl.LngLatBounds();
    coordsList.forEach((c) => bounds.extend(c));
    map.fitBounds(bounds, { padding: 48, maxZoom: 15, duration: 0 });
}

// 1. City map in view/cdrrmo/flood_reports.php
const cityMapEl = document.getElementById('cityMap');
if (cityMapEl) {
    const map = createOsmMap('cityMap');
    const reports = Array.isArray(window.CITY_REPORTS) ? window.CITY_REPORTS : [];
    const markers = new Map();

    reports.forEach((r) => {
        const coords = findCoords(r);
        if (!coords) return;

        const isPassable = (r.road || '').toLowerCase() === 'passable';
        const color = isPassable ? '#16a34a' : '#dc2626';
        const popup = new maplibregl.Popup({ offset: 22 }).setHTML(`
            <div style="font-family: Inter, sans-serif; font-size: 13px; line-height: 1.4;">
                <strong>${r.title}</strong><br>
                Water: <span>${r.level}</span><br>
                Road: <span>${r.road}</span><br>
                Status: <strong>${r.status}</strong>
            </div>
        `);

        const marker = new maplibregl.Marker({ color })
            .setLngLat(coords)
            .setPopup(popup)
            .addTo(map);

        markers.set(r.title, { marker, coords });
    });

    fitMapToCoords(map, Array.from(markers.values(), (m) => m.coords));

    if (typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(() => map.resize()).observe(cityMapEl);
    }

    const expandBtn = document.getElementById('cityMapExpandBtn');
    const grid = cityMapEl.closest('.cdrrmo-grid');
    if (expandBtn && grid) {
        expandBtn.addEventListener('click', () => {
            const expanded = grid.classList.toggle('map-expanded');
            expandBtn.textContent = expanded ? 'Exit full view' : 'Full view';
            expandBtn.setAttribute('aria-expanded', String(expanded));
            requestAnimationFrame(() => {
                map.resize();
                const coords = Array.from(markers.values(), (m) => m.coords);
                if (coords.length) {
                    fitMapToCoords(map, coords);
                } else {
                    map.fitBounds(BALIWAG_BOUNDS, { padding: 18, duration: 0 });
                }
            });
        });
    }

    const reportList = document.getElementById('reportList');
    if (reportList) {
        reportList.addEventListener('click', (e) => {
            const card = e.target.closest('.rcard');
            if (!card) return;
            const entry = markers.get(card.dataset.title);
            if (!entry) return;

            map.flyTo({ center: entry.coords, zoom: 15 });
            entry.marker.togglePopup();
        });
    }
}

// 2. Hazard map in view/cdrrmo/hazard_map.php
const hazardMapEl = document.getElementById('hazardMap');
if (hazardMapEl) {
    const map = createOsmMap('hazardMap');
    const rows = Array.isArray(window.HAZARD_ROWS) ? window.HAZARD_ROWS : [];
    const markers = new Map();

    rows.forEach((row) => {
        const coords = findCoords(row);
        if (!coords) return;

        const color = row.status === 'Affected' ? '#dc2626' : '#16a34a';
        const popup = new maplibregl.Popup({ offset: 25 }).setHTML(`
            <div style="font-family: Inter, sans-serif; font-size: 13px; line-height: 1.4;">
                <strong>${row.area}</strong><br>
                Water: <span>${row.water}</span><br>
                Road: <span>${row.road}</span><br>
                Status: <strong>${row.status}</strong>
            </div>
        `);

        const marker = new maplibregl.Marker({ color })
            .setLngLat(coords)
            .setPopup(popup)
            .addTo(map);

        markers.set(row.area, { marker, coords });
    });

    fitMapToCoords(map, Array.from(markers.values(), (m) => m.coords));

    const table = document.getElementById('arTable');
    if (table) {
        table.addEventListener('click', (e) => {
            const tr = e.target.closest('tbody tr');
            if (!tr) return;
            const entry = markers.get(tr.dataset.area);
            if (!entry) return;

            map.flyTo({ center: entry.coords, zoom: 15 });
            entry.marker.togglePopup();
        });
    }
}
