<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: /vaccine/Login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthHub - Digital Vaccination System</title>
    <link rel="stylesheet" href="citizen_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar">
            <div class="logo">
                <i class="fas fa-syringe"></i>
                <span>HealthHub</span>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                
                <!-- Register Dropdown -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">
                        Register <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="form3.php">Polio Vaccine</a></li>
                        <li><a href="form2.php">Typhoid Vaccine</a></li>
                        <li><a href="form1.php">Influenza (Flu)</a></li>
                    </ul>
                </li>
                
                <!-- Vaccine Card  -->
                 <a href="download-form.php">Vaccine Card</a>
                
                <!-- Certificate Dropdown -->
                <li class="dropdown">
                    <a href="#certificate" class="dropdown-toggle">
                        Certificate <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="#polio-certificate">Polio Certificate</a></li>
                        <li><a href="#typhoid-certificate">Typhoid Certificate</a></li>
                        <li><a href="#influenza-certificate">Influenza (Flu) Certificate</a></li>
                    </ul>
                </li>
                
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="header-controls">
                <div class="theme-switcher">
                    <button id="theme-toggle" class="theme-btn">
                        <i class="fas fa-moon"></i>
                    </button>
                </div>
                
            </div>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Digital Vaccination System</h1>
            <p>Bangladesh's first complete digital vaccination platform. From registration to digital vaccine card - everything with one click.</p>
            <div class="hero-buttons">
                <a href="#" class="btn-primary" onclick="redirectToRegister()">Register Now</a>
                <a href="#" class="btn-secondary">Find Centers</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Vaccination">
        </div>
    </section>

     <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>Fast, easy and reliable vaccination process</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-image">
                    <img src="images/download.jpg" alt="Online Registration">
                </div>
                <div class="feature-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3>Online Registration</h3>
                <p>Register easily using NID or birth certificate information</p>
            </div>

            <div class="feature-card">
                <div class="feature-image">
                    <img src="images/appointment.jpg" alt="Appointment Booking">
                </div>
                <div class="feature-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3>Appointment Booking</h3>
                <p>Select preferred center and time to book your appointment</p>
            </div>

            <div class="feature-card">
                <div class="feature-image">
                    <img src="images/vaccin card.png" alt="Digital Vaccine Card">
                </div>
                <div class="feature-icon">
                    <i class="fas fa-id-card"></i>
                </div>
                <h3>Digital Vaccine Card</h3>
                <p>Receive digital vaccine certificate with QR code</p>
            </div>

            
        </div>
    </section>
    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <h3>50,000+</h3>
                <p>Registered Users</p>
            </div>
            <div class="stat-item">
                <h3>500+</h3>
                <p>Vaccination Centers</p>
            </div>
            <div class="stat-item">
                <h3>100,000+</h3>
                <p>Doses Administered</p>
            </div>
            <div class="stat-item">
                <h3>98%</h3>
                <p>User Satisfaction</p>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works" id="how-it-works">
        <div class="section-title">
            <h2>How It Works</h2>
            <p>Get vaccinated in 4 simple steps</p>
        </div>
        <div class="steps">
            <div class="step">
                <div class="step-number">step-1</div>
                <h3>Register</h3>
                <p>Create account using your NID information</p>
            </div>
            <div class="step">
                <div class="step-number">step-2</div>
                <h3>Book Appointment</h3>
                <p>Select time slot from nearby centers</p>
            </div>
            <div class="step">
                <div class="step-number">step-3</div>
                <h3>Get Vaccinated</h3>
                <p>Visit center on scheduled date for vaccination</p>
            </div>
            <div class="step">
                <div class="step-number">step-4</div>
                <h3>Receive Card</h3>
                <p>Get your digital vaccine card instantly</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-content">
            <h2>Ready to Get Vaccinated?</h2>
            <p>Join thousands of Bangladeshis who have already secured their health with our digital vaccination system</p>
            <a href="#" class="btn-primary" onclick="redirectToRegister()">Register Now</a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-content">
            <div class="footer-section">
                <h3>VaccineTrack</h3>
                <p>Digital Vaccination Platform of Bangladesh Government</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Vaccination Centers</a></li>
                    <li><a href="#">Vaccine Schedule</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Help Center</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <ul>
                    <li><i class="fas fa-phone"></i> Helpline: 16247</li>
                    <li><i class="fas fa-envelope"></i> Email: info@vaccinetrack.gov.bd</li>
                    <li><i class="fas fa-map-marker-alt"></i> Address: Health Ministry, Dhaka</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 VaccineTrack. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Theme toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('theme-toggle');
            const themeIcon = themeToggle.querySelector('i');

            // Check for saved theme preference or default to light
            const currentTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', currentTheme);
            updateThemeIcon(currentTheme);

            themeToggle.addEventListener('click', () => {
                const currentTheme = document.documentElement.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                
                document.documentElement.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeIcon(newTheme);
            });

            function updateThemeIcon(theme) {
                if (theme === 'dark') {
                    themeIcon.className = 'fas fa-sun';
                } else {
                    themeIcon.className = 'fas fa-moon';
                }
            }

            // Mobile menu toggle
            const hamburger = document.querySelector('.hamburger');
            const navLinks = document.querySelector('.nav-links');

            hamburger.addEventListener('click', () => {
                navLinks.classList.toggle('active');
                hamburger.classList.toggle('active');
            });

            // Dropdown functionality
            const dropdowns = document.querySelectorAll('.dropdown');
            
            dropdowns.forEach(dropdown => {
                const toggle = dropdown.querySelector('.dropdown-toggle');
                const menu = dropdown.querySelector('.dropdown-menu');
                
                toggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    // Close other dropdowns
                    dropdowns.forEach(other => {
                        if (other !== dropdown) {
                            other.classList.remove('active');
                        }
                    });
                    // Toggle current dropdown
                    dropdown.classList.toggle('active');
                });
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.dropdown')) {
                    dropdowns.forEach(dropdown => {
                        dropdown.classList.remove('active');
                    });
                }
            });

            // Add scroll effect to navbar
            window.addEventListener('scroll', () => {
                const header = document.querySelector('header');
                if (window.scrollY > 100) {
                    header.style.background = 'rgba(255, 255, 255, 0.95)';
                    header.style.backdropFilter = 'blur(10px)';
                } else {
                    header.style.background = 'var(--white)';
                    header.style.backdropFilter = 'none';
                }
            });

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add loading animation to feature cards
            const featureCards = document.querySelectorAll('.feature-card');
            featureCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('fade-in');
            });
        });

        // Redirect functions
        function redirectToLogin() {
            alert('Redirecting to login page...');
            // window.location.href = '/login';
        }

        function redirectToRegister() {
            alert('Redirecting to registration page...');
            // window.location.href = '/register';
        }
    </script>
</body>
</html>