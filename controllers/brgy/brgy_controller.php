<?php

$basePath = '../../';
require_once __DIR__ . '/../../models/db_model.php';
$user = requireRole('barangay', $basePath);
require_once __DIR__ . '/../../models/ReportData.php';

$barangay = $user['barangay'] ?? 'Tibag';

$pages = [
    'dashboard'          => ['title' => "Barangay $barangay Dashboard",          'active' => 'dashboard'],
    'flood_reports'      => ['title' => "Barangay $barangay Flood Reports",      'active' => 'flood'],
    'hazard_map'         => ['title' => "Barangay $barangay Hazard Map",         'active' => 'map'],
    'evacuation_centers' => ['title' => "Barangay $barangay Evacuation Centers", 'active' => 'evacuation'],
    'alerts'             => ['title' => "Publish Barangay $barangay Alert",     'active' => 'alerts'],
    'records'            => ['title' => "Barangay $barangay Flood Records",      'active' => 'records'],
];

$page = $_GET['page'] ?? 'dashboard';
if (!isset($pages[$page])) {
    http_response_code(404);
    exit;
}

$bodyClass      = 'app-page';
$showTopbar     = true;
$withApp        = true;
$opsLabel       = "Barangay $barangay Operations";
$controllerPath = 'controllers/brgy/brgy_controller.php';
$pageScript     = 'assets/cdrrmo.js';
$pageTitle      = $pages[$page]['title'];
$activePage     = $pages[$page]['active'];

$reports      = brgyReports($barangay);
$pendingCount = count(array_filter($reports, fn($r) => $r['status'] === 'pending'));

if ($page === 'dashboard') {
    $areas           = brgyAreasAndRoads($barangay);
    $records         = brgyRecords($barangay);
    $centers         = brgyEvacuationCenters($barangay);
    $affectedCount   = count(array_filter($areas, fn($a) => $a['status'] === 'Affected'));
    $impassableCount = count(array_filter($areas, fn($a) => stripos($a['road'], 'Not passable') !== false));
    $alertsSentCount = count(array_filter($records, fn($r) => $r['alert'] === 'Sent'));
    $totalFamilies   = array_sum(array_column($centers, 'families'));
    $openCenters     = count(array_filter($centers, fn($c) => $c['status'] !== 'Full'));
} elseif ($page === 'hazard_map') {
    $rows = brgyAreasAndRoads($barangay);
} elseif ($page === 'evacuation_centers' || $page === 'alerts') {
    $centers = brgyEvacuationCenters($barangay);
} elseif ($page === 'records') {
    $rows   = brgyRecords($barangay);
    $places = array_values(array_unique(array_column($rows, 'place')));
}

require __DIR__ . '/../../view/brgy/' . $page . '.php';
