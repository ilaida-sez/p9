<?php
    $SECRET_KEY = 'cAtwa1kkEy';

    if(!isset(apache_request_headers()['token']) || empty(apache_request_headers()['token'])) { 
        header('HTTP/1.0 403 Forbidden'); 
        exit; 
    }
    
    $token = apache_request_headers()['token'];
    $token_parts = explode('.', $token);
    
    if(count($token_parts) !== 3) {
        header('HTTP/1.0 401 Unauthorized');
        exit;
    }
    
    $header_base64 = $token_parts[0];
    $payload = $token_parts[1];
    $signatureJMT = $token_parts[2];

    $header = json_decode(base64_decode($header_base64));
    $unsignedToken = $header_base64.'.'.$payload;
    
    $signature = base64_encode(hash_hmac($header->alg, $unsignedToken, $SECRET_KEY));

    if($signatureJMT == $signature) {
        header('HTTP/1.0 200 OK');
        echo "Доступ к API разрешён.";
    } else {
        header('HTTP/1.0 401 Unauthorized');
    }
?>