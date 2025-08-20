<?php
require_once dirname(dirname(dirname(__FILE__))) . '/config/config.php';
requireLogin();

$user = getCurrentUser();
$userId = $user['id'];
$trackingFile = dirname(dirname(dirname(__FILE__))) . "/data/tracking/{$userId}.json";

$history = [];
if (file_exists($trackingFile)) {
    $history = json_decode(file_get_contents($trackingFile), true) ?? [];
    // Sort by date descending (newest first)
    usort($history, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
}

header('Content-Type: application/json');
echo json_encode($history);