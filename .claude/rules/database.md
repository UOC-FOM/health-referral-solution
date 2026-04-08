# Database Rules
globs: database/**/*.sql, backend/config/db.php, backend/controllers/*.php

## Engine
- Supabase PostgreSQL 15 (NOT MySQL — syntax differences apply)
- PHP connects via PDO with pgsql driver

## PostgreSQL vs MySQL — Key Differences to Remember
| MySQL | PostgreSQL (use this) |
|---|---|
| AUTO_INCREMENT | SERIAL or GENERATED ALWAYS AS IDENTITY |
| VARCHAR(255) | TEXT (preferred unless length enforced) |
| TINYINT(1) | BOOLEAN |
| NOW() | NOW() ✓ same |
| LIMIT x,y | LIMIT x OFFSET y |
| backtick `col` | double-quote "col" or no quotes |

## Schema Conventions
- Table names: lowercase plural snake_case (patients, doctor_phones)
- Column names: lowercase snake_case (created_at, postal_code)
- Primary keys: always named `id` of type SERIAL
- Timestamps: `created_at TIMESTAMPTZ DEFAULT NOW()`, `updated_at TIMESTAMPTZ DEFAULT NOW()`
- All foreign keys: include `ON DELETE CASCADE` unless stated otherwise
- Booleans: use BOOLEAN not INT

## Migrations
- Files: `database/migrations/NNN_description.sql` (001, 002, 003...)
- Never modify a committed migration — create a new one
- Each file: DROP TABLE IF EXISTS at top for dev resets, CREATE TABLE, then indexes
- Seeds: `database/seeds/` — separate from migrations

## PDO Rules (backend)
- Named placeholders ONLY: `:patient_id` not `?`
- Always check rowCount() after UPDATE/DELETE
- fetchAll(PDO::FETCH_ASSOC) for lists
- fetch(PDO::FETCH_ASSOC) for single row
- JSON keys returned to frontend: camelCase (transform in controller)

## Current Tables (add to this as schema grows)
- patients (id, name, postal_code, created_at)
- locations (postal_code PK, district)
- doctors (id, name, specialization, created_at)
- doctor_phones (id, doctor_id FK, phone_number)
- referrals (id, patient_id FK, doctor_id FK, referral_date, reason, status)
- users (id, email, password_hash, role, created_at)
