# PHP Style Guide
globs: backend/**/*.php

## PHP Version
PHP 8.2 — use modern features freely:
- Named arguments, match expressions, nullsafe operator (?->)
- Constructor property promotion
- Typed properties, return types, union types

## Structure
```
backend/
├── index.php           ← Entry point: CORS, autoload, router dispatch
├── config/
│   └── db.php          ← PDO connection (reads .env)
├── routes/
│   └── api.php         ← All route definitions
├── controllers/        ← One file per resource
│   ├── PatientController.php
│   ├── DoctorController.php
│   ├── ReferralController.php
│   └── AuthController.php
└── middleware/
    └── AuthMiddleware.php ← JWT verification
```

## Naming Conventions
- Classes: PascalCase (PatientController)
- Methods: camelCase (getAll, storePatient)
- Variables: camelCase ($patientId, $requestBody)
- Constants: UPPER_SNAKE_CASE (JWT_SECRET)
- Files: match class name exactly

## Controller Template
Every controller:
1. Takes PDO $db in constructor
2. Has method per route (index, show, store, update, destroy)
3. Uses jsonResponse() private method for all output
4. Never accesses $_GET/$_POST directly — reads parsed input

## Error Handling
- Wrap all DB operations in try/catch(PDOException $e)
- Log errors: error_log($e->getMessage()) — never expose to client
- Return appropriate HTTP status + message in jsonResponse()

## Environment Variables
- Read via parse_ini_file(__DIR__ . '/../../.env')
- Never hardcode credentials
- All config values in .env, accessed through config/db.php
