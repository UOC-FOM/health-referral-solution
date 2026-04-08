# Scaffold Generation Rules
# Applied when: /scaffold or /scaffold-module is called

## Core Principle
The scaffold should teach through the code itself.
A student reading the file should understand:
1. WHAT they need to build
2. WHY it's done this way (concept)
3. HOW to approach it (step-by-step hints)
4. WHAT the expected output looks like

## PHP File Stripping
KEEP:
- Class declaration with full PHPDoc
- Method signatures (public function index(): void)
- Complete PHPDoc block on each method (explains purpose, params, return)
- The jsonResponse() helper — ALWAYS copy it complete (student never writes this)
- The constructor with PDO injection
- `require`/`use` statements

STRIP (replace with instructional comments):
- All logic inside student-targeted methods
- Any SQL queries
- Input validation logic
- Error handling blocks

REPLACEMENT FORMAT (inside each method body):
```php
/*
 * CONCEPT: [2-3 sentence explanation of what this does and why]
 *
 * STEPS:
 * 1. [Concrete action]
 * 2. [Concrete action]
 * 3. [Concrete action]
 *
 * EXPECTED INPUT:  [what data comes in]
 * EXPECTED OUTPUT: [what jsonResponse should send back]
 *
 * HINT: [one helpful nudge — a method name, a PDO constant, etc.]
 */
// TODO: implement this method
```

## SQL File Stripping
KEEP:
- All comments explaining violations (for broken table exercises)
- The broken/denormalized table exactly as-is
- Section headers
- Any CREATE INDEX on already-complete tables

STRIP:
- Solution CREATE TABLE statements

REPLACEMENT FORMAT:
```sql
-- TODO: CREATE TABLE patients
-- Columns needed:
--   id         → auto-incrementing primary key (hint: SERIAL)
--   name       → patient full name, cannot be empty
--   postal_code → links to the locations table (hint: REFERENCES)
--   created_at → auto-filled timestamp (hint: DEFAULT NOW())
```

## React (.jsx) File Stripping
KEEP:
- import statements
- Component function signature: `export default function PatientList() {`
- Return statement with JSX structure (table shell, form shell)
- Any JSX that is purely presentational (no logic)

STRIP:
- useState/useEffect declarations
- API call logic
- Conditional renders (loading/error/data checks)
- Event handler implementations

REPLACEMENT FORMAT:
```jsx
// CONCEPT: [explain the hook or pattern being implemented]
//
// STEPS:
// 1. Declare state: [name what variables are needed]
// 2. useEffect: [explain when and what to fetch]
// 3. Handle loading: [what to show while waiting]
// 4. Handle error: [what to show if API fails]
// 5. Render data: [what the happy-path looks like]
//
// API: GET /api/patients → { success: true, data: [{id, name, postalCode}] }
// TODO: implement
```

## Never-Strip Files (copy verbatim, no changes)
- backend/config/db.php
- backend/index.php (router entry point)
- frontend/src/api/client.js
- frontend/vite.config.js
- frontend/package.json
- frontend/src/App.jsx (routing config)
- Any file ending in .env.example
- Any file ending in .gitignore

## Comment Tone Rules
- Write as a senior developer leaving notes for a capable junior
- Be specific: "use fetchAll(PDO::FETCH_ASSOC)" not "fetch the data"
- Never say "easy", "simple", "just", "obviously"
- Include the exact API endpoint shape (JSON structure) as a comment
- Include BOTH what to do AND why (concept reasoning)

## Post-Scaffold Checklist
After generating scaffold for a module, verify:
- [ ] No working implementation logic remains in student files
- [ ] Never-strip files are copied verbatim and untouched
- [ ] Every stripped method has: CONCEPT + STEPS + EXPECTED + TODO
- [ ] SQL broken table is intact
- [ ] .env.example has real Supabase values (from key_facts.md)
- [ ] README.md in starter repo updated with module challenge description
