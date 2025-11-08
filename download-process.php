<?php
// download-process.php - Database থেকে Data Verify করে Download করাবে
session_start();
require_once 'config.php';

// Initialize variables
$errors = [];
$registration_data = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Collect form data
    $nid_number = isset($_POST['nid_number']) ? $conn->real_escape_string($_POST['nid_number']) : '';
    $vaccine_type = isset($_POST['vaccine_type']) ? $conn->real_escape_string($_POST['vaccine_type']) : '';
    
    // Validate inputs
    if (empty($nid_number)) {
        $errors[] = "NID number is required";
    } elseif (strlen($nid_number) != 13 || !is_numeric($nid_number)) {
        $errors[] = "NID number must be 13 digits";
    }
    
    if (empty($vaccine_type)) {
        $errors[] = "Vaccine type is required";
    }
    
    // If no errors, check database
    if (empty($errors)) {
        $sql = "SELECT * FROM registrations WHERE nid_number = '$nid_number' AND vaccine_type = '$vaccine_type'";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $db_data = $result->fetch_assoc();
            $registration_data = [
                'vaccine_type' => $db_data['vaccine_type'],
                'full_name' => $db_data['full_name'],
                'father_name' => $db_data['father_name'],
                'mother_name' => $db_data['mother_name'],
                'date_of_birth' => $db_data['date_of_birth'],
                'nid_number' => $db_data['nid_number'],
                'gender' => $db_data['gender'],
                'permanent_address' => $db_data['permanent_address'],
                'present_address' => $db_data['present_address'],
                'blood_group' => $db_data['blood_group'],
                'marital_status' => $db_data['marital_status'],
                'occupation' => $db_data['occupation'],
                'center_name' => $db_data['center_name'],
                'reg_no' => $db_data['reg_no'],
                'registration_date' => date('F j, Y, g:i a', strtotime($db_data['registration_date'])),
                'registration_id' => $db_data['id']
            ];
            
            // Store in session for download
            $_SESSION['download_data'] = $registration_data;
            
            // Redirect to download page
            header("Location: download-card.php");
            exit();
            
        } else {
            $errors[] = "No registration found with this NID number and vaccine type";
        }
    }
}

// If we reach here, there were errors
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Failed</title>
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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .result-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        .error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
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

        h2 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <div class="error">
            <h2>❌ Download Failed</h2>
            <p>We couldn't find your vaccine registration. Please check:</p>
            <ul style="text-align: left; margin: 15px 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Possible reasons:</strong></p>
            <ul style="text-align: left; margin: 15px 0; padding-left: 20px;">
                <li>You haven't registered for this vaccine type</li>
                <li>NID number is incorrect</li>
                <li>You selected wrong vaccine type</li>
            </ul>
        </div>
        
        <div>
            <a href="download-form.php" class="btn">↩️ Try Again</a>
            <a href="form1.php" class="btn">💉 New Registration</a>
            <a href="index.html" class="btn">🏠 Home Page</a>
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>