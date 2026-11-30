<?php require __DIR__ . "/../../layouts/header.php"; ?>
<div class="app-shell">
    <?php require __DIR__ . "/../../layouts/sidebar.php"; ?>
    <div class="main-content">
        <?php require __DIR__ . "/../../layouts/topbar.php"; ?>
        <main class="content">
            <section class="page-head">
                <div>
                    <div class="crumb">BARANGAY <?= e(strtoupper($barangay)) ?> / <span class="link-blue">Records</span></div>
                    <h1>Barangay Flood Records</h1>
                </div>
            </section>

            <section class="card panel">
                <div class="filters-row">
                    <div class="field">
                        <label for="rBrgy">Street / Purok</label>
                        <select id="rBrgy" class="select">
                            <option value="">All locations</option>
                            <?php foreach ($places as $p): ?>
                                <option><?= e($p) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="rFrom">From</label>
                        <input type="date" id="rFrom" class="input" value="2026-10-01">
                    </div>
                    <div class="field">
                        <label for="rTo">To</label>
                        <input type="date" id="rTo" class="input" value="2026-11-19">
                    </div>
                    <div class="field">
                        <label for="rStatus">Report status</label>
                        <select id="rStatus" class="select">
                            <option value="">All</option>
                            <option>Verified</option>
                            <option>Rejected</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" id="rSearch">Search</button>
                </div>

                <div class="table-wrap">
                    <table class="table" id="rTable">
                        <thead>
                            <tr>
                                <th>Date and time</th>
                                <th>Location</th>
                                <th>Water</th>
                                <th>Road</th>
                                <th>Report</th>
                                <th>Alert</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr data-place="<?= e($r["place"]) ?>"
                                    data-date="<?= e($r["date"]) ?>"
                                    data-report="<?= e($r["report"]) ?>">
                                    <td><?= e($r["label"]) ?></td>
                                    <td><strong><?= e($r["place"]) ?></strong></td>
                                    <td class="mono"><?= e($r["water"]) ?></td>
                                    <td><?= e($r["road"]) ?></td>
                                    <td><span class="status-tag st-<?= strtolower($r["report"]) ?>"><?= e($r["report"]) ?></span></td>
                                    <td><?= e($r["alert"]) ?></td>
                                    <td><button class="link-btn" data-view>View</button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="empty" id="rEmpty" hidden>No records match. Widen the date range or choose another location.</p>
            </section>

            <p class="foot-note">Flood reports, verification records, road conditions, and alerts for Barangay <?= e($barangay) ?>.</p>
        </main>
    </div>
</div>
<?php require __DIR__ . "/../../layouts/footer.php"; ?>
