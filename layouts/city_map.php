<?php
$mapTitle        = $mapTitle ?? 'City map';
$mapData         = $mapData ?? [];
$mapListSelector = $mapListSelector ?? '';
$mapItemSelector = $mapItemSelector ?? '';
$mapItemKeyAttr  = $mapItemKeyAttr ?? 'title';
?>
<aside class="card city-map" id="cityMapCard">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
        <h2 style="margin: 0;"><?= htmlspecialchars($mapTitle) ?></h2>
        <button type="button" class="link-btn" id="cityMapExpandBtn" aria-expanded="false">Full view</button>
    </div>
    <link rel="stylesheet" href="<?= $basePath ?>assets/maplibre/maplibre-gl.css">
    <style>
        .cdrrmo-grid { flex: 1; align-items: stretch; }
        .cdrrmo-grid .city-map { display: flex; flex-direction: column; height: 100%; }
        .cdrrmo-grid.map-expanded > div:first-child { display: none; }
        .cdrrmo-grid.map-expanded .city-map { grid-column: 1 / -1; }
    </style>
    <div id="cityMap" style="width: 100%; flex: 1; min-height: 340px; border-radius: 8px; border: 1px solid var(--border); overflow: hidden;"></div>
    <script>
        window.CITY_MAP_CONFIG = <?= json_encode([
            'items'        => $mapData,
            'listSelector' => $mapListSelector,
            'itemSelector' => $mapItemSelector,
            'keyAttr'      => $mapItemKeyAttr,
        ], JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    </script>
    <script type="module" src="<?= $basePath ?>assets/map/hazard-map.js?v=<?= filemtime(__DIR__ . '/../assets/map/hazard-map.js') ?>"></script>
</aside>
