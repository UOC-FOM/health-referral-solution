# Health Referral System — Solution Repository

Complete reference implementation of the **Patient Health Referral System**: a full-stack web
application built with **PHP 8.2 + PDO**, **PostgreSQL**, and **React 18**. It manages patients,
doctors, and the referrals between them for a hospital Department of Psychiatry.

📐 **Full technical walkthrough → [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md)**

---

## About the project

The system models a real clinical workflow:

- **Receptionists** register patients and raise referrals to doctors.
- **Doctors** view and update the status of referrals assigned to them.
- **Administrators** manage doctors, locations, and user accounts.

The backend is a hand-built REST API — a front controller, a router, resource controllers, and a
PDO data-access layer — deliberately written without a framework so the fundamentals are visible.
The frontend is a React single-page app that consumes the JSON API. See
[docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) for the request lifecycle, the normalized database
design, the API contract, and the security model.

## Tech stack

| Layer | Technology |
|---|---|
| Database | PostgreSQL 15 (Supabase) |
| Backend | PHP 8.2 + PDO (no framework) |
| Frontend | React 18 + Vite, Axios |
| Auth | JWT (Bearer tokens) |
| Architecture | REST API + SPA |

## Architecture at a glance

```
React SPA  ──HTTP/JSON──▶  PHP API (front controller → router → controller → PDO)  ──▶  PostgreSQL
```

- **Single response envelope** — every endpoint returns `{ success, data, message }`.
- **Normalized to 3NF** — six tables with foreign keys, CHECK constraints, and targeted indexes.
- **Secure by default** — prepared statements, bcrypt-hashed passwords, JWT auth, locked-down CORS.

Full detail: **[docs/ARCHITECTURE.md](docs/ARCHITECTURE.md)**.

---

## Repository status

This is the **complete reference solution**. It is the answer key for an active full-stack course at
the University of Colombo, Faculty of Medicine, so it is kept private from enrolled students. The
public student scaffold lives at
**[health-referral-starter](https://github.com/UOC-FOM/health-referral-starter)**.

- Student scaffold: https://github.com/UOC-FOM/health-referral-starter
- GitHub Classroom: https://classroom.github.com/classrooms/274576359-uoc-fom-hict-1

## Quick setup (maintainers)

1. Clone both repos in the same parent folder
2. Copy `docs/templates/env.example` to `.env` and fill credentials
3. `cd backend && composer install`
4. `cd frontend && npm install`
5. `export GITHUB_TOKEN=your_token`
6. `claude --add-dir ../health-referral-starter`

## Dev commands

```bash
php -S localhost:8000 -t backend/     # PHP API
cd frontend && npm run dev            # React dev server
```

## Module workflow

1. Read `docs/modules/module-XX.md`
2. Build and test the solution
3. `git commit -m "feat(module-XX): complete"`
4. `git tag vX.X-name`
5. `/scaffold-module XX` in Claude Code
