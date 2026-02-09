<?php
session_start();

$login = $_POST['login'];
$password = $_POST['password'];

$auth_data = [
    'login' => $login,
    'password' => $password
];

$ch = curl_init('https://auth.permaviat.ru/api/authenticate');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($auth_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if(isset($result['token'])) {
    $token_parts = explode('.', $result['token']);
    if(count($token_parts) === 3) {
        $payload = json_decode(base64_decode($token_parts[1]), true);
        
        $_SESSION['user'] = $payload['userId'] ?? -1;
        $_SESSION['role'] = $payload['role'] ?? 0;
        $_SESSION['token'] = $result['token'];
    }
    echo $result['token'];
} else {
    echo ""; 
}
?>