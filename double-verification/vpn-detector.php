<?php
// Example using the free IPHub API (you need an API key)
function isVpnIp(string $ip): bool
{
    $apiKey = 'YOUR_IPHUB_API_KEY';
    $url    = "https://iphub.info/api/ip/{$ip}";

    $opts = [
        'http' => [
            'header' => "X-Key: {$apiKey}\r\n",
            'timeout'=> 2,
        ],
    ];
    $context = stream_context_create($opts);
    $result  = @file_get_contents($url, false, $context);
    if ($result === false) return false;               // API error → assume OK

    $data = json_decode($result, true);
    // iphub returns "block": 1 for VPN/proxy, 0 for residential, 2 for hosting
    return ($data['block'] ?? 0) === 1;
}

// Usage
$visitorIp = $_SERVER['REMOTE_ADDR'];
if (isVpnIp($visitorIp)) {
    // block or redirect
    header('HTTP/1.1 403 Forbidden');
    exit('Access from VPNs is not allowed.');
}
?>