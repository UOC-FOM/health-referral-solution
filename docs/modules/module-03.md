# Module 03 — REST API Design
Weeks: 5–6 | Hours: 12 | Concept: REST principles, routing, JSON responses, error handling

## Learning Objective
Students expand the single-resource API to a multi-resource system with
proper routing, HTTP semantics, and consistent error handling throughout.

## Solution Files to Build
1. `backend/routes/api.php` — full route table (patients, doctors, referrals)
2. `backend/controllers/DoctorController.php`
3. `backend/controllers/ReferralController.php`
4. Update PatientController to add `/patients/{id}/referrals` nested route

## New Endpoints This Module
```
GET    /api/doctors
POST   /api/doctors
GET    /api/doctors/{id}
PUT    /api/doctors/{id}
DELETE /api/doctors/{id}

GET    /api/referrals
POST   /api/referrals
GET    /api/referrals/{id}
PUT    /api/referrals/{id}
GET    /api/patients/{id}/referrals    ← nested route
```

## Error Handling Standard
Every endpoint must handle:
- 400: missing required fields
- 404: resource not found  
- 500: database errors (log, don't expose)

## Scaffold Files for Students
- `backend/controllers/DoctorController.php` → scaffold (same pattern as Patient, they apply it)
- `backend/controllers/ReferralController.php` → scaffold
- `backend/routes/api.php` → scaffold (show route array structure, strip assignments)

## Teaching Notes
- REST is not just about URL structure — it's about using HTTP correctly
- Walk through: what does 422 vs 400 mean in practice?
- Have students draw the API map before coding
- Assessment: Postman collection hitting all endpoints, checking status codes
