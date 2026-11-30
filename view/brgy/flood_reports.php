<?php require __DIR__ . "/../../layouts/header.php"; ?>
<div class="app-shell">
    <?php require __DIR__ . "/../../layouts/sidebar.php"; ?>
    <div class="main-content">
        <?php require __DIR__ . "/../../layouts/topbar.php"; ?>
        <main class="content">
            <section class="page-head">
                <div>
                    <div class="crumb">BARANGAY <?= e(strtoupper($barangay)) ?> / <span class="link-blue">Flood reports</span></div>
                    <h1>Barangay Flood Reports</h1>
                </div>
                <div class="seg" role="group" aria-label="Filter reports">
                    <button class="seg-btn active" data-rfilter="all">All reports</button>
                    <button class="seg-btn" data-rfilter="pending" id="pendingTab">Pending (<?= $pendingCount ?>)</button>
                    <button class="seg-btn" data-rfilter="verified">Verified</button>
                </div>
            </section>

            <section class="cdrrmo-grid">
                <div>
                    <div class="rlist" id="reportList">
                        <?php foreach ($reports as $r): ?>
                            <article class="rcard"
                                     data-status="<?= e($r["status"]) ?>"
                                     data-title="<?= e($r["title"]) ?>"
                                     data-level="<?= e($r["level"]) ?>"
                                     data-road="<?= e($r["road"]) ?>"
                                     data-source="<?= e($r["source"]) ?>"
                                     data-time="<?= e($r["time"]) ?>"
                                     data-media="<?= e($r["media"]) ?>">
                                <div>
                                    <h3><?= e($r["title"]) ?></h3>
                                    <p><strong class="mono"><?= e($r["level"]) ?></strong> | <?= e($r["road"]) ?></p>
                                    <p class="rcard-sub">
                                        <?= e($r["source"]) ?> | <?= e($r["time"]) ?> | <?= e($r["media"]) ?>
                                        <?php if (!empty($r['lat']) && !empty($r['lng'])): ?>
                                            | <span class="mono">GPS: <?= e($r['lat'] . ', ' . $r['lng']) ?></span>
                                        <?php else: ?>
                                            | <span class="mono">GPS: Live</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="rcard-action">
                                    <button class="btn btn-primary" data-review>Review</button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <p class="empty card" id="reportEmpty" hidden></p>
                    <p class="foot-note">Reports from Barangay <?= e($barangay) ?> residents and tanods arrive here for verification.</p>
                </div>

                <?php
                    $mapTitle        = "Barangay $barangay map";
                    $mapData         = $reports;
                    $mapListSelector = '#reportList';
                    $mapItemSelector = '.rcard';
                    $mapItemKeyAttr  = 'title';
                    require __DIR__ . '/../../layouts/city_map.php';
                ?>
            </section>
        </main>
    </div>
</div>
<?php require __DIR__ . "/../../layouts/footer.php"; ?>
