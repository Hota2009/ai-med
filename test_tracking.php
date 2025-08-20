<?php
// Test script to verify tracking functionality
require_once 'config/config.php';

// Test user ID (you can change this to your actual user ID)
$testUserId = 1;

// Test tracking directory
$trackingDir = __DIR__ . "/data/tracking";
$trackingFile = $trackingDir . "/{$testUserId}.json";

echo "<h2>Testing Health Tracking System</h2>";

// Check if tracking directory exists
if (file_exists($trackingDir)) {
    echo "<p style='color: green;'>✓ Tracking directory exists: {$trackingDir}</p>";
} else {
    echo "<p style='color: red;'>✗ Tracking directory missing: {$trackingDir}</p>";
}

// Check if tracking directory is writable
if (is_writable($trackingDir)) {
    echo "<p style='color: green;'>✓ Tracking directory is writable</p>";
} else {
    echo "<p style='color: red;'>✗ Tracking directory is not writable</p>";
}

// Test creating a sample tracking record
$testData = [
    [
        'date' => date('Y-m-d'),
        'weight' => 70.5,
        'height' => 175,
        'mood' => 'good',
        'notes' => 'Test record - feeling good today',
        'symptoms' => ['headache'],
        'medication_taken' => true
    ]
];

// Try to write test data
if (file_put_contents($trackingFile, json_encode($testData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    echo "<p style='color: green;'>✓ Successfully created test tracking file</p>";
    
    // Try to read it back
    $readData = json_decode(file_get_contents($trackingFile), true);
    if ($readData && count($readData) > 0) {
        echo "<p style='color: green;'>✓ Successfully read tracking data back</p>";
        echo "<pre>" . json_encode($readData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
    } else {
        echo "<p style='color: red;'>✗ Failed to read tracking data</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Failed to create test tracking file</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Visit <a href='pages/health/tracking.php'>tracking.php</a> to test mood selection</li>";
echo "<li>Try changing your mood and saving the form</li>";
echo "<li>Check if the data persists when you reload the page</li>";
echo "</ol>";
?>
