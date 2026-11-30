<?php require __DIR__ . "/../../layouts/header.php"; ?>
<div class="app-shell">
    <?php require __DIR__ . "/../../layouts/sidebar.php"; ?>
    <div class="main-content">
        <?php require __DIR__ . "/../../layouts/topbar.php"; ?>
        <main class="content">
            <section class="page-head">
                <div>
                    <div class="crumb">BARANGAY <?= e(strtoupper($barangay)) ?> / <span class="link-blue">Dashboard</span></div>
                    <h1><?= e(strtoupper('Welcome back, ' . ($user['name'] ?? 'Barangay'))) ?></h1>
                </div>
                <a class="btn btn-primary" href="<?= $basePath . $controllerPath ?>?page=alerts">Publish Barangay Alert</a>
            </section>

            <section class="dash-kpis">
                <a class="card kpi-card" href="<?= $basePath . $controllerPath ?>?page=flood_reports">
                    <span class="kpi-label">Pending Reports</span>
                    <strong class="kpi-value kpi-warn"><?= (int) $pendingCount ?></strong>
                    <span class="kpi-sub">Awaiting verification</span>
                </a>
                <a class="card kpi-card" href="<?= $basePath . $controllerPath ?>?page=hazard_map">
                    <span class="kpi-label">Affected Streets</span>
                    <strong class="kpi-value kpi-danger"><?= (int) $affectedCount ?></strong>
                    <span class="kpi-sub">Of <?= count($areas) ?> monitored</span>
                </a>
                <a class="card kpi-card" href="<?= $basePath . $controllerPath ?>?page=hazard_map">
                    <span class="kpi-label">Impassable Roads</span>
                    <strong class="kpi-value kpi-primary"><?= (int) $impassableCount ?></strong>
                    <span class="kpi-sub">Restricted or closed</span>
                </a>
                <a class="card kpi-card" href="<?= $basePath . $controllerPath ?>?page=alerts">
                    <span class="kpi-label">Alerts Sent</span>
                    <strong class="kpi-value kpi-success"><?= (int) $alertsSentCount ?></strong>
                    <span class="kpi-sub">Recent barangay advisories</span>
                </a>
            </section>

            <section class="dash-grid">
                <div class="card panel">
                    <div class="panel-head">
                        <h2>Recent Barangay Reports</h2>
                        <a class="link" href="<?= $basePath . $controllerPath ?>?page=flood_reports">View all</a>
                    </div>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>LOCATION</th>
                                    <th>WATER</th>
                                    <th>TIME</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($reports)): ?>
                                    <tr>
                                        <td colspan="4" class="empty">No flood reports yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($reports as $r): ?>
                                        <tr>
                                            <td>
                                                <strong><?= e($r['title']) ?></strong>
                                                <div class="dash-sub"><?= e($r['source']) ?></div>
                                            </td>
                                            <td class="mono"><?= e($r['level']) ?></td>
                                            <td><?= e($r['time']) ?></td>
                                            <td>
                                                <span class="status-tag <?= statusBadgeClass($r['status']) ?>">
                                                    <?= e(ucfirst($r['status'])) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card panel">
                    <div class="panel-head">
                        <h2>Streets &amp; Road Status</h2>
                        <a class="link" href="<?= $basePath . $controllerPath ?>?page=hazard_map">Manage</a>
                    </div>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>STREET OR AREA</th>
                                    <th>WATER</th>
                                    <th>ROAD STATUS</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($areas)): ?>
                                    <tr>
                                        <td colspan="4" class="empty">No streets or areas recorded.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($areas as $a): ?>
                                        <tr>
                                            <td><strong><?= e($a['area']) ?></strong></td>
                                            <td class="mono"><?= e($a['water']) ?></td>
                                            <td><?= e($a['road']) ?></td>
                                            <td>
                                                <span class="status-tag <?= statusBadgeClass($a['status']) ?>">
                                                    <?= e($a['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="card panel">
                <div class="panel-head">
                    <div>
                        <h2>Barangay Evacuation Centers &amp; Relief</h2>
                        <div class="dash-sub"><?= (int) $totalFamilies ?> evacuated families total · <?= (int) $openCenters ?> of <?= count($centers) ?> centers open</div>
                    </div>
                    <a class="link" href="<?= $basePath . $controllerPath ?>?page=evacuation_centers">Manage centers</a>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>EVACUATION CENTER</th>
                                <th>BARANGAY</th>
                                <th>TYPE</th>
                                <th>FAMILIES</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($centers as $c): ?>
                                <tr>
                                    <td><strong><?= e($c['name']) ?></strong></td>
                                    <td><?= e($c['barangay']) ?></td>
                                    <td><?= e($c['type']) ?></td>
                                    <td class="mono"><?= (int) $c['families'] ?> / <?= (int) $c['capacity'] ?></td>
                                    <td>
                                        <span class="status-tag <?= statusBadgeClass($c['status']) ?>">
                                            <?= e($c['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</div>
<?php require __DIR__ . "/../../layouts/footer.php"; ?>
