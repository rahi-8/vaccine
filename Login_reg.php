<?php
session_start();

// 🔹 Determine if registration form should stay open
$show_register = $_SESSION['show_register'] ?? false;
unset($_SESSION['show_register']);

// 🔹 Login part
$login_errors = $_SESSION['login_errors'] ?? [];
$old_email = $_SESSION['old_email'] ?? "";

// 🔹 Registration part
$reg_errors = $_SESSION['reg_errors'] ?? [];
$old_reg = $_SESSION['old_reg'] ?? [];

// 🔹 Clean up session to avoid showing old errors/input again
unset(
    $_SESSION['login_errors'], 
    $_SESSION['old_email'], 
    $_SESSION['reg_errors'], 
    $_SESSION['old_reg']
);

// 🔹 Helper function to escape output
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> HealthHub Login & Register</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #9fe6f5,#3f7172);
            display: flex;
            justify-content:center ;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background-color: #129c61ff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(33, 33, 56, 0.1);
            width: 380px;
            text-align: center;
        }

        .form-container h2 {
            margin-bottom: 10px;
            font-size: 2.2rem;
            font-weight: bold;
        }

        .blood-text {
            color: #ea0b0b;
        }

        .link-text {
            color: #2766b2; 
        }

        .form-subtitle {
            font-size: 1rem;
            color: #100b0b;
            margin-bottom: 15px;
            font-style: italic;
        }

        label {
            display: block;
            text-align: left;
            margin: 8px 0 5px 0;
            font-weight: bold;
            color: #ffffff;
        }

        input {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 0 0 15px 0; 
            border: 1px solid #36a3e1;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
        }

        button {
            width: 80%;
            padding: 12px;
            margin-top: 10px;
            background-color: #1c1c27ff;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #d96e70;
        }

        .toggle-text {
            margin-top: 15px;
            font-size: 0.9rem;
        }

        .toggle-text a {
            color: #111417;
            cursor: pointer;
            text-decoration: none;
        }

        .toggle-text a:hover {
            text-decoration: underline;
        }
        .field-error, .general-error {
            color: #ff0505ff;
            font-size: 0.9rem;
            margin-top: -10px;
            margin-bottom: 10px;
            text-align: left;
        }

    </style>
</head>
<body>
    <div class="form-container">

        <!-- Login Form -->
        <div id="loginForm">
            <h2><span class="blood-text">Health</span><span class="link-text">Hub</span></h2>   
            <p class="form-subtitle">Connect, Login & Save Lives</p><br>

            <?php if (!empty($login_errors['general'])): ?>
                <div class="general-error"><?= e($login_errors['general']) ?></div>
            <?php endif; ?>

             <form action="Login.php" method="POST"> 
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                <?php if (!empty($login_errors['email'])): ?>     <!--it is for wrong-email -->
                    <div class="field-error"><?= e($login_errors['email']) ?></div>
                <?php endif; ?>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                <?php if (!empty($login_errors['password'])): ?>   <!--it is for wrong password-->
                    <div class="field-error"><?= e($login_errors['password']) ?></div>
                <?php endif; ?>
                

                <button type="submit">Login</button>
            </form>
            <p class="toggle-text">Don't have an account? <a onclick="showRegister()">Register here</a></p>
        </div>

        <!-- Register Form -->
        <div id="registerForm" style="display:none;">
            <h2><span class="blood-text">Create</span> <span class="link-text">Account</span></h2>
            <p class="form-subtitle">Join us & Save Lives</p>

            <form action="Registration.php" method="POST">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>

                <label for="regemail">Email:</label>
                <input type="email" id="regemail" name="regemail" placeholder="Enter your email" required>

                <label for="regusername">Username:</label>
                <input type="text" id="regusername" name="regusername" placeholder="Choose a username" required>

                <label for="regpassword">Password:</label>
                <input type="password" id="regpassword" name="regpassword" placeholder="Enter your password" required>

                <label for="confirmpass">Confirm Password:</label>
                <input type="password" id="confirmpass" name="confirmpass" placeholder="Confirm your password" required>
                 <?php if (!empty($reg_errors['confirmpass'])): ?>      <!--it is for wrong password--> 
                    <div class="field-error"><?= e($reg_errors['confirmpass']) ?></div>
                <?php endif; ?>



                <button type="submit">Register</button>
            </form>
            <p class="toggle-text">Already have an account? <a onclick="showLogin()">Login here</a></p>
        </div>

    </div>

    <script>
        function showRegister() {
            document.getElementById("loginForm").style.display = "none";
            document.getElementById("registerForm").style.display = "block";
        }
        function showLogin() {
            document.getElementById("registerForm").style.display = "none";
            document.getElementById("loginForm").style.display = "block";
        }

        <?php if ($show_register): ?>
            showRegister();
        <?php endif; ?>

    </script>
</body>
</html>




