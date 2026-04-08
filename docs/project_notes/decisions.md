# Architecture Decisions Log
# Record important decisions here so future sessions have context.
# Format: ## [DATE] Decision Title

## [2026-04-09] Stack Selection
- PHP chosen over Node.js: degree curriculum requires PHP
- Supabase chosen: free tier, visual dashboard helps students verify their schema
- PostgreSQL over MySQL: Supabase default, better standards compliance
- No PHP framework: students learn raw PDO and routing first
- React 18 + Vite: fastest dev setup, no CRA overhead
- JWT over sessions: more relevant for modern SPA auth

## [2026-04-09] Project Domain
- Patient Information & Referral System (Dept of Psychiatry)
- Chosen because: rich relational data (patients, doctors, referrals, departments)
- Normalization exercise: broken_patient_referral table has 1NF, 2NF, 3NF violations
- Auth roles: admin (full access), doctor (own patients), receptionist (registration only)

## [2026-04-09] Scaffold Strategy
- Two repos: solution (private) and starter (public template)
- Starter repo connected to GitHub Classroom as template
- Supabase: shared project, per-student PostgreSQL schemas
- Never-strip files: db.php, api/client.js — students skip config, focus on logic
