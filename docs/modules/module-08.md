# Module 08 — Deployment + Polish
Weeks: 15–16 | Hours: 12 | Concept: CORS hardening, sanitization, build, hosting

## Learning Objective
Students deploy the completed system to a live URL. PHP goes on shared
hosting or VPS, React is built and deployed to Vercel/Netlify.

## Solution Files to Build / Update
1. `backend/index.php` — production CORS origin
2. `backend/config/db.php` — production .env values
3. `frontend/.env.production` — production API URL
4. `frontend/vite.config.js` — build output config
5. `README.md` — full deployment guide
6. `.htaccess` — PHP URL rewriting for shared hosting

## Deployment Checklist
```
Backend (PHP shared hosting / VPS):
[ ] .env file uploaded (not in git)
[ ] CORS origin set to production React domain
[ ] composer install --no-dev
[ ] .htaccess configured for clean URLs
[ ] Test all endpoints with production URL

Frontend (Vercel):
[ ] VITE_API_BASE_URL set in Vercel environment variables
[ ] npm run build passes with no errors
[ ] vercel --prod deployed
[ ] Test login → dashboard flow on live URL
```

## Security Audit Before Deployment
- [ ] No debug output or var_dump() left in code
- [ ] JWT_SECRET changed from teaching value
- [ ] All SQL uses prepared statements (search for string concat)
- [ ] CORS not set to *
- [ ] Supabase DB password rotated

## Scaffold Files for Students
- `README.md` → scaffold (student fills in their own deployment URLs)
- `.htaccess` → NEVER scaffold (give it complete)
- Deployment checklist → give as `docs/DEPLOYMENT.md` (never scaffold)

## Teaching Notes
- Final session: every student demos their live URL
- Peer review: swap logins and try to break each other's system
- Assessment: working live URL, all CRUD operations functional, auth working
