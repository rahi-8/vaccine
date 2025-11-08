<?php
session_start();
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "vaccine_registration");

$stats = [
    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    'values' => [65, 59, 80, 81, 56, 72]
];

// In real implementation, you would query the database for actual stats
echo json_encode($stats);
$conn->close();
?>