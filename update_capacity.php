<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$conn = new mysqli("localhost", "root", "", "vaccine_registration");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

$capacity = intval($_POST['capacity']);

// Update or insert capacity setting
$check_stmt = $conn->prepare("SELECT id FROM center_settings WHERE id = 1");
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    $stmt = $conn->prepare("UPDATE center_settings SET daily_capacity = ? WHERE id = 1");
} else {
    $stmt = $conn->prepare("INSERT INTO center_settings (id, daily_capacity) VALUES (1, ?)");
}

$stmt->bind_param("i", $capacity);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Capacity updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed']);
}

$conn->close();
?>