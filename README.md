# Health Referral System - Solution Repository

PRIVATE - Teacher access only.
Student scaffold: https://github.com/UOC-FOM/health-referral-starter
GitHub Classroom: https://classroom.github.com/classrooms/274576359-uoc-fom-hict-1

## Quick Setup
1. Clone both repos in same parent folder
2. Copy docs/templates/env.example to .env and fill credentials
3. cd backend && composer install
4. cd frontend && npm install
5. export GITHUB_TOKEN=your_token
6. claude --add-dir ../health-referral-starter

## Dev Commands
php -S localhost:8000 -t backend/
cd frontend && npm run dev

## Module Workflow
1. Read docs/modules/module-XX.md
2. Build and test solution
3. git commit -m "feat(module-XX): complete"
4. git tag vX.X-name
5. /scaffold-module XX in Claude Code
