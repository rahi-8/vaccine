<!-- vaccine_distribution.php -->
<?php
session_start();

// Check if authority is logged in
if (!isset($_SESSION['authority_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "vaccine_registration");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$authority_id = $_SESSION['authority_id'];
$authority_region = $_SESSION['authority_region'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $center_id = $_POST['center_id'];
    $vaccine_type = $_POST['vaccine_type'];
    $quantity = $_POST['quantity'];
    $batch_number = $_POST['batch_number'];
    $distribution_date = $_POST['distribution_date'];
    $notes = $_POST['notes'];

    // Insert distribution record
    $stmt = $conn->prepare("INSERT INTO vaccine_distribution (center_id, authority_id, vaccine_type, quantity, batch_number, distribution_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisisss", $center_id, $authority_id, $vaccine_type, $quantity, $batch_number, $distribution_date, $notes);
    
    if ($stmt->execute()) {
        // Update center's vaccine count
        $update_stmt = $conn->prepare("UPDATE vaccine_centers SET total_vaccines = total_vaccines + ? WHERE id = ?");
        $update_stmt->bind_param("ii", $quantity, $center_id);
        $update_stmt->execute();
        
        $_SESSION['success_message'] = "Vaccine distribution recorded successfully!";
    } else {
        $_SESSION['error_message'] = "Error recording distribution: " . $conn->error;
    }
    
    header("Location: vaccine_distribution.php");
    exit();
}

// Get centers in authority's region
$centers_query = "SELECT id, center_name FROM vaccine_centers WHERE region = ?";
$stmt = $conn->prepare($centers_query);
$stmt->bind_param("s", $authority_region);
$stmt->execute();
$centers = $stmt->get_result();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccine Distribution</title>
    <style>
        /* Add the same styles as authority.php */
        /* You can move these to a separate CSS file for reusability */
    </style>
</head>
<body>
    <!-- Same navbar as authority.php -->
    <nav class="top-navbar">
        <div class="logo">HealthHub</div>
        <div class="hamburger" id="hamburger">&#9776;</div>
        <ul class="nav-menu" id="nav-menu">
            <li><a href="authority.php">Dashboard</a></li>
            <li class="active"><a href="vaccine_distribution.php">Vaccine Distribution</a></li>
            <li><a href="monitor_wastage.php">Monitor Wastage</a></li>
            <li><a href="analyze_data.php">Analyze Data</a></li>
        </ul>
        <div class="user-info">
            <button class="theme-toggle" id="themeToggle">🌙</button>
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['authority_fullname']); ?></span>
        </div>
    </nav>

    <main class="main-content">
        <header>
            <h1>Vaccine Distribution</h1>
            <p>Manage vaccine allocation to centers in <?php echo htmlspecialchars($authority_region); ?></p>
        </header>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
        <?php endif; ?>

        <div class="distribution-form">
            <h2>Distribute Vaccines</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="center_id">Vaccine Center:</label>
                    <select name="center_id" id="center_id" required>
                        <option value="">Select Center</option>
                        <?php while($center = $centers->fetch_assoc()): ?>
                            <option value="<?php echo $center['id']; ?>"><?php echo htmlspecialchars($center['center_name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="vaccine_type">Vaccine Type:</label>
                    <select name="vaccine_type" id="vaccine_type" required>
                        <option value="">Select Type</option>
                        <option value="Typhoid">Typhoid</option>
                        <option value="COVID-19">COVID-19</option>
                        <option value="Influenza">Influenza</option>
                        <option value="Hepatitis B">Hepatitis B</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="number" name="quantity" id="quantity" min="1" required>
                </div>

                <div class="form-group">
                    <label for="batch_number">Batch Number:</label>
                    <input type="text" name="batch_number" id="batch_number" required>
                </div>

                <div class="form-group">
                    <label for="distribution_date">Distribution Date:</label>
                    <input type="date" name="distribution_date" id="distribution_date" required>
                </div>

                <div class="form-group">
                    <label for="notes">Notes:</label>
                    <textarea name="notes" id="notes" rows="3"></textarea>
                </div>

                <button type="submit" class="submit-btn">Distribute Vaccines</button>
            </form>
        </div>
    </main>

    <script>
        // Add the same JavaScript functionality as authority.php
        // Hamburger menu, theme toggle, etc.
    </script>
</body>
</html>