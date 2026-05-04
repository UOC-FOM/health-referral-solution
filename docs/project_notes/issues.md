# Module Progress Log
# Track what's done, what's in progress, what's blocked.

## Module 01 — DB Normalisation (Week 1-2)
Status: COMPLETE (v0.1-schema)
- [x] Create broken_table.sql seed file
- [x] Create 001_initial_schema.sql (solution)
- [x] Create 002_indexes.sql
- [x] Verify schema in Supabase dashboard
- [x] Run /scaffold-module 01

## Module 02 — PHP + PDO (Week 3-4)
Status: COMPLETE (v0.2-php-crud)
- [x] backend/config/db.php
- [x] backend/index.php (entry + CORS)
- [x] backend/routes/api.php
- [x] backend/controllers/PatientController.php (CRUD)
- [x] Test all endpoints with curl
- [x] Run /scaffold-module 02

## Module 03 — REST API Design (Week 5-6)
Status: COMPLETE (v0.3-rest-api)
- [x] Add routing (simple regex router — nested route before generic patients/{id})
- [x] DoctorController.php (index, show, store, update, destroy — phones via ARRAY_AGG + transaction)
- [x] ReferralController.php (index, show, store, update, byPatient — JOIN patients + doctors)
- [x] Proper HTTP status codes throughout (201 on create, 422 on invalid enum, 404 on missing)
- [x] JSON error envelope on all paths
- [x] Run /scaffold-module 03

## Module 04 — Auth + JWT (Week 7-8)
Status: NOT STARTED
- [ ] users table migration
- [ ] AuthController.php (register, login)
- [ ] middleware/AuthMiddleware.php
- [ ] Role-based route protection
- [ ] Run /scaffold-module 04

## Module 05 — React Fundamentals (Week 9-10)
Status: NOT STARTED
- [ ] Vite project setup
- [ ] frontend/src/api/client.js
- [ ] Login page component
- [ ] PatientRegister form
- [ ] Basic CSS styling
- [ ] Run /scaffold-module 05

## Module 06 — API Integration (Week 11-12)
Status: NOT STARTED
- [ ] PatientList with fetch + loading/error states
- [ ] PatientForm (create + update)
- [ ] Delete confirmation
- [ ] DoctorList
- [ ] ReferralList per patient
- [ ] Run /scaffold-module 06

## Module 07 — System Integration (Week 13-14)
Status: NOT STARTED
- [ ] PrivateRoute component
- [ ] Role-based UI rendering (admin vs doctor vs receptionist)
- [ ] Full flow: login → dashboard → CRUD
- [ ] Frontend + backend validation in sync
- [ ] Run /scaffold-module 07

## Module 08 — Deployment + Polish (Week 15-16)
Status: NOT STARTED
- [ ] CORS hardened for production domain
- [ ] Input sanitization audit
- [ ] React production build config
- [ ] PHP deployment docs
- [ ] README with full setup instructions
- [ ] Run /scaffold-module 08
