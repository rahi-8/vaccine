<?php
// download-form.php - Download এর জন্য Form
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Download Vaccine Card</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --background-color: #f8f9fa;
            --card-bg: #ffffff;
            --text-color: #333333;
            --border-color: #dddddd;
            --shadow-color: rgba(0, 0, 0, 0.1);
            --success-color: #27ae60;
            --error-color: #e74c3c;
            --navbar-bg: rgba(255, 255, 255, 0.95);
            --navbar-text: #333333;
        }

        [data-theme="dark"] {
            --primary-color: #3498db;
            --secondary-color: #ecf0f1;
            --background-color: #121212;
            --card-bg: #1e1e1e;
            --text-color: #f5f5f5;
            --border-color: #444444;
            --shadow-color: rgba(0, 0, 0, 0.5);
            --success-color: #2ecc71;
            --error-color: #e74c3c;
            --navbar-bg: rgba(30, 30, 30, 0.95);
            --navbar-text: #f5f5f5;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #9aff9a 0%, #c3cfe2 100%);
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            color: var(--text-color);
            background-color: var(--background-color);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Navbar Styles */
        .navbar {
            width: 100%;
            background-color: var(--navbar-bg);
            box-shadow: 0 2px 15px var(--shadow-color);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .logo {
            color: #138442;
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-nav {
            display: flex;
            list-style: none;
            gap: 25px;
            align-items: center;
        }

        .nav-link {
            text-decoration: none;
            color: var(--navbar-text);
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--primary-color);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 80%;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .theme-toggle {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 20px;
            color: var(--navbar-text);
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
        }

        .theme-toggle:hover {
            background-color: var(--border-color);
            transform: rotate(15deg);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 5px;
            background: none;
            border: none;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: var(--navbar-text);
            margin: 3px 0;
            transition: 0.3s;
            border-radius: 2px;
        }

        /* Hamburger animation */
        .hamburger.active span:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }

        /* Main Content Styles */
        .container {
            width: 100%;
            max-width: 500px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .form-container {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 10px 30px var(--shadow-color);
            padding: 40px;
            transition: transform 0.3s ease, background-color 0.3s ease;
            border: 1px solid var(--border-color);
        }

        .form-container:hover {
            transform: translateY(-5px);
        }

        h1 {
            text-align: center;
            color: var(--secondary-color);
            margin-bottom: 30px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
            color: var(--text-color);
        }

        input, select {
            width: 100%;
            height: 45px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            padding: 10px 15px;
            font-size: 16px;
            transition: all 0.3s;
            background-color: var(--card-bg);
            color: var(--text-color);
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
            text-align: center;
            margin-bottom: 10px;
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .btn-download {
            background: var(--success-color);
        }

        .btn-download:hover {
            background: #219a52;
        }

        .btn-home {
            background: #95a5a6;
        }

        .btn-home:hover {
            background: #7f8c8d;
        }

        .btn-register {
            background: #e67e22;
        }

        .btn-register:hover {
            background: #d35400;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .button-group .btn {
            flex: 1;
        }

        /* Footer Styles */
        .footer {
            width: 100%;
            background-color: var(--navbar-bg);
            padding: 20px 5%;
            text-align: center;
            margin-top: auto;
            border-top: 1px solid var(--border-color);
            color: var(--navbar-text);
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 10px;
        }

        .footer-link {
            color: var(--navbar-text);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: var(--primary-color);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }

            .navbar-nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background-color: var(--navbar-bg);
                flex-direction: column;
                gap: 0;
                padding: 15px 0;
                box-shadow: 0 5px 15px var(--shadow-color);
            }

            .navbar-nav.active {
                display: flex;
            }

            .nav-link {
                padding: 12px 20px;
                width: 100%;
                border-radius: 0;
                text-align: center;
            }

            .nav-link::after {
                display: none;
            }

            .form-container {
                padding: 25px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-syringe"></i>
            <span>HealthHub</span>
        </div>

        <ul class="navbar-nav" id="navbarNav">
            <li><a href="citizen_dashboard.php" class="nav-link">Home</a></li>
            <li><a href="#" class="nav-link">Vaccines</a></li>
            <li><a href="download-form.php" class="nav-link">Vaccine card</a></li>
            <li><a href="#" class="nav-link">Certificate</a></li>
            
        </ul>

        <div class="navbar-actions">
            <button class="theme-toggle" id="themeToggle">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            
            <button class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="form-container">
            <h1>📥 Download Vaccine Card</h1>

            <form id="downloadForm" method="POST" action="download-process.php">
                <div class="form-group">
                    <label for="nid_number">National ID (NID) Number</label>
                    <input type="text" id="nid_number" name="nid_number" 
                           placeholder="Enter 13-digit NID number" 
                           pattern="[0-9]{13}" 
                           maxlength="13"
                           required>
                </div>

                <div class="form-group">
                    <label for="vaccine_type">Vaccine Type</label>
                    <select id="vaccine_type" name="vaccine_type" required>
                        <option value="">Select Vaccine Type</option>
                        <option value="Influenza (Flu)">Influenza (Flu) Vaccine</option>
                        <option value="Typhoid">Typhoid Vaccine</option>
                        <option value="Polio">Polio Vaccine</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-download">
                    🔍 Find & Download Card
                </button>
            </form>

            <div class="button-group">
                <a href="citizen_dashboard.php" class="btn btn-home">🏠 Home Page</a>
                <a href="form1.php" class="btn btn-register">💉 New Registration</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2023 HealthCare Vaccination Program. All rights reserved.</p>
        <div class="footer-links">
            <a href="#" class="footer-link">Privacy Policy</a>
            <a href="#" class="footer-link">Terms of Service</a>
            <a href="#" class="footer-link">Contact Us</a>
        </div>
    </footer>

    <script>
        // Mobile Navbar Toggle
        const hamburger = document.getElementById('hamburger');
        const navbarNav = document.getElementById('navbarNav');

        hamburger.addEventListener('click', () => {
            navbarNav.classList.toggle('active');
            hamburger.classList.toggle('active');
        });

        // Close navbar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768 && 
                !hamburger.contains(e.target) && 
                !navbarNav.contains(e.target)) {
                navbarNav.classList.remove('active');
                hamburger.classList.remove('active');
            }
        });

        // Close navbar when clicking on a link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    navbarNav.classList.remove('active');
                    hamburger.classList.remove('active');
                }
            });
        });

        // Theme Toggle Functionality
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        const currentTheme = localStorage.getItem('theme') || 'light';
        if (currentTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            themeIcon.className = 'fas fa-sun';
        } else {
            document.documentElement.setAttribute('data-theme', 'light');
            themeIcon.className = 'fas fa-moon';
        }

        themeToggle.addEventListener('click', () => {
            if (document.documentElement.getAttribute('data-theme') === 'light') {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                themeIcon.className = 'fas fa-sun';
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
                themeIcon.className = 'fas fa-moon';
            }
        });

        // NID number formatting
        document.getElementById('nid_number').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>