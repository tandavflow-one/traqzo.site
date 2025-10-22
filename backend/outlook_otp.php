<?php
// backend/outlook_otp.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Read POST data
$input = json_decode(file_get_contents('php://input'), true);

if ($input['action'] == 'send_otp') {
    $client_email = $input['email'];
    $client_phone = $input['phone'];
    $otp_code = rand(100000, 999999);
    
    // Create temp directory if not exists
    if (!is_dir('temp_otp')) {
        mkdir('temp_otp', 0777, true);
    }
    
    // Save OTP temporarily (1 hour expiry)
    file_put_contents("temp_otp/{$client_email}.txt", $otp_code . '|' . time());
    
    // For now, return OTP (we'll implement real email later)
    echo json_encode([
        'status' => 'success',
        'message' => 'OTP generated successfully',
        'otp' => $otp_code, // Remove this in production
        'debug' => 'Real Outlook email will be implemented next'
    ]);
    
} elseif ($input['action'] == 'verify_otp') {
    $client_email = $input['email'];
    $entered_otp = $input['otp'];
    
    $otp_file = "temp_otp/{$client_email}.txt";
    
    if (file_exists($otp_file)) {
        list($saved_otp, $timestamp) = explode('|', file_get_contents($otp_file));
        
        // Check if OTP is expired (1 hour)
        if ((time() - $timestamp) > 3600) {
            echo json_encode(['status' => 'error', 'message' => 'OTP expired']);
        } elseif ($saved_otp == $entered_otp) {
            // OTP verified - clean up
            unlink($otp_file);
            echo json_encode(['status' => 'success', 'message' => 'OTP verified']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid OTP']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'OTP not found']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
}
?>