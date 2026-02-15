#!/usr/bin/env php
<?php

/**
 * Script de Prueba - Verificar API sin Postman
 * Usa cURL para hacer peticiones a la API
 */

$base_url = 'http://localhost:8000';

// Credenciales de prueba
$email = 'admin@example.com';
$password = 'password';

echo "\n╔════════════════════════════════════════════════╗\n";
echo "║  PRUEBA DE API - VERIFICAR ENDPOINTS         ║\n";
echo "╚════════════════════════════════════════════════╝\n\n";

// Función para hacer petición POST
function post_request($url, $data) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return [
        'http_code' => $http_code,
        'body' => $response,
        'error' => $error,
    ];
}

// Función para hacer petición GET
function get_request($url, $token = null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    
    $headers = [
        'Accept: application/json',
    ];
    
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return [
        'http_code' => $http_code,
        'body' => $response,
        'error' => $error,
    ];
}

// 1. Prueba Login
echo "1️⃣  PRUEBIENDO LOGIN\n";
echo "   POST /api/login\n";
echo "   Email: $email\n";
echo "   Password: $password\n\n";

$login_response = post_request("$base_url/api/login", [
    'email' => $email,
    'password' => $password,
]);

echo "   Status: {$login_response['http_code']}\n";

if ($login_response['error']) {
    echo "   ❌ Error CURL: {$login_response['error']}\n\n";
} else {
    $body = json_decode($login_response['body'], true);
    echo "   📤 Response:\n";
    echo "   " . json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";
    
    // Extraer token si existe
    if (isset($body['token'])) {
        $token = $body['token'];
        echo "   ✅ Token obtenido: " . substr($token, 0, 20) . "...\n\n";
        
        // 2. Prueba GET /api/me con token
        echo "2️⃣  PRUEBANDO GET /api/me CON TOKEN\n";
        $me_response = get_request("$base_url/api/me", $token);
        
        echo "   Status: {$me_response['http_code']}\n";
        if ($me_response['error']) {
            echo "   ❌ Error: {$me_response['error']}\n\n";
        } else {
            $body = json_decode($me_response['body'], true);
            echo "   📤 Response:\n";
            echo "   " . json_encode($body, JSON_PRETTY_PRINT) . "\n\n";
        }
        
        // 3. Prueba GET /api/users con token
        echo "3️⃣  PRUEBANDO GET /api/users\n";
        $users_response = get_request("$base_url/api/users", $token);
        
        echo "   Status: {$users_response['http_code']}\n";
        if ($users_response['error']) {
            echo "   ❌ Error: {$users_response['error']}\n\n";
        } else {
            $body = json_decode($users_response['body'], true);
            echo "   📤 Response (primeros 500 caracteres):\n";
            echo "   " . substr(json_encode($body, JSON_PRETTY_PRINT), 0, 500) . "...\n\n";
        }
    } else {
        echo "   ⚠️  No se obtuvo token. Respuesta completa:\n";
        echo json_encode($body, JSON_PRETTY_PRINT) . "\n\n";
    }
}

echo "═══════════════════════════════════════════════\n";
echo "✅ Prueba completada\n\n";
