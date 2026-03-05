<?php
session_start();
require 'vendor/autoload.php';

use Google\Client;
use Google\Service\Oauth2;

$config = require __DIR__ . '/config.php';

$client = new Client();
$client->setClientId($config['google_client_id']);
$client->setClientSecret($config['google_client_secret']);
$client->setRedirectUri($config['google_redirect_uri']);
$client->addScope("email");
$client->addScope("profile");

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (!isset($token['error'])) {
        $client->setAccessToken($token['access_token']);
        $google_oauth = new Oauth2($client);
        $google_account_info = $google_oauth->userinfo->get();
        session_regenerate_id(true);
        $_SESSION['email'] = $google_account_info->email;
        $_SESSION['name'] = $google_account_info->name;
        header('Location: welcome.php');
        exit();
    } else {
        http_response_code(400);
        echo "Error logging in with Google.";
    }
} else {
    header('Location: index.php');
    exit();
}