<?php
// process.php - ID Card Verification
session_start();
require_once 'config.php';

// Initialize variables
$success = false;
$errors = [];
$id_card_info = null;
$reg_no = '';
$registration_id = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Detect which vaccine type from referrer
    $referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
    $vaccine_type = "Unknown";
    
    if (strpos($referrer, 'form1.php') !== false) {
        $vaccine_type = "Influenza (Flu)";
    } elseif (strpos($referrer, 'form2.php') !== false) {
        $vaccine_type = "Typhoid";
    } elseif (strpos($referrer, 'form3.php') !== false) {
        $vaccine_type = "Polio";
    }
    
    // Collect form data
    $nid_number = isset($_POST['nid_number']) ? $conn->real_escape_string(trim($_POST['nid_number'])) : '';
    $dob = isset($_POST['dob']) ? $conn->real_escape_string(trim($_POST['dob'])) : '';
    
    // ID Card Database
    $id_cards = [
        '1234567890123' => [
            'full_name' => 'আহমেদ হাসান',
            'father_name' => 'মোঃ রফিকুল ইসলাম',
            'mother_name' => 'আয়েশা বেগম',
            'date_of_birth' => '1990-05-15',
            'permanent_address' => '১২৩/ক, গ্রীন রোড, মোহাম্মদপুর, ঢাকা',
            'present_address' => '১২৩/ক, গ্রীন রোড, মোহাম্মদপুর, ঢাকা',
            'blood_group' => 'O+',
            'gender' => 'male',
            'marital_status' => 'unmarried',
            'occupation' => 'ব্যবসায়ী'
        ],
        '9876543210987' => [
            'full_name' => 'সুমাইয়া আক্তার',
            'father_name' => 'মোঃ জাহিদ হাসান',
            'mother_name' => 'ফাতেমা বেগম',
            'date_of_birth' => '1995-08-22',
            'permanent_address' => '৪৫৬, মিরপুর রোড, ঢাকা',
            'present_address' => '৪৫৬, মিরপুর রোড, ঢাকা',
            'blood_group' => 'A+',
            'gender' => 'female',
            'marital_status' => 'married',
            'occupation' => 'শিক্ষিকা'
        ],
        '4567891230456' => [
            'full_name' => 'রিয়াদ আহমেদ',
            'father_name' => 'মোঃ সেলিম রহমান',
            'mother_name' => 'নাজমা আক্তার',
            'date_of_birth' => '1988-12-10',
            'permanent_address' => '৭৮৯, উত্তরা সেক্টর-৭, ঢাকা',
            'present_address' => '৭৮৯, উত্তরা সেক্টর-৭, ঢাকা',
            'blood_group' => 'B+',
            'gender' => 'male',
            'marital_status' => 'married',
            'occupation' => 'প্রকৌশলী'
        ]
    ];
    
    // Validation
    if (empty($nid_number)) {
        $errors[] = "NID number is required";
    } elseif (strlen($nid_number) != 13 || !is_numeric($nid_number)) {
        $errors[] = "NID number must be 13 digits";
    }
    
    if (empty($dob)) {
        $errors[] = "Date of birth is required";
    }
    
    // ID Card Verification
    if (empty($errors)) {
        if (array_key_exists($nid_number, $id_cards)) {
            $id_card_info = $id_cards[$nid_number];
            
            // Check if provided DOB matches ID card
            if ($dob != $id_card_info['date_of_birth']) {
                $errors[] = "Date of birth does not match ID card information";
            }
            
        } else {
            $errors[] = "Invalid NID number. Please check and try again.";
        }
    }
    
    // If no errors and ID card verified, proceed with registration
    if (empty($errors) && $id_card_info) {
        // Generate registration number
        $reg_no = "VAC-" . date('Ymd') . "-" . rand(1000, 9999);
        
        // Vaccination centers
        $center_name = 'ঢাকা মেডিকেল কলেজ হাসপাতাল';
        
        // Check if already registered for this vaccine
        $check_sql = "SELECT id FROM registrations WHERE nid_number = '$nid_number' AND vaccine_type = '$vaccine_type'";
        $check_result = $conn->query($check_sql);
        
        if ($check_result && $check_result->num_rows > 0) {
            $errors[] = "This NID number is already registered for $vaccine_type Vaccine";
        } else {
            // Insert data into database
            $sql = "INSERT INTO registrations (vaccine_type, full_name, father_name, mother_name, date_of_birth, nid_number, gender, permanent_address, present_address, blood_group, marital_status, occupation, center_name, reg_no) 
                    VALUES ('$vaccine_type', 
                            '{$id_card_info['full_name']}', 
                            '{$id_card_info['father_name']}', 
                            '{$id_card_info['mother_name']}', 
                            '{$id_card_info['date_of_birth']}', 
                            '$nid_number', 
                            '{$id_card_info['gender']}', 
                            '{$id_card_info['permanent_address']}', 
                            '{$id_card_info['present_address']}', 
                            '{$id_card_info['blood_group']}', 
                            '{$id_card_info['marital_status']}', 
                            '{$id_card_info['occupation']}', 
                            '$center_name', 
                            '$reg_no')";
            
            if ($conn->query($sql) === TRUE) {
                $success = true;
                $registration_id = $conn->insert_id;
                
                // Store in session for potential download
                $_SESSION['registration_data'] = [
                    'reg_no' => $reg_no,
                    'vaccine_type' => $vaccine_type,
                    'full_name' => $id_card_info['full_name'],
                    'nid_number' => $nid_number,
                    'registration_id' => $registration_id
                ];
                
            } else {
                $errors[] = "Database error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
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
            max-width: 800px;
            width: 100%;
        }

        .success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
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
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #28a745;
        }

        .btn-success:hover {
            background: #218838;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }

        .info-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
        }

        .info-box h3 {
            color: #0066cc;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <?php if ($success): ?>
            <div class="success">
                <h2>✅ Registration Successful!</h2>
                <p>Your registration has been completed successfully.</p>
                <div class="info-box">
                    <h3>Registration Details:</h3>
                    <p><strong>Registration Number:</strong> <?php echo $reg_no; ?></p>
                    <p><strong>Vaccine Type:</strong> <?php echo $vaccine_type; ?></p>
                    <p><strong>Name:</strong> <?php echo $id_card_info['full_name']; ?></p>
                    <p><strong>NID Number:</strong> <?php echo $nid_number; ?></p>
                    <p><strong>Center:</strong> ঢাকা মেডিকেল কলেজ হাসপাতাল</p>
                </div>
                <p><strong>⚠️ Important:</strong> Please save your Registration Number for future reference.</p>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="download-form.php" class="btn btn-success">
                    📥 Download Vaccine Card
                </a>
                <a href="index.html" class="btn">🏠 Home Page</a>
                <a href="form1.php" class="btn">➕ Another Registration</a>
            </div>

        <?php elseif (!empty($errors)): ?>
            <div class="error">
                <h2>❌ Registration Failed</h2>
                <p>Please correct the following errors:</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div style="text-align: center;">
                <button onclick="history.back()" class="btn">↩️ Go Back to Form</button>
                <a href="index.html" class="btn">🏠 Home Page</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Auto-redirect to download form after 3 seconds if successful
        <?php if ($success): ?>
        setTimeout(function() {
            // You can add auto-redirect here if needed
        }, 3000);
        <?php endif; ?>
    </script>
</body>
</html>
<?php
$conn->close();
?>