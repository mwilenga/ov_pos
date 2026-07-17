# VendBox API Documentation

This document outlines how to use the VendBox API, with a focus on the JWT Authentication system.

## Authentication

All protected API endpoints require authentication using JSON Web Tokens (JWT). The authentication flow is as follows:

1. Obtain a JWT token by authenticating with username and password
2. Include the JWT token in the Authorization header for subsequent requests
3. Refresh the token before it expires to maintain an authenticated session

### Authentication Endpoints

#### Login

**Endpoint:** `POST /api/auth/login`

**Description:** Authenticates a user and returns a JWT token.

**Request Body:**
```json
{
  "username": "your_username",
  "password": "your_password"
}
```

**Response:**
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

#### Verify Token

**Endpoint:** `GET /api/auth/verify`

**Description:** Verifies if a JWT token is valid and returns the associated user information.

**Headers:**
```
Authorization: Bearer [your_jwt_token]
```

**Response:**
```json
{
  "user": {
    "person_id": 1,
    "username": "admin",
    "first_name": "John",
    "last_name": "Doe"
  }
}
```

#### Refresh Token

**Endpoint:** `POST /api/auth/refresh`

**Description:** Refreshes an existing valid JWT token and returns a new token.

**Headers:**
```
Authorization: Bearer [your_jwt_token]
```

**Response:**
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

## Protected Endpoints

All protected endpoints require the JWT token to be included in the Authorization header:

```
Authorization: Bearer [your_jwt_token]
```

### User Endpoints

#### Get Current User Profile

**Endpoint:** `GET /api/users/profile`

**Description:** Returns the profile of the currently authenticated user.

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "username": "admin",
    "first_name": "John",
    "last_name": "Doe",
    "email": "admin@example.com",
    "language": "en-US",
    "phone_number": "555-123-4567"
  }
}
```

#### Get All Users

**Endpoint:** `GET /api/users`

**Description:** Returns a paginated list of all users.

**Query Parameters:**
- `limit` (optional): Number of results to return (default: 20)
- `offset` (optional): Offset for pagination (default: 0)

**Response:**
```json
{
  "success": true,
  "total": 10,
  "data": [
    {
      "id": 1,
      "username": "admin",
      "first_name": "John",
      "last_name": "Doe",
      "email": "admin@example.com"
    },
    {
      "id": 2,
      "username": "cashier",
      "first_name": "Jane",
      "last_name": "Smith",
      "email": "jane@example.com"
    }
  ],
  "pagination": {
    "limit": 20,
    "offset": 0
  }
}
```

#### Get User by ID

**Endpoint:** `GET /api/users/{id}`

**Description:** Returns information about a specific user.

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "username": "admin",
    "first_name": "John",
    "last_name": "Doe",
    "email": "admin@example.com",
    "phone_number": "555-123-4567"
  }
}
```

## Error Handling

All API endpoints return appropriate HTTP status codes:

- `200 OK`: Request successful
- `400 Bad Request`: Invalid input or missing parameters
- `401 Unauthorized`: Authentication failed or invalid token
- `404 Not Found`: Resource not found
- `500 Internal Server Error`: Server error

Error responses include a JSON object with an error message:

```json
{
  "error": "Detailed error message"
}
```

## JWT Token Structure

The JWT tokens issued by this API have the following structure:

**Header:**
```json
{
  "alg": "HS256",
  "typ": "JWT"
}
```

**Payload:**
```json
{
  "iss": "https://yourdomain.com", // Issuer
  "aud": "https://yourdomain.com", // Audience
  "iat": 1625097600, // Issued at timestamp
  "nbf": 1625097600, // Not before timestamp
  "exp": 1625184000, // Expiry timestamp (24 hours after issuance)
  "person_id": 1, // User ID
  "username": "admin",
  "first_name": "John",
  "last_name": "Doe"
}
```

## Implementation Notes

- Tokens expire after 24 hours
- Use the refresh token endpoint to get a new token before expiry
- All protected endpoints will return a 401 Unauthorized response if the token is invalid or expired
