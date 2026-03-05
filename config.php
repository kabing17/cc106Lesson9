<?php

/**
 * Prefer setting these via environment variables in production.
 * For local XAMPP, you can paste the values directly here.
 */
return [
    'google_client_id' => getenv('GOOGLE_CLIENT_ID') ?: 'client id',
    'google_client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: 'client secret',
    'google_redirect_uri' => getenv('GOOGLE_REDIRECT_URI') ?: 'http://localhost/login_auth/oauth2callback.php',
];

