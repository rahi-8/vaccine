<?php
session_start(); 

$conn = new mysqli("localhost", "root", "", "vaccine_registration");
if ($conn->connect_error) {
    $_SESSION['reg_errors']['general'] = "Database connection failed.";
    $_SESSION['show_register'] = true;
    header("Location: Login_reg.php");
    exit();
}

$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['regemail'] ?? '');
$username = trim($_POST['regusername'] ?? '');
$password = $_POST['regpassword'] ?? '';
$confpass = $_POST['confirmpass'] ?? '';

if ($password !== $confpass) {
    $_SESSION['reg_errors']['confirmpass'] = "❌ Passwords do not match!";
    $_SESSION['show_register'] = true;
    $_SESSION['old_reg'] = [
        'fullname' => $fullname,
        'regemail' => $email,
        'regusername' => $username
    ];
    header("Location: Login_reg.php");
    exit();
}

// Check if email already exists
$check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
$check_stmt->bind_param("ss", $email, $username);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    $_SESSION['reg_errors']['email'] = "❌ Email or username already exists!";
    $_SESSION['show_register'] = true;
    $_SESSION['old_reg'] = [
        'fullname' => $fullname,
        'regemail' => $email,
        'regusername' => $username
    ];
    header("Location: Login_reg.php");
    exit();
}
$check_stmt->close();

// ❌ NO HASHING - Store plain password (TEMPORARY SOLUTION)
// $hashed = password_hash($password, PASSWORD_DEFAULT);
$plain_password = $password; // Store as plain text

$sql = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)");
$sql->bind_param("ssss", $fullname, $email, $username, $plain_password);

if ($sql->execute()) {
    $last_id = $conn->insert_id;
    
    $_SESSION['user_id']  = $last_id;
    $_SESSION['username'] = $username;
    $_SESSION['fullname'] = $fullname;
    $_SESSION['email']    = $email;

    unset($_SESSION['reg_errors'], $_SESSION['old_reg'], $_SESSION['show_register']);
    
    header("Location: citizen_dashboard.php");
    exit();
} else {
    $_SESSION['reg_errors']['general'] = "Registration failed. Please try again.";
    $_SESSION['show_register'] = true;
    header("Location: Login_reg.php");
    exit();
}

$conn->close();
?>