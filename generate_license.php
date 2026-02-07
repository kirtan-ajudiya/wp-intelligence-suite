<?php
// Script to generate a valid WP Intelligence Suite Pro license key
$secret = 'wpis_offline_secret_key_123';
$data = array( 'domain' => 'test.local' ); // Adjust domain if needed

$json = json_encode( $data );
$sig  = hash_hmac( 'sha256', $json, $secret );
$payload = array(
    'data' => $data,
    'sig'  => $sig,
);

$key = base64_encode( json_encode( $payload ) );

echo "<h1>WP Intelligence Suite Pro License Key</h1>";
echo "<p>Use this key to activate Pro features:</p>";
echo "<textarea rows='4' cols='80' readonly>" . $key . "</textarea>";
