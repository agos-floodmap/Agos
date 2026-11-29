<?php require __DIR__ . "/../../layouts/header.php"; ?>
<div class="app-shell">
    <?php require __DIR__ . "/../../layouts/sidebar.php"; ?>
    <div class="main-content">
        <?php require __DIR__ . "/../../layouts/topbar.php"; ?>
        <main class="content">
            <section class="page-head">
                <div>
                    <div class="crumb">CDRRMO / <span class="link-blue">Flood reports</span></div>
                    <h1>City Flood Reports</h1>
                </div>
                <div class="seg" role="group" aria-label="Filter reports">
                    <button class="seg-btn active" data-rfilter="all">All barangays</button>
                    <button class="seg-btn" data-rfilter="pending" id="pendingTab">Pending (<?= $pendingCount ?>)</button>
                    <button class="seg-btn" data-rfilter="verified">Verified</button>
                </div>
            </section>

            <section class="cdrrmo-grid">
                <div>
                    <div class="rlist" id="reportList">
                        <?php foreach ($reports as $r): ?>
                            <article class="rcard"
                                     data-status="<?= $r["status"] ?>"
                                     data-title="<?= htmlspecialchars($r["title"]) ?>"
                                     data-level="<?= $r["level"] ?>"
                                     data-road="<?= $r["road"] ?>"
                                     data-source="<?= $r["source"] ?>"
                                     data-time="<?= $r["time"] ?>"
                                     data-media="<?= $r["media"] ?>">
                                <div>
                                    <h3><?= htmlspecialchars($r["title"]) ?></h3>
                                    <p><strong class="mono"><?= $r["level"] ?></strong> | <?= $r["road"] ?></p>
                                    <p class="rcard-sub"><?= $r["source"] ?> | <?= $r["time"] ?> | <?= $r["media"] ?></p>
                                </div>
                                <div class="rcard-action">
                                    <button class="btn btn-primary" data-review>Review</button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <p class="empty card" id="reportEmpty" hidden></p>
                    <p class="foot-note">Reports from all barangays arrive in one city-wide list.</p>
                </div>

                <aside class="card city-map" id="cityMapCard">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                        <h2 style="margin: 0;">City map</h2>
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
                        window.CITY_REPORTS = <?= json_encode($reports, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
                    </script>
                    <script type="module" src="<?= $basePath ?>assets/map/hazard-map.js?v=<?= filemtime(__DIR__ . '/../../assets/map/hazard-map.js') ?>"></script>
                </aside>
            </section>
        </main>
    </div>
</div>
<?php require __DIR__ . "/../../layouts/footer.php"; ?>
