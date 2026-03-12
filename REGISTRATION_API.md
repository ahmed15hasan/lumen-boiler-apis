# Registration API Documentation

## Overview

The registration endpoint allows new companies and their first user (super admin) to register in the system.

## Endpoint

```
POST /api/auth/register
```

## Request Headers

```
Content-Type: application/json
```

## Request Body

```json
{
    "company_name": "string (required, max 255 chars)",
    "name": "string (required, max 255 chars)",
    "email": "string (required, valid email format)",
    "password": "string (required, min 8 chars, 1 uppercase, 1 number)"
}
```

### Example Request

```json
{
    "company_name": "Acme Corporation",
    "name": "John Doe",
    "email": "john@acme.com",
    "password": "SecurePass123"
}
```

## Response Codes

### 201 Created - Success

User and company successfully created. Returns user data and tokens.

```json
{
    "message": "Registration successful",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@acme.com",
        "role": {
            "id": 1,
            "name": "Super Administrator",
            "slug": "super_admin",
            "description": "Company owner with full access"
        },
        "company": {
            "id": 1,
            "name": "Acme Corporation",
            "created_at": "2026-03-11T10:30:00.000000Z"
        }
    },
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "refresh_token": "abc123def456ghi789...",
    "token_type": "bearer",
    "expires_in": 900
}
```

### 400 Bad Request - Missing Required Fields

One or more required fields are missing from the request.

```json
{
    "error": "Bad request",
    "message": "Missing required fields: company_name, email"
}
```

### 409 Conflict - Email Already Exists

The provided email address is already registered in the system.

```json
{
    "error": "Email already in use"
}
```

### 422 Unprocessable Entity - Validation Error

The request data failed validation rules.

```json
{
    "error": "Validation error",
    "messages": {
        "company_name": ["Company name cannot exceed 255 characters"],
        "password": [
            "Password must be at least 8 characters long",
            "Password must contain at least one uppercase letter and one number"
        ],
        "email": ["The email must be a valid email address"]
    }
}
```

### 500 Internal Server Error

An unexpected error occurred during registration.

```json
{
    "error": "Registration failed",
    "message": "An error occurred during registration. Please try again."
}
```

## Validation Rules

### company_name

- Required
- String
- Maximum 255 characters

### name

- Required
- String
- Maximum 255 characters

### email

- Required
- String
- Valid email format
- Must be unique (not already registered)

### password

- Required
- String
- Minimum 8 characters
- Must contain at least one uppercase letter (A-Z)
- Must contain at least one number (0-9)

## Authentication Tokens

### Access Token

- Type: JWT (JSON Web Token)
- Expiration: 15 minutes (900 seconds)
- Usage: Include in Authorization header as `Bearer {access_token}` for authenticated requests

### Refresh Token

- Type: Random string (64 characters)
- Expiration: 7 days (10080 minutes)
- Storage: Hashed using SHA-256 algorithm in database
- Usage: Used to obtain new access tokens when they expire

## Database Operations

The registration process performs the following operations in a transaction:

1. **Create Company Record**
    - Inserts new company with provided name

2. **Create User Record**
    - Links to created company
    - Assigns super_admin role
    - Hashes password using bcrypt

3. **Generate Access Token**
    - Creates JWT with 15-minute expiration

4. **Create Refresh Token**
    - Generates random 64-character string
    - Stores SHA-256 hash in database
    - Sets 7-day expiration

## cURL Example

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "company_name": "Acme Corporation",
    "name": "John Doe",
    "email": "john@acme.com",
    "password": "SecurePass123"
  }'
```

## Postman Example

1. Method: `POST`
2. URL: `http://localhost:8000/api/auth/register`
3. Headers:
    - `Content-Type`: `application/json`
4. Body (raw JSON):

```json
{
    "company_name": "Acme Corporation",
    "name": "John Doe",
    "email": "john@acme.com",
    "password": "SecurePass123"
}
```

## Security Considerations

1. **Password Storage**: Passwords are hashed using bcrypt before storage
2. **Refresh Token Storage**: Only the SHA-256 hash is stored, not the plain token
3. **Transaction Safety**: All database operations are wrapped in a transaction
4. **Email Uniqueness**: Duplicate email registrations are prevented
5. **Input Validation**: All inputs are validated before processing

## Role Assignment

Upon registration, users are automatically assigned the **super_admin** role, which grants:

- Full access to all company resources
- Ability to manage users within their company
- Complete CRUD permissions on all modules
- Company ownership privileges

## Next Steps After Registration

1. Store both tokens securely on the client side
2. Use access token for authenticated API requests
3. When access token expires (15 minutes), use refresh token to obtain a new one
4. Redirect user to dashboard or main application interface
