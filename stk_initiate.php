<?php
if (isset($_POST['submit'])) {

    date_default_timezone_set('Africa/Nairobi');

    // Credentials
    $consumerKey = 'nk16Y74eSbTaGQgc9WF8j6FigApqOMWr';
    $consumerSecret = '40fD1vRXCq90XFaU';

    $BusinessShortCode = '174379';
    $Passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';

    $PartyA = $_POST['phone'];
    $Amount = $_POST['amount'];

    $AccountReference = "2255";
    $TransactionDesc = "Test Payment";

    $Timestamp = date('YmdHis');
    $Password = base64_encode($BusinessShortCode . $Passkey . $Timestamp);

    // STEP 1: Generate Access Token
    $url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERPWD, $consumerKey . ':' . $consumerSecret);

    $response = curl_exec($curl);
    $result = json_decode($response);

    $access_token = $result->access_token;

    curl_close($curl);

    // STEP 2: Initiate STK Push
    $stkUrl = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $stkUrl);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $access_token
    ]);

    $callbackURL = 'https://your-heroku-app.herokuapp.com/index.php';

    $curl_post_data = [
        "BusinessShortCode" => $BusinessShortCode,
        "Password" => $Password,
        "Timestamp" => $Timestamp,
        "TransactionType" => "CustomerPayBillOnline",
        "Amount" => $Amount,
        "PartyA" => $PartyA,
        "PartyB" => $BusinessShortCode,
        "PhoneNumber" => $PartyA,
        "CallBackURL" => $callbackURL,
        "AccountReference" => $AccountReference,
        "TransactionDesc" => $TransactionDesc
    ];

    $data_string = json_encode($curl_post_data);

    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($curl);

    curl_close($curl);

    echo $response;
}
?>
