<?php
require_once dirname(dirname(dirname(__FILE__))) . '/config/config.php';
requireLogin();

$user = getCurrentUser();
$userId = $user['id'];
$date = $_GET['date'] ?? '';
$trackingFile = dirname(dirname(dirname(__FILE__))) . "/data/tracking/{$userId}.json";

$record = null;
if (file_exists($trackingFile)) {
    $records = json_decode(file_get_contents($trackingFile), true) ?? [];
    foreach ($records as $r) {
        if (isset($r['date']) && $r['date'] === $date) {
            $record = $r;
            break;
        }
    }
}

header('Content-Type: application/json');
echo json_encode($record);