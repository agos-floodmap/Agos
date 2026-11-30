<?php

$activePage = $activePage ?? 'flood';
$basePath = $basePath ?? '';
$sections = [
    'MAIN MENU' => [
        'dashboard' => ['Dashboard', $basePath . 'controllers/cdrrmo/cdrrmo_controller.php?page=dashboard', '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'],
    ],
    'MANAGEMENT' => [
        'flood'      => ['Flood Report',       $basePath . 'controllers/cdrrmo/cdrrmo_controller.php?page=flood_reports',      '<path d="M9 4h6l1 2h3v14H5V6h3zM9 13l2 2 4-4"/>'],
        'map'        => ['Hazard Map',         $basePath . 'controllers/cdrrmo/cdrrmo_controller.php?page=hazard_map',         '<path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2zM9 4v14M15 6v14"/>'],
        'evacuation' => ['Evacuation Centers', $basePath . 'controllers/cdrrmo/cdrrmo_controller.php?page=evacuation_centers', '<path d="M3 10L12 3l9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>'],
        'alerts'     => ['Alerts',             $basePath . 'controllers/cdrrmo/cdrrmo_controller.php?page=alerts',             '<path d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0"/>'],
        'records'    => ['Records',            $basePath . 'controllers/cdrrmo/cdrrmo_controller.php?page=records',            '<path d="M3 7h7l2 2h9v10H3zM3 7V5h7"/>'],
    ],
];
?>
<aside class="sidebar">
    <a href="<?= $basePath ?>controllers/cdrrmo/cdrrmo_controller.php?page=dashboard" class="logo">
        <span class="logo-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M3 8c2.5-2 4.5-2 7 0s4.5 2 7 0 3-1.5 4-1" />
                <path d="M3 13c2.5-2 4.5-2 7 0s4.5 2 7 0 3-1.5 4-1" />
                <path d="M3 18c2.5-2 4.5-2 7 0s4.5 2 7 0 3-1.5 4-1" />
            </svg>
        </span>
        AGOS
    </a>
    <nav class="nav-menu">
        <?php foreach ($sections as $heading => $items): ?>
            <div class="side-title"><?= $heading ?></div>
            <?php foreach ($items as $key => [$label, $href, $icon]): ?>
                <a href="<?= $href ?>" class="nav-item <?= $key === $activePage ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24"><?= $icon ?></svg>
                    <span><?= $label ?></span>
                    <?php if ($key === 'flood' && ($pendingCount ?? 1) > 0): ?>
                        <span class="badge" id="navBadge"><?= (int) ($pendingCount ?? 1) ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-bottom">
        <div class="side-title">ACCOUNT</div>
        <a href="#" class="nav-item <?= $activePage === 'settings' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="3" />
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.09a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.09a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
            </svg>
            <span>Settings</span>
        </a>
        <a href="#" class="nav-item <?= $activePage === 'profile' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
            </svg>
            <span>Profile</span>
        </a>
        <div class="sidebar-signout">
            <a class="nav-item" href="<?= $basePath ?>controllers/auth_controller.php?action=logout">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" y1="12" x2="9" y2="12" />
                </svg>
                <span>Sign out</span>
            </a>
        </div>
    </div>
</aside>