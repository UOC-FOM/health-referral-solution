# Module 07 — System Integration
Weeks: 13–14 | Hours: 12 | Concept: Full flow, validation, role-based UI, error sync

## Learning Objective
Students connect every piece: login → JWT stored → protected routes → role-based
views → full CRUD with both frontend and backend validation in sync.

## Solution Files to Build
1. `frontend/src/components/PrivateRoute.jsx`
2. `frontend/src/components/RoleGate.jsx`
3. `frontend/src/pages/Dashboard.jsx`
4. `frontend/src/hooks/useAuth.js`
5. Update App.jsx with protected routes
6. Update all controllers: validate input matches frontend rules

## Role-Based UI Logic
```jsx
// RoleGate: show content only to specific roles
const { user } = useAuth(); // { id, email, role }
if (user.role !== 'admin') return null;
```

## Validation Sync Rule
Every field validated client-side MUST also be validated server-side.
They do not need to match exactly but must both reject invalid data.

## Scaffold Files for Students
- `frontend/src/components/PrivateRoute.jsx` → scaffold
- `frontend/src/components/RoleGate.jsx` → scaffold
- `frontend/src/hooks/useAuth.js` → scaffold
- `frontend/src/pages/Dashboard.jsx` → scaffold (less hints — integration exercise)

## Teaching Notes
- Draw the full auth flow on the board: client → JWT → API → role check → response
- Assessment: login as doctor → cannot see admin panel. Login as admin → full access.
- Common mistake: students protect the UI but forget to protect the API endpoint too
