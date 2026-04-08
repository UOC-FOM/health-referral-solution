# API Design Rules
globs: backend/**/*.php

## Response Envelope (mandatory on every endpoint)
```json
{ "success": true, "data": {}, "message": "Operation successful" }
{ "success": false, "data": null, "message": "Descriptive error reason" }
```
- ALWAYS use jsonResponse() helper — never echo raw JSON anywhere else
- Never expose PHP error messages or stack traces to the client

## HTTP Methods & Status Codes
| Action | Method | Success Code | Error Codes |
|---|---|---|---|
| List all | GET | 200 | 500 |
| Get one | GET | 200 | 404, 500 |
| Create | POST | 201 | 400, 422, 500 |
| Update | PUT | 200 | 400, 404, 422, 500 |
| Delete | DELETE | 200 | 404, 500 |
| Login | POST | 200 | 400, 401 |

## URL Structure
```
GET    /api/patients
GET    /api/patients/{id}
POST   /api/patients
PUT    /api/patients/{id}
DELETE /api/patients/{id}
GET    /api/patients/{id}/referrals
POST   /api/auth/login
POST   /api/auth/register
```
- All routes prefixed with `/api/`
- Use plural nouns for resources
- No versioning (v1/) for this teaching project
- Nested routes for relationships (patient → referrals)

## Input Validation
- Always validate before touching the database
- Required fields → 400 if missing
- Type mismatch → 422 Unprocessable
- Read body: `json_decode(file_get_contents('php://input'), true)`
- Validate phone: regex, not strlen
