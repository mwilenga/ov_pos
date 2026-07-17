# API Testing Examples

## Using curl

### 1. Login to get JWT token

```bash
curl -X POST http://localhost/vendbox.v1/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username": "admin", "password": "yourpassword"}'
```

Expected response:
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "user": {
    "person_id": 1,
    "username": "admin",
    "first_name": "John",
    "last_name": "Doe"
  }
}
```

### 2. Verify token

```bash
curl -X GET http://localhost/vendbox.v1/api/auth/verify \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
```

### 3. Get user profile (protected endpoint)

```bash
curl -X GET http://localhost/vendbox.v1/api/users/profile \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
```

### 4. Get all users (protected endpoint)

```bash
curl -X GET http://localhost/vendbox.v1/api/users \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
```

### 5. Get specific user (protected endpoint)

```bash
curl -X GET http://localhost/vendbox.v1/api/users/1 \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
```

## Using Postman

1. Create a new request collection
2. Add a POST request to http://localhost/vendbox.v1/api/auth/login with JSON body:
   ```json
   {
     "username": "admin",
     "password": "yourpassword"
   }
   ```
3. Execute the request and copy the token from the response
4. For subsequent requests, add an Authorization header:
   `Authorization: Bearer your_copied_token`

## Testing with PHP script

Save this as `test_api.php` in your project root:

```php
<?php
// Test login and get token
$login_data = json_encode([
    'username' => 'admin',
    'password' => 'yourpassword'
]);

$ch = curl_init('http://localhost/vendbox.v1/api/auth/login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $login_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
curl_close($ch);

echo "Login Response:\n";
echo $response . "\n\n";

$data = json_decode($response, true);
$token = $data['token'] ?? null;

if (!$token) {
    die("Failed to get token\n");
}

// Test verify endpoint
$ch = curl_init('http://localhost/vendbox.v1/api/auth/verify');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token
]);

$response = curl_exec($ch);
curl_close($ch);

echo "Verify Response:\n";
echo $response . "\n\n";

// Test user profile endpoint
$ch = curl_init('http://localhost/vendbox.v1/api/users/profile');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token
]);

$response = curl_exec($ch);
curl_close($ch);

echo "Profile Response:\n";
echo $response . "\n\n";
```
