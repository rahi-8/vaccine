<?php
session_start();
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "vaccine_registration");

$schedule = [];
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

// Get capacity
$capacity_result = $conn->query("SELECT daily_capacity FROM center_settings WHERE id = 1");
$capacity = $capacity_result->fetch_assoc()['daily_capacity'] ?? 100;

foreach ($days as $day) {
    // This is a simplified version - you might want to implement proper date calculations
    $schedule[$day] = [
        'booked' => rand(0, $capacity),
        'capacity' => $capacity
    ];
}

echo json_encode($schedule);
$conn->close();
?>