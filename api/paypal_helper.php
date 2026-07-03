<?php
require_once '../config/config.php';

function getPayPalAccessToken() {
    $clientId = $_ENV['PAYPAL_CLIENT_ID'] ?? '';
    $secret = $_ENV['PAYPAL_SECRET'] ?? '';
    $mode = $_ENV['PAYPAL_MODE'] ?? 'sandbox';

    $baseUrl = $mode === 'sandbox' ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . '/v1/oauth2/token');
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
    curl_setopt($ch, CURLOPT_USERPWD, $clientId . ":" . $secret);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");

    $result = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        return null;
    }

    $json = json_decode($result, true);
    return $json['access_token'] ?? null;
}
