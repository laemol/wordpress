<?php
/**
 * Plugin Name: Local CA bundle
 * Description: Use PHP's CA bundle instead of WordPress' outdated one (fixes cURL error 60 locally).
 */
add_action('http_api_curl', function ($handle) {
    $ca = ini_get('curl.cainfo');
    if ($ca && is_readable($ca)) {
        curl_setopt($handle, CURLOPT_CAINFO, $ca);
    }
}, 10, 1);
