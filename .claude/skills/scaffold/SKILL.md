---
name: scaffold
description: >
  Generate student scaffold from solution files.
  Strips implementations, inserts instructional TODO comments.
  Writes output to ../health-referral-starter/ preserving structure.
  Triggers on: /scaffold, "generate scaffold", "create student version"
---

# /scaffold <filepath> <module-number>
# Example: /scaffold backend/controllers/PatientController.php 02

## Pre-flight (do before writing anything)
1. Read the target file at <filepath>
2. Read `.claude/rules/scaffold-rules.md` — follow it exactly
3. Read `docs/project_notes/key_facts.md` — check for module-specific notes
4. Confirm ../health-referral-starter/ directory exists

## Execution Steps
1. Apply scaffold-rules.md to the solution file
2. Write result to `../health-referral-starter/<filepath>`
   - `mkdir -p` the target directory if it doesn't exist
3. If module 01: also copy `.env.example` from `docs/templates/env.example`
4. Run: `cd ../health-referral-starter && git add <filepath>`

## Completion
- Report: filename written, number of TODOs inserted
- DO NOT commit yet — wait for /scaffold-module to commit all at once
