# Security Rules
globs: backend/**/*.php

## SQL Injection Prevention
- PDO prepared statements ALWAYS — zero exceptions
- Never: `"SELECT * FROM patients WHERE id = " . $_GET['id']`
- Always: `$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = :id"); $stmt->execute([':id' => $id]);`

## Password Handling
- Hash: `password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])`
- Verify: `password_verify($input, $stored_hash)`
- Never store plaintext, never log passwords
- Minimum length: 8 characters (validate before hashing)

## JWT
- Library: firebase/php-jwt (installed via composer)
- Store secret in .env as JWT_SECRET (min 32 chars)
- Token payload: { userId, email, role, exp }
- Expiry: 3600 seconds (1 hour) — from .env JWT_EXPIRY
- Verify on EVERY protected route — see middleware/AuthMiddleware.php
- Send as: `Authorization: Bearer <token>` header

## CORS (set in backend/index.php ONLY)
```php
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
```
- Never set * in CORS origin for auth-protected APIs
- Handle OPTIONS preflight: if method is OPTIONS → 200 and exit

## Input Sanitization
- Always trim() string inputs before validation
- Type cast integers: (int)$_GET['id']
- Validate email: filter_var($email, FILTER_VALIDATE_EMAIL)
- Never trust Content-Type header alone — always validate body structure

## What to NEVER do
- Never expose DB credentials in error messages
- Never return password_hash in API responses
- Never skip auth middleware on a whim — all /api/* except /api/auth/* need auth
- Never log patient data to files (HIPAA-adjacent concern)
