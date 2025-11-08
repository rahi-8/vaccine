<?php
// download.php - Session Data Check সহ
session_start();

// Check if session data exists
if (!isset($_SESSION['download_data'])) {
    // If no session data, show friendly message
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Download Vaccine Card</title>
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

            .message-container {
                background: white;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                padding: 40px;
                max-width: 500px;
                width: 100%;
                text-align: center;
            }

            .info-message {
                background: #d1ecf1;
                border: 1px solid #bee5eb;
                color: #0c5460;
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
        <div class="message-container">
            <div class="info-message">
                <h2>📋 No Registration Data Found</h2>
                <p>Please complete your vaccine registration first to download the card.</p>
                <p>You will be automatically redirected to the registration page.</p>
            </div>
            
            <div>
                <a href="form1.php" class="btn">💉 Start Registration</a>
                <a href="index.html" class="btn">🏠 Home Page</a>
            </div>
        </div>

        <script>
            // Auto redirect to registration page after 5 seconds
            setTimeout(function() {
                window.location.href = 'form1.php';
            }, 5000);
        </script>
    </body>
    </html>
    <?php
    exit();
}

// If session data exists, show the download page
$data = $_SESSION['download_data'];

$vaccine_type = $data['vaccine_type'];
$full_name = $data['full_name'];
$father_name = $data['father_name'];
$mother_name = $data['mother_name'];
$date_of_birth = $data['date_of_birth'];
$nid_number = $data['nid_number'];
$gender = $data['gender'];
$permanent_address = $data['permanent_address'];
$present_address = $data['present_address'];
$blood_group = $data['blood_group'];
$marital_status = $data['marital_status'];
$occupation = $data['occupation'];
$center_name = $data['center_name'];
$reg_no = $data['reg_no'];
$registration_date = $data['registration_date'];
$registration_id = $data['registration_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Vaccine Card - <?php echo $reg_no; ?></title>
    <style>
        /* আপনার আগের complete CSS এখানে থাকবে */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #9aff9a 0%, #c3cfe2 100%);
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .download-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 1000px;
            width: 100%;
            text-align: center;
        }

        /* বাকি CSS আপনার আগের মতোই থাকবে */
        /* ... */
    </style>
</head>
<body>
    <div class="download-container">
        <!-- আপনার vaccine card HTML এখানে থাকবে -->
        
        <div class="vaccine-card" id="vaccineCard">
            <!-- Card content -->
        </div>

        <div class="download-buttons">
            <button onclick="downloadPDF()" class="btn btn-download">
                📥 Download PDF
            </button>
            <button onclick="window.print()" class="btn btn-print">
                🖨️ Print Card
            </button>
            <a href="index.html" class="btn btn-back">
                🏠 Home Page
            </a>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const cardElement = document.getElementById('vaccineCard');
            const opt = {
                margin: 10,
                filename: 'vaccine-card-<?php echo $reg_no; ?>.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            
            html2pdf().set(opt).from(cardElement).save();
        }

        // Auto download after 2 seconds
        window.onload = function() {
            setTimeout(() => {
                downloadPDF();
            }, 2000);
        };
    </script>
</body>
</html>