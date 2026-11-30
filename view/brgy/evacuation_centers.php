<?php require __DIR__ . "/../../layouts/header.php"; ?>
<div class="app-shell">
    <?php require __DIR__ . "/../../layouts/sidebar.php"; ?>
    <div class="main-content">
        <?php require __DIR__ . "/../../layouts/topbar.php"; ?>
        <main class="content content-rel">
            <section class="page-head">
                <div>
                    <div class="crumb">BARANGAY <?= e(strtoupper($barangay)) ?> / <span class="link-blue">Evacuation centers</span></div>
                    <h1>Barangay Evacuation Centers</h1>
                </div>
                <button type="button" class="btn btn-primary" id="toggleAddCenterBtn">+ Add Temporary Center</button>
            </section>

            <section class="cdrrmo-grid">
                <div class="stack-col">
                    <section class="card panel">
                        <div class="panel-head">
                            <div>
                                <h2>Active Centers &amp; Family Count</h2>
                                <div class="dash-sub" id="evacTotals">Track evacuated families in Barangay <?= e($barangay) ?> for relief goods allocation.</div>
                            </div>
                        </div>
                        <div class="table-wrap">
                            <table class="table" id="evacTable">
                                <thead>
                                    <tr>
                                        <th>CENTER</th>
                                        <th>TYPE</th>
                                        <th>FAMILIES</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($centers as $c): ?>
                                        <tr data-name="<?= e($c['name']) ?>"
                                            data-families="<?= (int) $c['families'] ?>"
                                            data-capacity="<?= (int) $c['capacity'] ?>">
                                            <td>
                                                <strong><?= e($c['name']) ?></strong>
                                                <div class="dash-sub"><?= e($c['barangay']) ?></div>
                                            </td>
                                            <td><?= e($c['type']) ?></td>
                                            <td class="mono">
                                                <div class="step-controls">
                                                    <button type="button" class="link-btn" data-step="-1" title="Decrease families">-</button>
                                                    <span class="c-fam"><?= (int) $c['families'] ?> / <?= (int) $c['capacity'] ?></span>
                                                    <button type="button" class="link-btn" data-step="1" title="Increase families">+</button>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="status-tag c-status <?= statusBadgeClass($c['status']) ?>">
                                                    <?= e($c['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                    <p class="foot-note">Barangay officials can convert local halls or schools into temporary centers and track family counts for relief goods.</p>
                </div>

                <?php
                    $mapTitle        = "Barangay $barangay map";
                    $mapData         = $centers;
                    $mapListSelector = '#evacTable';
                    $mapItemSelector = 'tbody tr';
                    $mapItemKeyAttr  = 'name';
                    require __DIR__ . '/../../layouts/city_map.php';
                ?>
            </section>

            <div class="modal-backdrop modal-backdrop-local" id="addCenterModal" hidden>
                <div class="modal card" role="dialog" aria-modal="true" aria-labelledby="addCenterTitle">
                    <h3 id="addCenterTitle">Add Temporary Center</h3>
                    <form id="addCenterForm" class="modal-form" novalidate>
                        <div class="field">
                            <label for="ecName">Center name</label>
                            <input type="text" id="ecName" class="input" placeholder="e.g. <?= e($barangay) ?> Covered Court" required>
                        </div>
                        <div class="field">
                            <label for="ecBrgy">Barangay</label>
                            <input type="text" id="ecBrgy" class="input" value="<?= e($barangay) ?>" required>
                        </div>
                        <div class="form-grid form-grid-equal">
                            <div class="field">
                                <label for="ecCap">Max families</label>
                                <input type="number" id="ecCap" class="input" min="1" value="30" required>
                            </div>
                            <div class="field">
                                <label for="ecFam">Current families</label>
                                <input type="number" id="ecFam" class="input" min="0" value="0" required>
                            </div>
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="btn btn-ghost" id="cancelAddCenterBtn">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save center</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<script>
(() => {
    const toggleBtn = document.getElementById('toggleAddCenterBtn');
    const cancelBtn = document.getElementById('cancelAddCenterBtn');
    const modal     = document.getElementById('addCenterModal');
    const form      = document.getElementById('addCenterForm');
    const tbody     = document.querySelector('#evacTable tbody');
    const totalsEl  = document.getElementById('evacTotals');
    const defaultBrgy = <?= json_encode($barangay) ?>;

    const closeModal = () => { modal.hidden = true; };
    const openModal  = () => { modal.hidden = false; document.getElementById('ecName')?.focus(); };

    const computeStatus = (fam, cap) => {
        if (fam >= cap) return ['Full', 'st-high'];
        if (fam / cap >= 0.75) return ['Nearly Full', 'st-pending'];
        return ['Open', 'st-low'];
    };

    const refreshTotals = () => {
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const totalFam = rows.reduce((sum, tr) => sum + Number(tr.dataset.families || 0), 0);
        totalsEl.textContent = `${totalFam} total families across ${rows.length} centers (for relief goods planning).`;
    };

    toggleBtn?.addEventListener('click', openModal);
    cancelBtn?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) closeModal(); });

    tbody?.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-step]');
        if (!btn) return;
        const tr  = btn.closest('tr');
        const cap = Number(tr.dataset.capacity || 1);
        const fam = Math.max(0, Math.min(cap, Number(tr.dataset.families || 0) + Number(btn.dataset.step)));
        tr.dataset.families = String(fam);
        tr.querySelector('.c-fam').textContent = `${fam} / ${cap}`;

        const [label, cls] = computeStatus(fam, cap);
        const badge = tr.querySelector('.c-status');
        badge.textContent = label;
        badge.className = `status-tag c-status ${cls}`;
        refreshTotals();
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('ecName').value.trim();
        const brgy = document.getElementById('ecBrgy').value.trim() || defaultBrgy;
        const cap  = Math.max(1, Number(document.getElementById('ecCap').value || 30));
        const fam  = Math.max(0, Math.min(cap, Number(document.getElementById('ecFam').value || 0)));
        if (!name || !brgy) return;

        const [label, cls] = computeStatus(fam, cap);
        const tr = document.createElement('tr');
        tr.dataset.name = name;
        tr.dataset.families = String(fam);
        tr.dataset.capacity = String(cap);
        tr.innerHTML = `
            <td><strong></strong><div class="dash-sub"></div></td>
            <td>Temporary</td>
            <td class="mono">
                <div class="step-controls">
                    <button type="button" class="link-btn" data-step="-1" title="Decrease families">-</button>
                    <span class="c-fam">${fam} / ${cap}</span>
                    <button type="button" class="link-btn" data-step="1" title="Increase families">+</button>
                </div>
            </td>
            <td><span class="status-tag c-status ${cls}">${label}</span></td>
        `;
        tr.querySelector('strong').textContent = name;
        tr.querySelector('.dash-sub').textContent = brgy;
        tbody.prepend(tr);
        form.reset();
        document.getElementById('ecBrgy').value = defaultBrgy;
        document.getElementById('ecCap').value = 30;
        document.getElementById('ecFam').value = 0;
        closeModal();
        refreshTotals();
    });

    refreshTotals();
})();
</script>
<?php require __DIR__ . "/../../layouts/footer.php"; ?>
