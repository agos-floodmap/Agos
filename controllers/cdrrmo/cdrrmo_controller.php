<?php

$basePath = '../../';
require_once __DIR__ . '/../../models/db_model.php';
$user = requireRole('cdrrmo', $basePath);
require_once __DIR__ . '/../../models/ReportData.php';

$pages = [
    'dashboard'          => ['title' => 'CDRRMO Dashboard',    'active' => 'dashboard'],
    'flood_reports'      => ['title' => 'City Flood Reports',  'active' => 'flood'],
    'hazard_map'         => ['title' => 'Hazard Map',          'active' => 'map'],
    'evacuation_centers' => ['title' => 'Evacuation Centers',  'active' => 'evacuation'],
    'alerts'             => ['title' => 'Publish City Alert',  'active' => 'alerts'],
    'records'            => ['title' => 'City Flood Records',  'active' => 'records'],
];

$page = $_GET['page'] ?? 'dashboard';
if (!isset($pages[$page])) {
    http_response_code(404);
    exit;
}

$bodyClass  = 'app-page';
$showTopbar = true;
$withApp    = true;
$opsLabel   = 'CDRRMO Operations Center';
$pageScript = 'assets/cdrrmo.js';
$pageTitle  = $pages[$page]['title'];
$activePage = $pages[$page]['active'];

$reports      = cdrrmoReports();
$pendingCount = count(array_filter($reports, fn($r) => $r['status'] === 'pending'));

if ($page === 'dashboard') {
    $areas           = areasAndRoads();
    $records         = cityRecords();
    $centers         = evacuationCenters();
    $affectedCount   = count(array_filter($areas, fn($a) => $a['status'] === 'Affected'));
    $impassableCount = count(array_filter($areas, fn($a) => stripos($a['road'], 'Not passable') !== false));
    $alertsSentCount = count(array_filter($records, fn($r) => $r['alert'] === 'Sent'));
    $totalFamilies   = array_sum(array_column($centers, 'families'));
    $openCenters     = count(array_filter($centers, fn($c) => $c['status'] !== 'Full'));
} elseif ($page === 'hazard_map') {
    $rows = areasAndRoads();
} elseif ($page === 'evacuation_centers' || $page === 'alerts') {
    $centers = evacuationCenters();
} elseif ($page === 'records') {
    $rows   = cityRecords();
    $places = array_values(array_unique(array_column($rows, 'place')));
}

require __DIR__ . '/../../view/cdrrmo/' . $page . '.php';
