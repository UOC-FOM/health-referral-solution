-- =============================================================================
-- 002_indexes.sql
-- Performance indexes for the Health Referral System schema.
-- Run after 001_initial_schema.sql.
-- =============================================================================
-- Run: psql $SUPABASE_DB_URL -f database/migrations/002_indexes.sql
-- =============================================================================

-- -----------------------------------------------------------------------------
-- patients
-- Most queries filter or join on postal_code to look up the district.
-- -----------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_patients_postal_code
    ON patients(postal_code);

-- -----------------------------------------------------------------------------
-- doctor_phones
-- Always queried by doctor_id — "give me all phones for this doctor".
-- -----------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_doctor_phones_doctor_id
    ON doctor_phones(doctor_id);

-- -----------------------------------------------------------------------------
-- referrals
-- The two most common access patterns:
--   1. "Show all referrals for a patient" → patient_id
--   2. "Show all referrals assigned to a doctor" → doctor_id
-- -----------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_referrals_patient_id
    ON referrals(patient_id);

CREATE INDEX IF NOT EXISTS idx_referrals_doctor_id
    ON referrals(doctor_id);

-- -----------------------------------------------------------------------------
-- referrals — status filter
-- Future dashboard queries will filter by status ('pending', 'approved', etc.)
-- A partial index on 'pending' would be more efficient but this keeps it simple
-- for a teaching context.
-- -----------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_referrals_status
    ON referrals(status);
