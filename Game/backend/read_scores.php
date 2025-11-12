<?php
// read_scores.php
// Returns all scores and total score per user as JSON

header('Content-Type: application/json');

// 1) Where scores are stored
$file = 'scores.txt';

// If file does not exist yet, just return empty
if (!file_exists($file)) {
    echo json_encode([
        'entries' => [],
        'totals'  => []
    ]);
    exit;
}

// 2) Read file
$json = file_get_contents($file);

// Try to decode JSON
$entries = json_decode($json, true);
if (!is_array($entries)) {
    // file exists but not valid JSON
    $entries = [];
}

// 3) Build totals per username
$totals = [];  // e.g. [ "sujita" => 10, "admin" => 5 ]

foreach ($entries as $record) {
    $user  = $record['username'] ?? 'unknown';
    $score = isset($record['score']) ? (int)$record['score'] : 0;

    if (!isset($totals[$user])) {
        $totals[$user] = 0;
    }
    $totals[$user] += $score;
}

// 4) Send JSON back to browser
echo json_encode([
    'entries' => $entries,
    'totals'  => $totals
]);
