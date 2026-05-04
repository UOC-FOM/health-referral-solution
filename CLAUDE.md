# Health Referral System — Solution Repo

> **TEACHER ONLY. This is the complete working solution.**
> Student scaffold lives at: `../health-referral-starter/` (public template)
> GitHub Classroom: https://classroom.github.com/classrooms/274576359-uoc-fom-hict-1

---

## Stack
| Layer | Technology |
|---|---|
| Database | Supabase (PostgreSQL 15) — direct PDO connection |
| Backend | PHP 8.2, no framework, custom router |
| Frontend | React 18 + Vite, Axios for HTTP |
| Auth | JWT (firebase/php-jwt) |
| Hosting | PHP on shared hosting / VPS + Vercel for React |

## Quick Start Commands
```bash
# PHP dev server
php -S localhost:8000 -t backend/

# React dev server
cd frontend && npm install && npm run dev

# Run a migration
psql $SUPABASE_DB_URL -f database/migrations/001_initial_schema.sql

# Generate student scaffold for a file
/scaffold <filepath> <module-number>

# Generate scaffold for entire module
/scaffold-module <module-number>
```

## Project Rules (always read before writing code)
- API design & response format → `.claude/rules/api-design.md`
- Database conventions → `.claude/rules/database.md`
- Security requirements → `.claude/rules/security.md`
- React patterns → `.claude/rules/react.md`
- PHP style guide → `.claude/rules/php-style.md`
- Scaffold generation → `.claude/rules/scaffold-rules.md`

## Project Memory (always read before starting a task)
- Key credentials & URLs → `docs/project_notes/key_facts.md`
- Architecture decisions → `docs/project_notes/decisions.md`
- Known bugs & fixes → `docs/project_notes/bugs.md`
- Module progress log → `docs/project_notes/issues.md`

## Module Briefs (read before working on a module)
- Module 01 → `docs/modules/module-01.md` (DB Normalisation)
- Module 02 → `docs/modules/module-02.md` (PHP + PDO CRUD)
- Module 03 → `docs/modules/module-03.md` (REST API Design)
- Module 04 → `docs/modules/module-04.md` (Auth + JWT)
- Module 05 → `docs/modules/module-05.md` (React Fundamentals)
- Module 06 → `docs/modules/module-06.md` (API Integration)
- Module 07 → `docs/modules/module-07.md` (System Integration)
- Module 08 → `docs/modules/module-08.md` (Deployment + Polish)

## Active Module
<!-- UPDATE THIS EVERY 2 WEEKS -->
Current: Module 03 — REST API Design (Week 5–6)
Status: COMPLETE (v0.3-rest-api)
Next action: Start Module 04 — Auth + JWT (AuthController, AuthMiddleware, users migration)

## Git Tags (solution milestones)
- v0.1-schema → Module 01 complete
- v0.2-php-crud → Module 02 complete
- v0.3-rest-api → Module 03 complete
- v0.4-auth → Module 04 complete
- v0.5-react-base → Module 05 complete
- v0.6-react-crud → Module 06 complete
- v0.7-integration → Module 07 complete
- v1.0-deployed → Module 08 complete

## Scaffold Workflow (run after completing each module)
1. Complete and test the solution code for the module
2. Commit with: `git commit -m "feat(module-XX): complete solution"`
3. Tag with: `git tag vX.X-description`
4. Run `/scaffold-module XX` to generate student scaffold
5. Scaffold is auto-committed to `../health-referral-starter/`
6. Tag starter repo: `git -C ../health-referral-starter/ tag module-XX-start`
