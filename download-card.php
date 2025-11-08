<?php
// download-card.php - শুধু Card Show করবে + Download/Print Options
session_start();

// Check if session data exists
if (!isset($_SESSION['download_data'])) {
    header("Location: download-form.php");
    exit();
}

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

// Gender Bengali
$gender_bn = ($gender == 'male') ? 'পুরুষ' : 'মহিলা';

// Marital Status Bengali
$marital_status_bn = ($marital_status == 'married') ? 'বিবাহিত' : 'অবিবাহিত';

// Calculate age from date of birth
$dob = new DateTime($date_of_birth);
$now = new DateTime();
$age = $now->diff($dob)->y;

// Division and District based on address
function getDivisionDistrictFromAddress($address) {
    $divisions = [
        'ঢাকা' => ['ঢাকা', 'গাজীপুর', 'নারায়ণগঞ্জ', 'মানিকগঞ্জ', 'নরসিংদী'],
        'চট্টগ্রাম' => ['চট্টগ্রাম', 'কক্সবাজার', 'রাঙ্গামাটি', 'বান্দরবান', 'খাগড়াছড়ি'],
        'রাজশাহী' => ['রাজশাহী', 'বগুড়া', 'পাবনা', 'সিরাজগঞ্জ', 'নাটোর'],
        'খুলনা' => ['খুলনা', 'যশোর', 'সাতক্ষীরা', 'বাগেরহাট', 'কুষ্টিয়া'],
        'বরিশাল' => ['বরিশাল', 'পটুয়াখালী', 'ভোলা', 'পিরোজপুর', 'বরগুনা'],
        'সিলেট' => ['সিলেট', 'মৌলভীবাজার', 'হবিগঞ্জ', 'সুনামগঞ্জ'],
        'রংপুর' => ['রংপুর', 'দিনাজপুর', 'নীলফামারী', 'গাইবান্ধা', 'কুড়িগ্রাম'],
        'ময়মনসিংহ' => ['ময়মনসিংহ', 'শেরপুর', 'জামালপুর', 'নেত্রকোণा']
    ];
    
    foreach ($divisions as $division => $districts) {
        foreach ($districts as $district) {
            if (strpos($address, $district) !== false) {
                return [
                    'division' => $division,
                    'district' => $district
                ];
            }
        }
    }
    
    // Default to Dhaka if not found
    return [
        'division' => 'ঢাকা',
        'district' => 'ঢাকা'
    ];
}

// Vaccine centers by division
function getVaccineCenterByDivision($division) {
    $centers = [
        'ঢাকা' => 'ঢাকা মেডিকেল কলেজ হাসপাতাল',
        'চট্টগ্রাম' => 'চট্টগ্রাম মেডিকেল কলেজ হাসপাতাল',
        'রাজশাহী' => 'রাজশাহী মেডিকেল কলেজ হাসপাতাল', 
        'খুলনা' => 'খুলনা মেডিকেল কলেজ হাসপাতাল',
        'বরিশাল' => 'বরিশাল শের-ই-বাংলা মেডিকেল কলেজ হাসপাতাল',
        'সিলেট' => 'সিলেট এম.এ.জি. ওসমানী মেডিকেল কলেজ হাসপাতাল',
        'রংপুর' => 'রংপুর মেডিকেল কলেজ হাসপাতাল',
        'ময়মনসিংহ' => 'ময়মনসিংহ মেডিকেল কলেজ হাসপাতাল'
    ];
    
    return $centers[$division] ?? 'ঢাকা মেডিকেল কলেজ হাসপাতাল';
}

