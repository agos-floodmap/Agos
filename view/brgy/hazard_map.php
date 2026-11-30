<?php require __DIR__ . "/../../layouts/header.php"; ?>
<div class="app-shell">
    <?php require __DIR__ . "/../../layouts/sidebar.php"; ?>
    <div class="main-content">
        <?php require __DIR__ . "/../../layouts/topbar.php"; ?>
        <main class="content">
            <section class="page-head">
                <div>
                    <div class="crumb">BARANGAY <?= e(strtoupper($barangay)) ?> / <span class="link-blue">Hazard map</span></div>
                    <h1>Barangay Areas and Roads</h1>
                </div>
            </section>

            <section class="cdrrmo-grid">
                <div class="stack-col">
                    <section class="card panel">
                        <div class="table-wrap">
                            <table class="table" id="arTable">
                                <thead>
                                    <tr>
                                        <th>NO.</th>
                                        <th>STREET OR AREA</th>
                                        <th>WATER</th>
                                        <th>ROAD STATUS</th>
                                        <th>UPDATED</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows as $i => $r): ?>
                                        <tr data-area="<?= e($r["area"]) ?>"
                                            data-water="<?= e($r["water"]) ?>"
                                            data-road="<?= e($r["road"]) ?>"
                                            data-status="<?= e($r["status"]) ?>">
                                            <td class="mono"><?= $i + 1 ?></td>
                                            <td><strong><?= e($r["area"]) ?></strong></td>
                                            <td class="c-water mono"><?= e($r["water"]) ?></td>
                                            <td class="c-road"><?= e($r["road"]) ?></td>
                                            <td class="c-updated"><?= e($r["updated"]) ?></td>
                                            <td><button class="link-btn" data-edit>Edit</button></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section class="edit-panel" id="editPanel">
                        <h2 id="editTitle">Update area</h2>
                        <div class="edit-grid edit-grid-2col">
                            <div class="field">
                                <label for="arWater">Water level</label>
                                <input type="text" id="arWater" class="input" placeholder="e.g. 0.5 m">
                            </div>
                            <div class="field">
                                <label for="arRef">Reference / Ground level</label>
                                <input type="text" id="arRef" class="input" placeholder="e.g. Pole marker 1.8 m">
                            </div>
                            <fieldset class="radios radios-full">
                                <legend>Road status</legend>
                                <div class="radio-row">
                                    <label><input type="radio" name="road" value="Passable"> Passable</label>
                                    <label><input type="radio" name="road" value="Passable by foot only"> Passable by foot only</label>
                                    <label><input type="radio" name="road" value="Not passable to light vehicles"> Not passable to light vehicles</label>
                                    <label><input type="radio" name="road" value="Not passable"> Not passable</label>
                                </div>
                            </fieldset>
                            <fieldset class="radios radios-full">
                                <legend>Area status</legend>
                                <div class="radio-row">
                                    <label><input type="radio" name="area" value="Affected"> Affected</label>
                                    <label><input type="radio" name="area" value="Cleared"> Cleared</label>
                                </div>
                            </fieldset>
                        </div>
                        <div class="edit-actions">
                            <button class="btn btn-primary" id="arSave">Save changes</button>
                        </div>
                    </section>

                    <p class="foot-note">Barangay personnel update affected streets and road passability.</p>
                </div>

                <?php
                    $mapTitle        = "Barangay $barangay map";
                    $mapData         = $rows;
                    $mapListSelector = '#arTable';
                    $mapItemSelector = 'tbody tr';
                    $mapItemKeyAttr  = 'area';
                    require __DIR__ . '/../../layouts/city_map.php';
                ?>
            </section>
        </main>
    </div>
</div>
<?php require __DIR__ . "/../../layouts/footer.php"; ?>
