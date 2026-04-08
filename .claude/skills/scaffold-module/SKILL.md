---
name: scaffold-module
description: >
  Generate complete student scaffold for an entire module.
  Scaffolds all files touched in that module, commits, and tags.
  Triggers on: /scaffold-module, "scaffold module X", "generate module X scaffold"
---

# /scaffold-module <module-number>
# Example: /scaffold-module 02

## Step 1 — Read Module Brief
Read `docs/modules/module-<XX>.md`
Extract: list of files to scaffold for this module.

## Step 2 — Scaffold Each File
For each file listed in the module brief:
- Apply scaffold-rules.md rules
- Write to ../health-referral-starter/<same-path>

## Step 3 — Update Starter README
Update `../health-referral-starter/README.md` with the module challenge description.

## Step 4 — Commit and Tag Starter Repo
```bash
cd ../health-referral-starter
git add -A
git commit -m "scaffold(module-XX): <module-name> challenge ready"
git tag module-XX-start
git push origin main --tags
```

## Step 5 — Report
List all files scaffolded. Confirm git tag pushed.
Reminder: also tag solution repo manually after this.