$location = getDivisionDistrictFromAddress($present_address);
$division = $location['division'];
$district = $location['district'];
$vaccine_center = getVaccineCenterByDivision($division);
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ভ্যাকসিন কার্ড - <?php echo $reg_no; ?></title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'SolaimanLipi', 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .controls {
            margin-bottom: 15px;
            text-align: center;
        }

        .btn {
            padding: 10px 20px;
            margin: 0 8px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-download {
            background: #27ae60;
            color: white;
        }

        .btn-print {
            background: #e67e22;
            color: white;
        }

        .btn-home {
            background: #3498db;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .cards-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            align-items: stretch; /* This makes both cards same height */
            max-width: 900px;
            width: 100%;
        }

        .card-section {
            background: white;
            border: 2px solid #2c3e50;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
        }

        .front-side {
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            padding: 25px; /* More padding for bigger look */
            width: 100%;
            max-width: 450px; /* Slightly wider */
            flex: 1; /* Take available space */
        }

        .back-side {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 20px;
            width: 100%;
            max-width: 420px;
            flex: 1; /* Take available space */
        }

        .card-header {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
            padding: 18px;
            border-radius: 10px 10px 0 0;
            margin: -25px -25px 18px -25px;
            text-align: center;
            position: relative;
        }

        .back-side .card-header {
            margin: -20px -20px 15px -20px;
            padding: 15px;
        }

        .govt-logo {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 22px;
            background: white;
            color: #3498db;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .vaccine-badge {
            background: #e74c3c;
            color: white;
            padding: 7px 18px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
            margin-top: 8px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 15px 0;
        }

        .back-side .info-grid {
            gap: 8px;
            margin: 12px 0;
        }

        .info-item {
            padding: 7px 0;
            border-bottom: 1px dotted #ecf0f1;
        }

        .back-side .info-item {
            padding: 6px 0;
        }

        .info-label {
            font-weight: bold;
            color: #2c3e50;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .back-side .info-label {
            font-size: 11px;
            margin-bottom: 2px;
        }

        .info-value {
            color: #34495e;
            font-size: 13px;
        }

        .back-side .info-value {
            font-size: 12px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .reg-number {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: bold;
            margin: 15px 0;
            display: inline-block;
            font-size: 14px;
            text-align: center;
        }

        .location-info {
            background: #e8f4fd;
            border: 1px solid #3498db;
            border-radius: 8px;
            padding: 12px;
            margin: 12px 0;
            text-align: center;
            font-size: 13px;
        }

        .back-side .location-info {
            padding: 10px;
            margin: 10px 0;
            font-size: 12px;
        }

        .location-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 8px;
        }

        .location-item {
            text-align: center;
            padding: 5px;
        }

        .qr-section {
            text-align: center;
            margin: 18px 0;
            padding: 15px;
            border: 1px solid #3498db;
            border-radius: 8px;
            background: white;
        }

        .back-side .qr-section {
            margin: 15px 0;
            padding: 12px;
        }

        .qr-placeholder {
            width: 90px;
            height: 90px;
            background: #f8f9fa;
            border: 1px dashed #3498db;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #3498db;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .back-side .qr-placeholder {
            width: 80px;
            height: 80px;
            font-size: 9px;
            margin-bottom: 6px;
        }

        .footer {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #3498db;
            text-align: center;
            font-size: 11px;
            color: #7f8c8d;
        }

        .back-side .footer {
            margin-top: 15px;
            padding-top: 12px;
            font-size: 10px;
        }

        .important-notes {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            font-size: 12px;
        }

        .back-side .important-notes {
            padding: 12px;
            margin: 12px 0;
            font-size: 11px;
        }

        /* Ensure both cards have same height */
        .card-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        @media print {
            body {
                background: white !important;
                padding: 5px !important;
            }
            .controls {
                display: none !important;
            }
            .cards-container {
                box-shadow: none !important;
                gap: 10px !important;
            }
            .card-section {
                box-shadow: none !important;
                border: 1px solid #000 !important;
                page-break-inside: avoid;
            }
        }

        @media (max-width: 768px) {
            .cards-container {
                flex-direction: column;
                align-items: center;
            }
            .card-section {
                max-width: 100%;
            }
            .front-side, .back-side {
                max-width: 100%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="controls">
        <button class="btn btn-download" onclick="downloadPDF()">
            📥 Download PDF
        </button>
        <button class="btn btn-print" onclick="window.print()">
            🖨️ Print Card
        </button>
        <a href="citizen_dashboard.php" class="btn btn-home">
            🏠 Home
        </a>
    </div>

    <div class="cards-container">
        <!-- Front Side of Card (Bigger) -->
        <div class="card-section front-side" id="frontCard">
            <div class="card-content">
                <div>
                    <div class="card-header">
                        <div class="govt-logo">গ</div>
                        <h3 style="margin: 0; font-size: 18px;">গণপ্রজাতন্ত্রী বাংলাদেশ</h3>
                        <div class="vaccine-badge">
                            <?php echo $vaccine_type; ?> ভ্যাকসিন
                        </div>
                    </div>

                    <div style="text-align: center;">
                        <div class="reg-number">নিবন্ধন নং: <?php echo $reg_no; ?></div>
                    </div>

                    <div class="location-info">
                        <strong>লোকেশন তথ্য</strong>
                        <div class="location-grid">
                            <div class="location-item">
                                <div style="font-size: 11px; color: #7f8c8d;">বিভাগ</div>
                                <div style="font-weight: bold; font-size: 13px;"><?php echo $division; ?></div>
                            </div>
                            <div class="location-item">
                                <div style="font-size: 11px; color: #7f8c8d;">জেলা</div>
                                <div style="font-weight: bold; font-size: 13px;"><?php echo $district; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="info-grid">
                        <div class="info-item full-width">
                            <div class="info-label">পূর্ণ নাম:</div>
                            <div class="info-value" style="font-size: 16px; font-weight: bold; color: #2c3e50;"><?php echo $full_name; ?></div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">এনআইডি নম্বর:</div>
                            <div class="info-value"><?php echo $nid_number; ?></div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">জন্ম তারিখ:</div>
                            <div class="info-value"><?php echo date('d/m/Y', strtotime($date_of_birth)); ?></div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">বয়স:</div>
                            <div class="info-value"><?php echo $age; ?> বছর</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">লিঙ্গ:</div>
                            <div class="info-value"><?php echo $gender_bn; ?></div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">রক্তের গ্রুপ:</div>
                            <div class="info-value"><?php echo $blood_group; ?></div>
                        </div>

                        <div class="info-item full-width">
                            <div class="info-label">ভ্যাকসিন কেন্দ্র:</div>
                            <div class="info-value" style="font-size: 12px; font-weight: bold; color: #e74c3c;"><?php echo $vaccine_center; ?></div>
                        </div>
                    </div>
                </div>

                <div class="footer">
                    <p>এই কার্ডটি সরকারি ভ্যাকসিন নিবন্ধনের প্রমাণপত্র</p>
                </div>
            </div>
        </div>

        <!-- Back Side of Card -->
        <div class="card-section back-side" id="backCard">
            <div class="card-content">
                <div>
                    <div class="card-header">
                        <h3 style="margin: 0; font-size: 16px;">অতিরিক্ত তথ্য</h3>
                    </div>

                    <div class="info-grid">
                        <div class="info-item full-width">
                            <div class="info-label">পিতার নাম:</div>
                            <div class="info-value"><?php echo $father_name; ?></div>
                        </div>

                        <div class="info-item full-width">
                            <div class="info-label">মাতার নাম:</div>
                            <div class="info-value"><?php echo $mother_name; ?></div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">বৈবাহিক অবস্থা:</div>
                            <div class="info-value"><?php echo $marital_status_bn; ?></div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">পেশা:</div>
                            <div class="info-value"><?php echo $occupation; ?></div>
                        </div>

                        <div class="info-item full-width">
                            <div class="info-label">স্থায়ী ঠিকানা:</div>
                            <div class="info-value" style="font-size: 11px;"><?php echo $permanent_address; ?></div>
                        </div>

                        <div class="info-item full-width">
                            <div class="info-label">বর্তমান ঠিকানা:</div>
                            <div class="info-value" style="font-size: 11px;"><?php echo $present_address; ?></div>
                        </div>
                    </div>

                    <div class="qr-section">
                        <div class="qr-placeholder">
                            QR Code
                        </div>
                        <div style="font-size: 10px; color: #7f8c8d;">
                            স্ক্যান করে ভেরিফাই করুন
                        </div>
                    </div>

                    <div class="important-notes">
                        <strong>গুরুত্বপূর্ণ নির্দেশাবলী:</strong><br>
                        • ভ্যাকসিন নেওয়ার সময় এই কার্ড সঙ্গে আনুন<br>
                        • কার্ডটি সুরক্ষিত রাখুন<br>
                        • কোনো সমস্যা হলে হেল্পলাইনে যোগাযোগ করুন
                    </div>
                </div>

                <div class="footer">
                    <p>ইস্যু তারিখ: <?php echo date('d/m/Y H:i'); ?> | কার্ড নং: <?php echo $reg_no; ?></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const frontCard = document.getElementById('frontCard').cloneNode(true);
            const backCard = document.getElementById('backCard').cloneNode(true);
            
            const container = document.createElement('div');
            container.style.display = 'flex';
            container.style.gap = '15px';
            container.style.padding = '15px';
            container.style.justifyContent = 'center';
            container.style.alignItems = 'stretch';
            container.appendChild(frontCard);
            container.appendChild(backCard);
            
            const opt = {
                margin: 5,
                filename: 'vaccine-card-<?php echo $reg_no; ?>.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { 
                    scale: 2,
                    useCORS: true,
                    logging: false
                },
                jsPDF: { 
                    unit: 'mm', 
                    format: 'a4',
                    orientation: 'landscape'
                }
            };
            
            html2pdf().set(opt).from(container).save();
        }

        // Prevent navigation away without user consent
        window.addEventListener('beforeunload', function (e) {
            e.preventDefault();
            e.returnValue = '';
        });

        // Allow navigation through our buttons
        document.querySelectorAll('a, button').forEach(element => {
            element.addEventListener('click', function() {
                window.removeEventListener('beforeunload', arguments.callee);
            });
        });

        // Ensure both cards have same height
        window.addEventListener('load', function() {
            const frontCard = document.getElementById('frontCard');
            const backCard = document.getElementById('backCard');
            
            const frontHeight = frontCard.offsetHeight;
            const backHeight = backCard.offsetHeight;
            
            if (frontHeight > backHeight) {
                backCard.style.minHeight = frontHeight + 'px';
            } else {
                frontCard.style.minHeight = backHeight + 'px';
            }
        });
    </script>
</body>
</html>