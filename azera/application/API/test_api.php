<?php
// Simple test script for JWT API

// Configuration
$base_url = 'http://localhost/vendbox.v1';
$username = 'admin'; // Replace with your actual username
$password = '1234'; // Replace with your actual password

echo "Testing VendBox JWT API\n";
echo "=======================\n\n";

// 1. Test login endpoint
echo "1. Testing login endpoint...\n";

$login_data = json_encode([
    'username' => $username,
    'password' => $password
]);

$ch = curl_init("$base_url/api/auth/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $login_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code != 200) {
    echo "Login failed with HTTP code $http_code\n";
    echo "Response: $response\n\n";
    die("Cannot continue testing without authentication\n");
}

echo "Login successful!\n";
$data = json_decode($response, true);
$token = $data['token'] ?? null;

if (!$token) {
    die("Failed to get token from response\n");
}

echo "Received token: " . substr($token, 0, 20) . "...\n\n";

// 2. Test verify endpoint
echo "2. Testing verify endpoint...\n";

$ch = curl_init("$base_url/api/auth/verify");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Verify endpoint returned HTTP code: $http_code\n";
echo "Response: $response\n\n";

// 3. Test user profile endpoint
echo "3. Testing user profile endpoint...\n";

$ch = curl_init("$base_url/api/users/profile");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Profile endpoint returned HTTP code: $http_code\n";
echo "Response: $response\n\n";

// 4. Test users list endpoint
echo "4. Testing users list endpoint...\n";

$ch = curl_init("$base_url/api/users");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Users list endpoint returned HTTP code: $http_code\n";
echo "Response: $response\n\n";

// 5. Test refresh token endpoint
echo "5. Testing refresh token endpoint...\n";

$ch = curl_init("$base_url/api/auth/refresh");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $token
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Refresh token endpoint returned HTTP code: $http_code\n";
echo "Response: $response\n";

echo "\nAPI testing complete!\n";
