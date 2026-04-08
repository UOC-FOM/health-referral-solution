-- =============================================================================
-- 001_initial_schema.sql
-- Normalized schema for the Patient Health Referral System.
-- Produced by fixing all 1NF, 2NF, and 3NF violations in broken_table.sql.
-- =============================================================================
-- Run: psql $SUPABASE_DB_URL -f database/migrations/001_initial_schema.sql
-- =============================================================================

-- -----------------------------------------------------------------------------
-- Drop tables in reverse dependency order (safe dev reset)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS referrals;
DROP TABLE IF EXISTS doctor_phones;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS patients;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS locations;

-- -----------------------------------------------------------------------------
-- locations
-- Extracted from broken_patient_referral to fix the 3NF violation:
-- district was transitively dependent on postal_code, not on patient_id.
-- postal_code is the natural primary key — no surrogate id needed.
-- -----------------------------------------------------------------------------
CREATE TABLE locations (
    postal_code TEXT        PRIMARY KEY,
    district    TEXT        NOT NULL
);

-- -----------------------------------------------------------------------------
-- patients
-- Each patient has a name and belongs to one location (postal_code FK).
-- created_at is auto-filled — never set manually.
-- -----------------------------------------------------------------------------
CREATE TABLE patients (
    id          SERIAL      PRIMARY KEY,
    name        TEXT        NOT NULL,
    postal_code TEXT        REFERENCES locations(postal_code) ON DELETE SET NULL,
    created_at  TIMESTAMPTZ DEFAULT NOW()
);

-- -----------------------------------------------------------------------------
-- doctors
-- Extracted to fix the 2NF violation: doctor_name depended only on doctor_id,
-- not on the full composite key (patient_id, doctor_id) of the broken table.
-- specialization is nullable — some doctors may not have one on record yet.
-- -----------------------------------------------------------------------------
CREATE TABLE doctors (
    id              SERIAL  PRIMARY KEY,
    name            TEXT    NOT NULL,
    specialization  TEXT,
    created_at      TIMESTAMPTZ DEFAULT NOW()
);

-- -----------------------------------------------------------------------------
-- doctor_phones
-- Extracted to fix the 1NF violation: doctor_phones was a comma-separated list.
-- Each phone number is now its own row, linked to the doctor by FK.
-- ON DELETE CASCADE: removing a doctor removes all their phone records.
-- -----------------------------------------------------------------------------
CREATE TABLE doctor_phones (
    id           SERIAL  PRIMARY KEY,
    doctor_id    INT     NOT NULL REFERENCES doctors(id) ON DELETE CASCADE,
    phone_number TEXT    NOT NULL
);

-- -----------------------------------------------------------------------------
-- referrals
-- The core join between patients and doctors, with clinical metadata.
-- status is constrained to three known values — no free-text allowed.
-- ON DELETE CASCADE: removing a patient or doctor removes their referrals.
-- -----------------------------------------------------------------------------
CREATE TABLE referrals (
    id            SERIAL  PRIMARY KEY,
    patient_id    INT     NOT NULL REFERENCES patients(id) ON DELETE CASCADE,
    doctor_id     INT     NOT NULL REFERENCES doctors(id) ON DELETE CASCADE,
    referral_date DATE,
    reason        TEXT,
    status        TEXT    NOT NULL DEFAULT 'pending'
                          CHECK (status IN ('pending', 'approved', 'completed')),
    created_at    TIMESTAMPTZ DEFAULT NOW()
);

-- -----------------------------------------------------------------------------
-- users
-- Authentication table added in Module 04 but created here so the schema
-- is complete from the start. Password is always stored as a bcrypt hash.
-- role is constrained — no arbitrary strings allowed.
-- -----------------------------------------------------------------------------
CREATE TABLE users (
    id            SERIAL  PRIMARY KEY,
    email         TEXT    UNIQUE NOT NULL,
    password_hash TEXT    NOT NULL,
    role          TEXT    NOT NULL CHECK (role IN ('admin', 'doctor', 'receptionist')),
    created_at    TIMESTAMPTZ DEFAULT NOW()
);
