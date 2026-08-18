<?php

declare(strict_types=1);

// Include setup file
require dirname(__DIR__, 2) . '/bootstrap.php';

// Step 1: Read the incoming POST data
$request = file_get_contents("php://input");

// Step 2: Secret hash verification
$secretHash = $_ENV['FLW_SECRET_HASH']; // Replace with your actual secret
$signature  = $_SERVER['HTTP_VERIF_HASH'] ?? '';

/*
// Uncomment this if Flutterwave switches to HMAC signature method in future
$expectedSignature = hash_hmac('sha256', $request, $secretHash);
if (!$signature || !hash_equals($expectedSignature, $signature)) {
    http_response_code(403);
    exit("Invalid signature.");
}
*/

if (!$signature || $signature !== $secretHash) {
    http_response_code(403);
    exit("Invalid signature.");
}

// Step 3: Send early response to Flutterwave (avoids timeout)
http_response_code(200);
ob_end_clean(); // Clean output buffer if there's any
flush();        // Ensure response is sent immediately

// Step 4: Decode JSON payload
$data = json_decode($request, true);

// Step 5: Optional logging for debugging
logMessage($data, 'print');

// Step 6: Handle only charge and transfer events
if (
    isset($data['event']) &&
    (strpos($data['event'], 'charge.') === 0 || strpos($data['event'], 'transfer.') === 0)
) {
    // Extract details
    $status    = $data['data']['status'];
    $reference = $data['data']['tx_ref'] ?? '';
    $customer  = $data['data']['customer'] ?? [];
    $name      = $customer['name'] ?? 'Unknown';
    $email     = $customer['email'] ?? 'no-email@example.com';

    // Step 7: Parse reference
    $parts = explode('-', $reference);

    if (count($parts) < 2) {
        logMessage("Invalid reference format: $reference\n", 'log');
        exit();
    }

    $action      = strtoupper(trim($parts[1] ?? '')); 
    $facilitator = strtoupper(trim($parts[2] ?? 'USR')); 

    // Process registration verifications separately
    if (in_array($action, ['REG', 'REQ'])) {

        // Create payload for API verifier
        $payload = [
            "id"        => $data['data']['id'] ?? null, 
            "reference" => $reference,
            "amount"    => $data['data']['amount'] ?? null,
            "status"    => $data['data']['status'] ?? null,
        ];

        $json = json_encode($payload);

        // cURL POST → API
        $ch = curl_init("https://mysite.com/api/payment/verify/auto");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Content-Length: " . strlen($json)
        ]);

        $response  = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        // Log both success or failure
        logMessage("Reference: $reference\nPayload: $json\nResponse: $response\nError: $curlError\n\n", 'log');

        return; // Stop processing → REG/REQ are not handled below
    }

    // Process e-commerce verifications separately
    if (in_array($action, ['TOP', 'WIT'])) {

        // Create payload for API verifier
        $payload = [
            "id"        => $data['data']['id'] ?? null,
            "reference" => $reference,
            "amount"    => $data['data']['amount'] ?? null,
            "status"    => $data['data']['status'] ?? null,
        ];

        $json = json_encode($payload);

        // cURL POST → API
        $ch = curl_init("https://mysite.com/api/wallet/payment/verify");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Content-Length: " . strlen($json)
        ]);

        $response  = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        // Log both success or failure
        logMessage("Reference: $reference\nPayload: $json\nResponse: $response\nError: $curlError\n\n", 'log');

        return; // Stop processing → TOP/WIT are not handled below
    }
}

/**
 * Parse request payload
*/
function logMessage(
    string $message, 
    string $display
): void {

    $logFile    = dirname(__DIR__) . '/storage/logs/flutterwave.log';
    $timestamp = date('Y-m-d H:i:s');
    $entry     = $display === 'print' ? print_r($message, true) : "[{$timestamp}] {$message}\n";

    error_log($entry, 3, $logFile);
    // file_put_contents($logFile, $entry, FILE_APPEND);
}
