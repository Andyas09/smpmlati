<?php
function sendWhatsApp($number, $message, $extra_params = [])
{
    $url = "https://app.mpwa.net/send-message";

    if (!function_exists('curl_init')) {
        return [
            'success' => false,
            'response' => null,
            'raw_response' => null,
            'http_code' => 0,
            'error' => 'CURL extension is not installed or enabled on this server.'
        ];
    }
    
    // Format nomor WA (hapus karakter non-angka dan ubah 0 di depan jadi 62)
    $number = preg_replace('/[^0-9]/', '', $number);
    if (substr($number, 0, 1) == '0') {
        $number = '62' . substr($number, 1);
    }

    $payload = array_merge([
        "api_key" => defined('MPWA_API_KEY') ? MPWA_API_KEY : '',
        "sender" => defined('MPWA_SENDER') ? MPWA_SENDER : '',
        "number" => $number,
        "message" => $message
    ], $extra_params);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return [
        'success' => ($httpcode == 200),
        'response' => json_decode($response, true),
        'raw_response' => $response,
        'http_code' => $httpcode,
        'error' => $error
    ];
}

function sendWhatsAppMedia($number, $url, $media_type = 'document', $caption = '', $extra_params = [])
{
    $api_url = "https://app.mpwa.net/send-media";

    // Format nomor WA
    $number = preg_replace('/[^0-9]/', '', $number);
    if (substr($number, 0, 1) == '0') {
        $number = '62' . substr($number, 1);
    }

    $payload = array_merge([
        "api_key" => defined('MPWA_API_KEY') ? MPWA_API_KEY : '',
        "sender" => defined('MPWA_SENDER') ? MPWA_SENDER : '',
        "number" => $number,
        "media_type" => $media_type,
        "caption" => $caption,
        "url" => $url
    ], $extra_params);

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60); // Media butuh waktu lebih lama

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return [
        'success' => ($httpcode == 200),
        'response' => json_decode($response, true),
        'raw_response' => $response,
        'http_code' => $httpcode,
        'error' => $error
    ];
}
?>