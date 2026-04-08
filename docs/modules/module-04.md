# Module 04 — Auth + JWT
Weeks: 7–8 | Hours: 12 | Concept: Password hashing, JWT, role-based access control

## Learning Objective
Students add authentication to the API. Every protected route requires
a valid JWT. Role-based guards restrict what each user can access.

## Solution Files to Build
1. `database/migrations/003_users_table.sql`
2. `backend/controllers/AuthController.php` (register, login)
3. `backend/middleware/AuthMiddleware.php`
4. Update `backend/routes/api.php` — add auth routes, protect others
5. `backend/helpers/JwtHelper.php`

## Auth Flow
```
POST /api/auth/register  → hash password → insert user → return JWT
POST /api/auth/login     → find user → verify password → return JWT
GET  /api/patients       → AuthMiddleware reads Bearer token → validates → allows/denies
```

## JWT Payload Structure
```json
{ "userId": 1, "email": "doctor@hospital.lk", "role": "doctor", "exp": 1234567890 }
```

## Roles and Permissions
| Role | Can do |
|---|---|
| admin | Everything |
| doctor | Read/update own patients and referrals |
| receptionist | Create patients, read referrals only |

## Scaffold Files for Students
- `database/migrations/003_users_table.sql` → scaffold
- `backend/controllers/AuthController.php` → scaffold (strip register + login logic)
- `backend/middleware/AuthMiddleware.php` → scaffold (strip verification logic)
- `backend/helpers/JwtHelper.php` → NEVER scaffold (copy verbatim — too complex for exercise)

## Teaching Notes
- Start: why not store passwords in plaintext? Live demo of bcrypt cost factor
- Explain JWT structure: header.payload.signature — use jwt.io in class
- Assessment: curl protected endpoint without token → 401; with token → 200
