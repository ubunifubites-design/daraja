<?php
header("Content-Type: application/json");

// Raw MPESA response
$mpesaResponse = file_get_contents('php://input');

// Save to a log file
file_put_contents("M_PESAConfirmationResponse.txt", $mpesaResponse . PHP_EOL, FILE_APPEND);

// Respond to Safaricom
echo json_encode([
    "ResultCode" => 0,
    "ResultDesc" => "Callback received successfully"
]);
