<?php
session_start();
require '../functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];
    
    if($id && ($action == 'approve' || $action == 'reject')) {
        $stmt = $pdo->prepare("UPDATE kyc_applications SET status = ? WHERE id = ?");
        $stmt->execute([$action, $id]);
        
        // If approved, add to members table
        if($action == 'approve') {
            $stmt = $pdo->prepare("SELECT * FROM kyc_applications WHERE id = ?");
            $stmt->execute([$id]);
            $app = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($app) {
                // Generate membership number (e.g., EKTA20260001)
                $year = date('Y');
                $stmt = $pdo->query("SELECT COUNT(*) FROM members WHERE YEAR(joined_date) = $year");
                $count = $stmt->fetchColumn();
                $membershipNumber = 'EKTA' . $year . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
                
                $stmt = $pdo->prepare("INSERT INTO members (
                    name, dob, citizen_number, mobile, email, district, municipality, ward_no, photo, membership_number
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $app['name'],
                    $app['dob'],
                    $app['citizen_number'],
                    $app['mobile'],
                    $app['email'],
                    $app['district'],
                    $app['municipality'],
                    $app['ward_no'],
                    $app['photo'],
                    $membershipNumber
                ]);
            }
        }
    }
}

header('Location: view_kyc.php?id=' . $id);
exit;
?>
