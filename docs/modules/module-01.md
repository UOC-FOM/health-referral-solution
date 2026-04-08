# Module 01 — Database Normalisation
Weeks: 1–2 | Hours: 12 | Concept: 1NF, 2NF, 3NF, PK/FK, Indexing

## Learning Objective
Students fix a deliberately broken denormalized table and arrive at a
normalized PostgreSQL schema that will power the entire 16-week application.

## Solution Files to Build (in this order)
1. `database/seeds/broken_table.sql` — the broken starting artifact (never scaffold this)
2. `database/migrations/001_initial_schema.sql` — the normalized solution
3. `database/migrations/002_indexes.sql` — performance indexes

## The Broken Table (for students to fix)
`database/seeds/broken_table.sql` must contain ONE table with all three violations:
```sql
CREATE TABLE broken_patient_referral (
  patient_id     INT,
  patient_name   VARCHAR(100),
  postal_code    VARCHAR(10),
  district       VARCHAR(50),        -- 3NF violation: depends on postal_code not patient_id
  doctor_id      INT,
  doctor_name    VARCHAR(100),       -- 2NF violation: depends only on doctor_id
  doctor_phones  TEXT,               -- 1NF violation: "0771234567,0779876543" (multi-value)
  referral_date  DATE,
  referral_reason TEXT
);
```

## Solution Schema (what 001_initial_schema.sql should produce)
```
patients        (id SERIAL PK, name TEXT NOT NULL, postal_code TEXT REFERENCES locations, created_at)
locations       (postal_code TEXT PK, district TEXT NOT NULL)
doctors         (id SERIAL PK, name TEXT NOT NULL, specialization TEXT, created_at)
doctor_phones   (id SERIAL PK, doctor_id INT REFERENCES doctors ON DELETE CASCADE, phone_number TEXT NOT NULL)
referrals       (id SERIAL PK, patient_id INT REFERENCES patients, doctor_id INT REFERENCES doctors, referral_date DATE, reason TEXT, status TEXT DEFAULT 'pending', created_at)
users           (id SERIAL PK, email TEXT UNIQUE NOT NULL, password_hash TEXT NOT NULL, role TEXT CHECK (role IN ('admin','doctor','receptionist')), created_at)
```

## Scaffold Files for Students
Scaffold these from solution (strip solution tables, keep broken table + hints):
- `database/seeds/broken_table.sql` → NEVER scaffold — copy verbatim (it's the challenge)
- `database/migrations/001_initial_schema.sql` → scaffold (strip CREATE TABLE solutions, add step hints)
- `database/migrations/002_indexes.sql` → scaffold (strip index commands, add conceptual hints)

## Teaching Notes
- Show 1NF violation first: draw the multi-value column problem on whiteboard
- Walk through normalization in live session using Supabase Table Editor
- Students verify their schema visually in Supabase dashboard
- Assessment: check that FK constraints are present (cascade behavior)
- Common mistake: students forget `ON DELETE CASCADE`
