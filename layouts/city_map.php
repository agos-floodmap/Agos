<?php
$mapTitle        = $mapTitle ?? 'City map';
$mapData         = $mapData ?? [];
$mapListSelector = $mapListSelector ?? '';
$mapItemSelector = $mapItemSelector ?? '';
$mapItemKeyAttr  = $mapItemKeyAttr ?? 'title';
?>
<aside class="card city-map" id="cityMapCard">
    <div class="city-map-head">
        <h2><?= htmlspecialchars($mapTitle) ?></h2>
        <button type="button" class="link-btn" id="cityMapExpandBtn" aria-expanded="false">Full view</button>
    </div>
    <link rel="stylesheet" href="<?= $basePath ?>assets/maplibre/maplibre-gl.css">
    <div id="cityMap" class="city-map-canvas"></div>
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
