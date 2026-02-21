<?php
require 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic sanitization
    $name = sanitize_input($_POST['name'] ?? '');
    $dob = sanitize_input($_POST['dob'] ?? '');
    $citizen_number = sanitize_input($_POST['citizen_number'] ?? '');
    $mobile = sanitize_input($_POST['mobile'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $district = sanitize_input($_POST['district'] ?? '');
    $municipality = sanitize_input($_POST['municipality'] ?? '');
    $ward_no = sanitize_input($_POST['ward_no'] ?? '');
    
    // Store full data as JSON for reference
    $full_data = json_encode($_POST);
    
    // Handle File Upload
    $photo_name = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/kyc/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_name = $upload_dir . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo_name);
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO kyc_applications (name, dob, citizen_number, mobile, email, district, municipality, ward_no, photo, full_data) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $dob, $citizen_number, $mobile, $email, $district, $municipality, $ward_no, $photo_name, $full_data]);
        
        // Success redirect
        header("Location: kyc.php?status=success");
        exit;
    } catch (PDOException $e) {
        die("Error submitting KYC: " . $e->getMessage());
    }
} else {
    header("Location: kyc.php");
    exit;
}
?>
