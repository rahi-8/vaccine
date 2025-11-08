<?php
session_start();

$conn = new mysqli("localhost", "root", "", "vaccine_registration");
if ($conn->connect_error) {
    $_SESSION['login_errors'] = ['general' => 'Database connection failed. Please try later.'];
    header("Location: Login_reg.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? "");
    $password = trim($_POST['password'] ?? "");

    $_SESSION['old_email'] = $email;
    $_SESSION['login_errors'] = []; 

    // validation
    if ($email === "") $_SESSION['login_errors']['email'] = "Please enter your email.";
    if ($password === "") $_SESSION['login_errors']['password'] = "Please enter your password.";

    if (empty($_SESSION['login_errors'])) {
        
        // 🔹 FIRST: Check if it's AUTHORITY login
        $auth_stmt = $conn->prepare("SELECT id, username, fullname, password, role, region FROM authority WHERE email = ?");
        if ($auth_stmt) {
            $auth_stmt->bind_param("s", $email);
            $auth_stmt->execute();
            $auth_res = $auth_stmt->get_result();

            if ($auth_res && $auth_res->num_rows > 0) {
                $auth = $auth_res->fetch_assoc();
                
                // PASSWORD_VERIFY for authority
                if (password_verify($password, $auth['password'])) {
                    $_SESSION['authority_id'] = $auth['id'];
                    $_SESSION['authority_username'] = $auth['username'];
                    $_SESSION['authority_fullname'] = $auth['fullname'];
                    $_SESSION['authority_role'] = $auth['role'];
                    $_SESSION['authority_region'] = $auth['region'];
                    
                    unset($_SESSION['login_errors'], $_SESSION['old_email']);
                    header("Location: authorities.php");
                    exit();
                } else {
                    $_SESSION['login_errors']['password'] = "❌ Wrong password!";
                }
            }
        }
        
        // 🔹 SECOND: Check if it's ADMIN login
        $admin_stmt = $conn->prepare("SELECT id, username, fullname, password, role, center_name FROM admins WHERE email = ?");
        if ($admin_stmt) {
            $admin_stmt->bind_param("s", $email);
            $admin_stmt->execute();
            $admin_res = $admin_stmt->get_result();

            if ($admin_res && $admin_res->num_rows > 0) {
                $admin = $admin_res->fetch_assoc();
                
                // Check if password is hashed or plain text
                if (password_verify($password, $admin['password'])) {
                    // Hashed password match
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    $_SESSION['admin_fullname'] = $admin['fullname'];
                    $_SESSION['admin_role'] = $admin['role'];
                    $_SESSION['center_name'] = $admin['center_name'];
                    
                    unset($_SESSION['login_errors'], $_SESSION['old_email']);
                    header("Location: center.php");
                    exit();
                } else if ($password === $admin['password']) {
                    // Plain text password match (for backward compatibility)
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    $_SESSION['admin_fullname'] = $admin['fullname'];
                    $_SESSION['admin_role'] = $admin['role'];
                    $_SESSION['center_name'] = $admin['center_name'];
                    
                    unset($_SESSION['login_errors'], $_SESSION['old_email']);
                    header("Location: center.php");
                    exit();
                } else {
                    $_SESSION['login_errors']['password'] = "❌ Wrong password!";
                }
            }
        }
        
        // 🔹 THIRD: Check if it's USER login
        $user_stmt = $conn->prepare("SELECT id, username, fullname, password FROM users WHERE email = ?");
        if ($user_stmt) {
            $user_stmt->bind_param("s", $email);
            $user_stmt->execute();
            $user_res = $user_stmt->get_result();

            if ($user_res && $user_res->num_rows > 0) {
                $user = $user_res->fetch_assoc();
                
                // PLAIN TEXT COMPARISON for user (backward compatibility)
                if ($password === $user['password']) {
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['username']  = $user['username'];
                    $_SESSION['fullname']  = $user['fullname'];

                    unset($_SESSION['login_errors'], $_SESSION['old_email']);
                    header("Location: citizen_dashboard.php");
                    exit();
                } else {
                    $_SESSION['login_errors']['password'] = "❌ Wrong password!";
                }
            } else {
                $_SESSION['login_errors']['email'] = "❌ No account found with this email.";
            }
        }
    }

    header("Location: Login_reg.php");
    exit();
}

header("Location: Login_reg.php");
exit();
?>