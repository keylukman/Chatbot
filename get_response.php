<?php
// Mengambil data JSON yang dikirim oleh JavaScript
header('Content-Type: application/json; charset=utf-8');
$json = file_get_contents('php://input');
$data = json_decode($json, true);

$user_message = isset($data['message']) ? $data['message'] : '';

// Alamat API Python Flask kamu
$python_api_url = "http://127.0.0.1:5000/get_response";

// Kirim request ke Python (gunakan cURL jika tersedia, fallback ke file_get_contents jika tidak)
$response = false;
$err = null;
$httpCode = 0;

if (function_exists('curl_init')) {
    $ch = curl_init($python_api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array("message" => $user_message)));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    // Eksekusi dan ambil jawaban dari Python
    $response = curl_exec($ch);
    $err = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
} else {
    // Fallback: gunakan file_get_contents dengan context HTTP
    $opts = array(
        'http' => array(
            'method'  => 'POST',
            'header'  => "Content-Type: application/json\r\n",
            'content' => json_encode(array("message" => $user_message)),
            'timeout' => 10
        )
    );
    $context = stream_context_create($opts);
    $response = @file_get_contents($python_api_url, false, $context);
    if ($response === false) {
        $err = 'file_get_contents failed';
        if (isset($http_response_header) && preg_match('#HTTP/\d+\.\d+\s+(\d+)#', $http_response_header[0], $m)) $httpCode = (int)$m[1];
    } else {
        if (isset($http_response_header) && preg_match('#HTTP/\d+\.\d+\s+(\d+)#', $http_response_header[0], $m)) $httpCode = (int)$m[1];
    }
}

if ($response === false || $err) {
    // Kembalikan JSON error yang konsisten untuk frontend
    http_response_code(502);
    echo json_encode(array("reply" => "Gagal menghubungi server chatbot. Error: " . ($err ?: 'unknown')));
    exit;
}

// Jika API tidak mengembalikan JSON, bungkus menjadi format yang diharapkan
$decoded = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    // Tidak valid JSON: kirim balik pesan default
    echo json_encode(array("reply" => "Server chatbot mengembalikan respon tidak valid."));
    exit;
}

// Kirim balik jawaban ke tampilan Chatbox (as JSON)
echo json_encode($decoded);
?>