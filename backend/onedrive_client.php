<?php
// backend/onedrive_client.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Read POST data
$input = json_decode(file_get_contents('php://input'), true);

if ($input['action'] == 'create_client') {
    $client_data = $input['client_data'];
    $client_code = $client_data['code'];
    
    // OneDrive path - adjust based on your OneDrive location
    $onedrive_base = "C:/Users/shush/OneDrive/TraqzoBusiness";
    $client_folder = "{$onedrive_base}/clients/{$client_code}";
    
    // Create directories if they don't exist
    if (!is_dir($onedrive_base)) {
        mkdir($onedrive_base, 0777, true);
    }
    if (!is_dir("{$onedrive_base}/clients")) {
        mkdir("{$onedrive_base}/clients", 0777, true);
    }
    if (!is_dir($client_folder)) {
        mkdir($client_folder, 0777, true);
    }
    
    // Create client files
    $profile_data = [
        'code' => $client_code,
        'companyName' => $client_data['companyName'],
        'contactPerson' => $client_data['contactPerson'],
        'email' => $client_data['email'],
        'phone' => $client_data['phone'],
        'businessType' => $client_data['businessType'],
        'gstNumber' => $client_data['gstNumber'],
        'signupDate' => $client_data['signupDate'],
        'status' => 'active'
    ];
    
    $shipments_data = [];
    $insights_data = [
        'Welcome to Traqzo! Your dashboard will update with real data after your first shipment.',
        'AI Invoice Agent ready - will auto-generate tax invoices for your shipments.',
        'Pro tip: Complete your business profile for better AI insights.'
    ];
    
    // Save files
    file_put_contents("{$client_folder}/profile.json", json_encode($profile_data, JSON_PRETTY_PRINT));
    file_put_contents("{$client_folder}/shipments.json", json_encode($shipments_data, JSON_PRETTY_PRINT));
    file_put_contents("{$client_folder}/insights.json", json_encode($insights_data, JSON_PRETTY_PRINT));
    
    echo json_encode([
        'status' => 'success', 
        'message' => 'Client created in OneDrive',
        'client_code' => $client_code,
        'folder_path' => $client_folder
    ]);
    
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
}
?>