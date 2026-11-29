/**
 * MapLibre GL JS integration (reusable module via layouts/city_map.php).
 * - Imports named exports from ../maplibre/maplibre-gl.mjs and renders OpenStreetMap tiles.
 * - Reads window.CITY_MAP_CONFIG, plots markers with lng/lat on #cityMap,
 *   flies to clicked list/table rows, and toggles dashboard "Full view".
 */
import * as maplibregl from '../maplibre/maplibre-gl.mjs';

const BALIWAG_BOUNDS = [
    [120.8499, 14.9068], // Southwest
    [120.9222, 15.0168], // Northeast
];

const BALIWAG_BOUNDARY_URL = new URL('./baliwag-boundary.geojson', import.meta.url).href;

function findCoords(item) {
    if (item && item.lng != null && item.lat != null) {
        return [Number(item.lng), Number(item.lat)];
    }
    return null;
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

function createOsmMap(container) {
    const map = new maplibregl.Map({
        container,
        style: {
            version: 8,
            sources: {
                street: {
                    type: 'raster',
                    tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                    tileSize: 256,
                    attribution: '&copy; OpenStreetMap contributors',
                },
            },
            layers: [
                { id: 'layer-street', type: 'raster', source: 'street' },
            ],
        },
        bounds: BALIWAG_BOUNDS,
        fitBoundsOptions: { padding: 18 },
        minZoom: 11.5,
        maxBounds: [
            [120.835, 14.895],
            [120.938, 15.028],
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

function isPositiveStatus(item) {
    const road = (item.road || '').toLowerCase();
    return road === 'passable' || item.status === 'Cleared';
}

function buildPopupHtml(item) {
    const title = item.title || item.area || '';
    const water = item.level || item.water || '';
    const road  = item.road || '';
    const status = item.status || '';
    return `
        <div style="font-family: Inter, sans-serif; font-size: 13px; line-height: 1.4;">
            <strong>${title}</strong><br>
            Water: <span>${water}</span><br>
            Road: <span>${road}</span><br>
            Status: <strong>${status}</strong>
        </div>
    `;
}

function initCityMap() {
    const mapEl = document.getElementById('cityMap');
    if (!mapEl) return;

    const config  = window.CITY_MAP_CONFIG || {};
    const items   = Array.isArray(config.items) ? config.items : [];
    const map     = createOsmMap('cityMap');
    const markers = new Map();

    items.forEach((item) => {
        const coords = findCoords(item);
        if (!coords) return;

        const color  = isPositiveStatus(item) ? '#16a34a' : '#dc2626';
        const popup  = new maplibregl.Popup({ offset: 22 }).setHTML(buildPopupHtml(item));
        const marker = new maplibregl.Marker({ color })
            .setLngLat(coords)
            .setPopup(popup)
            .addTo(map);

        const key = item.title || item.area || '';
        if (key) markers.set(key, { marker, coords });
    });

    fitMapToCoords(map, Array.from(markers.values(), (m) => m.coords));

    if (typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(() => map.resize()).observe(mapEl);
    }

    const expandBtn = document.getElementById('cityMapExpandBtn');
    const grid = mapEl.closest('.cdrrmo-grid');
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

    if (config.listSelector && config.itemSelector) {
        const listEl = document.querySelector(config.listSelector);
        if (listEl) {
            listEl.addEventListener('click', (e) => {
                const row = e.target.closest(config.itemSelector);
                if (!row) return;
                const key = row.dataset[config.keyAttr || 'title'];
                const entry = markers.get(key);
                if (!entry) return;

                map.flyTo({ center: entry.coords, zoom: 15 });
                entry.marker.togglePopup();
            });
        }
    }
}

initCityMap();
