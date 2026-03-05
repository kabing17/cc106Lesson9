<?php
session_start();
require 'vendor/autoload.php';

use Google\Client;

if (isset($_SESSION['email'])) {
    header("Location: welcome.php");
    exit();
}

$config = require __DIR__ . '/config.php';

$client = new Client();
$client->setClientId($config['google_client_id']);
$client->setClientSecret($config['google_client_secret']);
$client->setRedirectUri($config['google_redirect_uri']);
$client->addScope("email");
$client->addScope("profile");

$login_url = $client->createAuthUrl();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login with Google</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h1 class="auth-title">Welcome back</h1>
            <p class="auth-subtitle">Sign in with Google or get a one-time code.</p>
        </div>

        <div class="google-signin">
            <a href="<?php echo $login_url; ?>">
                <img src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png" alt="Sign in with Google">
            </a>
        </div>

        <div class="divider">
            <span class="divider-line"></span>
            <span>Or continue with email</span>
            <span class="divider-line"></span>
        </div>

        <form action="send_code.php" method="POST">
            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input class="form-input" type="email" id="email" name="email" placeholder="you@example.com" required>
                <p class="helper-text">We’ll send a 6-digit code to this email.</p>
            </div>
            <button class="primary-button" type="submit">Send verification code</button>
        </form>

        <p class="footer-text">By continuing, you agree to our terms and privacy policy.</p>
    </div>
</body>
</html>