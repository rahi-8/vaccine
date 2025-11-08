<?php
// view_registrations.php
require_once 'config.php';

$sql = "SELECT * FROM registrations ORDER BY registration_date DESC";
$result = $conn->query($sql);

// Get counts by vaccine type
$count_sql = "SELECT vaccine_type, COUNT(*) as count FROM registrations GROUP BY vaccine_type";
$count_result = $conn->query($count_sql);
$vaccine_counts = [];
while($row = $count_result->fetch_assoc()) {
    $vaccine_counts[$row['vaccine_type']] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Registrations</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #9aff9a 0%, #c3cfe2 100%);
            padding: 20px;
            color: #201f1f;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .stats-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            min-width: 150px;
        }

        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #3498db;
        }

        .stat-label {
            color: #666;
            margin-top: 5px;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #3498db;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 10px 5px;
            transition: all 0.3s;
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .count {
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            margin-bottom: 20px;
            display: inline-block;
        }

        .vaccine-badge {
            background: #e74c3c;
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .influenza { background: #3498db; }
        .typhoid { background: #e67e22; }
        .polio { background: #9b59b6; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 All Vaccine Registration Records</h1>
            <div class="count">
                Total Registrations: <?php echo $result->num_rows; ?>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo $vaccine_counts['Influenza (Flu)'] ?? 0; ?></div>
                <div class="stat-label">Influenza</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $vaccine_counts['Typhoid'] ?? 0; ?></div>
                <div class="stat-label">Typhoid</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $vaccine_counts['Polio'] ?? 0; ?></div>
                <div class="stat-label">Polio</div>
            </div>
        </div>

        <div style="text-align: center; margin-bottom: 20px;">
            <a href="index.html" class="btn">🏠 Home Page</a>
            <a href="form1.html" class="btn">💉 Influenza Form</a>
            <a href="form2.html" class="btn">💉 Typhoid Form</a>
            <a href="form3.html" class="btn">💉 Polio Form</a>
            <a href="export.php" class="btn" style="background: #27ae60;">📊 Export to Excel</a>
        </div>

        <div class="table-container">
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vaccine Type</th>
                            <th>Date of Birth</th>
                            <th>Birth Registration</th>
                            <th>Gender</th>
                            <th>Registration Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): 
                            $badge_class = '';
                            if ($row['vaccine_type'] == 'Influenza (Flu)') $badge_class = 'influenza';
                            elseif ($row['vaccine_type'] == 'Typhoid') $badge_class = 'typhoid';
                            elseif ($row['vaccine_type'] == 'Polio') $badge_class = 'polio';
                        ?>
                        <tr>
                            <td>VAC-<?php echo $row['id']; ?></td>
                            <td>
                                <span class="vaccine-badge <?php echo $badge_class; ?>">
                                    <?php echo $row['vaccine_type']; ?>
                                </span>
                            </td>
                            <td><?php echo $row['day'] . '/' . $row['month'] . '/' . $row['year']; ?></td>
                            <td><?php echo $row['birth_reg']; ?></td>
                            <td><?php echo ucfirst($row['gender']); ?></td>
                            <td><?php echo date('M j, Y g:i A', strtotime($row['registration_date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; color: #666;">No registrations found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>