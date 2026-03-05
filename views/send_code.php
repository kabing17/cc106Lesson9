<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo 'Method Not Allowed. Use POST.';
    exit();
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

if (!$email) {
    http_response_code(400);
    echo 'Invalid email address.';
    exit();
}

try {
    $code = random_int(100000, 999999);
} catch (Exception $e) {
    http_response_code(500);
    echo 'Could not generate verification code.';
    exit();
}

$_SESSION['verification_email'] = $email;
$_SESSION['verification_code'] = $code;
$_SESSION['verification_expires'] = time() + 600; // 10 minutes

$subject = 'Your Verification Code';
$message = "Your verification code is: {$code}\n\nThis code will expire in 10 minutes.";
$headers = "From: no-reply@example.com\r\n";

$sent = @mail($email, $subject, $message, $headers);

header('Content-Type: application/json');

if ($sent) {
    echo json_encode([
        'success' => true,
        'message' => 'Verification code sent.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to send verification email. Check mail server configuration.'
    ]);
}

