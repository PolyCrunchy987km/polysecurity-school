<?php
require_once 'vendor/autoload.php';
use Twilio\Rest\Client;

session_start();

// Your Twilio Credentials (from console.twilio.com)
$sid    = "YOUR_TWILIO_ACCOUNT_SID";
$token  = "YOUR_TWILIO_AUTH_TOKEN";
$twilioNumber = "+1234567890"; // Your Twilio phone number

$twilio = new Client($sid, $token);

// Step 1: Send the code to ANY international number (E.164 format, e.g., +33612345678)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['phone'])) {
    $phone = $_POST['phone'];
    $code = rand(100000, 999999); // 6-digit code
    
    $_SESSION['verify_code'] = $code;
    $_SESSION['verify_phone'] = $phone;

    try {
        $twilio->messages->create(
            $phone, // To
            [
                'from' => $twilioNumber,
                'body' => "Your verification code is: {$code}"
            ]
        );
        echo "Code sent successfully! <form method='POST'><input type='text' name='code' placeholder='Enter 6-digit code'><button type='submit'>Verify</button></form>";
    } catch (Exception $e) {
        echo "Error sending SMS: " . $e->getMessage();
    }
}

// Step 2: Check the code entered by the user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['code'])) {
    if ((int)$_POST['code'] === $_SESSION['verify_code']) {
        echo "Success! Phone number verified.";
        // Clear session and proceed with user registration
    } else {
        echo "Invalid code. Try again.";
    }
}
?>

<!-- Step 0: Form to enter the phone number -->
<form method="POST">
    <label>Phone (include country code, e.g., +1... or +33...):</label>
    <input type="text" name="phone" placeholder="+15551234567" required>
    <button type="submit">Send Code</button>
</form>