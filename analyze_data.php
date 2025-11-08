<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analyze Data</title>
    <link rel="stylesheet" href="analyze_data.css">
</head>
<body>
    <!-- Top Navbar -->
    <nav class="top-navbar">
        <div class="logo">HealthHub</div>
        <div class="hamburger" id="hamburger">&#9776;</div>
        <ul class="nav-menu" id="nav-menu">
            <li><a href="authorities.html">Dashboard</a></li>
            <li><a href="vaccine_distribution.html">Vaccine Distribution</a></li>
            <li><a href="monitor_wastage.html">Monitor Wastage</a></li>
            <li class="active"><a href="#">Analyze Data</a></li>
        </ul>
        <div class="user-info">Welcome, Authority</div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <header>
            <h1>Analyze Vaccine Data</h1>
        </header>

        <!-- Filter Section -->
        <section class="filter-section">
            <div class="filter-item">
                <label for="center">Center:</label>
                <select id="center">
                    <option value="">All Centers</option>
                    <option value="center1">Center 1</option>
                    <option value="center2">Center 2</option>
                </select>
            </div>
            <div class="filter-item">
                <label for="vaccine">Vaccine Type:</label>
                <select id="vaccine">
                    <option value="">All Vaccines</option>
                    <option value="pfizer">Pfizer</option>
                    <option value="moderna">Moderna</option>
                    <option value="astrazeneca">AstraZeneca</option>
                </select>
            </div>
            <div class="filter-item">
                <label for="from-date">From:</label>
                <input type="date" id="from-date">
            </div>
            <div class="filter-item">
                <label for="to-date">To:</label>
                <input type="date" id="to-date">
            </div>
            <button class="filter-btn">Filter</button>
        </section>

        <!-- Charts Section -->
        <section class="charts-section">
            <h2>Statistics</h2>
            <div class="charts">
                <div class="chart-card">
                    <h3>Vaccine Distribution</h3>
                    <div class="chart-placeholder">[Chart Here]</div>
                </div>
                <div class="chart-card">
                    <h3>Wastage Overview</h3>
                    <div class="chart-placeholder">[Chart Here]</div>
                </div>
                <div class="chart-card">
                    <h3>Remaining Stock</h3>
                    <div class="chart-placeholder">[Chart Here]</div>
                </div>
            </div>
        </section>

        <!-- Data Table Section -->
        <section class="data-table">
            <h2>Data Table</h2>
            <input type="text" placeholder="Search data..." id="search">
            <table>
                <thead>
                    <tr>
                        <th>Center</th>
                        <th>Vaccine Type</th>
                        <th>Total Stock</th>
                        <th>Distributed</th>
                        <th>Wasted</th>
                        <th>Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Center 1</td>
                        <td>Pfizer</td>
                        <td>500</td>
                        <td>200</td>
                        <td>10</td>
                        <td>290</td>
                    </tr>
                    <tr>
                        <td>Center 2</td>
                        <td>Moderna</td>
                        <td>300</td>
                        <td>150</td>
                        <td>5</td>
                        <td>145</td>
