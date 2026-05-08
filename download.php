<?php
session_start();
require_once 'db.php';

// Access check
if (!isset($_SESSION['poll_admin_logged_in']) || $_SESSION['poll_admin_logged_in'] !== true) {
    die("Access Denied.");
}

if (!$pdo) {
    die("Database connection failed.");
}

// Fetch all responses
$stmt = $pdo->query("SELECT r.id, r.submitted_at, r.ip_address, a.question_label, a.answer_value 
                     FROM responses r 
                     JOIN answers a ON r.id = a.response_id 
                     ORDER BY r.submitted_at DESC, a.id ASC");
$results = $stmt->fetchAll();

$grouped = [];
$labels = [];
foreach ($results as $row) {
    $grouped[$row['id']]['submitted_at'] = $row['submitted_at'];
    $grouped[$row['id']]['ip_address'] = $row['ip_address'];
    $grouped[$row['id']]['answers'][$row['question_label']] = $row['answer_value'];
    if (!in_array($row['question_label'], $labels)) {
        $labels[] = $row['question_label'];
    }
}

// Set headers for CSV download
$filename = "survey_responses_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Output BOM for Excel UTF-8 compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Output header row
$header = array_merge(['제출 시간'], $labels, ['IP 주소']);
fputcsv($output, $header);

// Output data rows
foreach ($grouped as $id => $data) {
    $row = [$data['submitted_at']];
    foreach ($labels as $label) {
        $row[] = $data['answers'][$label] ?? '';
    }
    $row[] = $data['ip_address'];
    fputcsv($output, $row);
}

fclose($output);
exit();
?>
