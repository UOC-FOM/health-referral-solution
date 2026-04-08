# Module 05 — React Fundamentals
Weeks: 9–10 | Hours: 12 | Concept: Components, useState, useEffect, Forms

## Learning Objective
Students build the first React screens: a login form and a patient
registration form, learning controlled components and state management.

## Solution Files to Build
1. `frontend/` — Vite project (create with: npm create vite@latest frontend -- --template react)
2. `frontend/src/api/client.js` — Axios instance (NEVER scaffold)
3. `frontend/src/App.jsx` — Router (NEVER scaffold)
4. `frontend/src/pages/Login.jsx`
5. `frontend/src/pages/PatientRegister.jsx`
6. `frontend/src/components/Spinner.jsx`
7. `frontend/.env.example`

## Key React Patterns This Module
```jsx
// Controlled form pattern
const [form, setForm] = useState({ name: '', postalCode: '' });
const handleChange = e => setForm(prev => ({...prev, [e.target.name]: e.target.value}));

// Async submit pattern
const handleSubmit = async (e) => {
  e.preventDefault();
  setLoading(true);
  try {
    await api.post('/patients', form);
    // success
  } catch (err) {
    setError(err.response?.data?.message || 'Something went wrong');
  } finally {
    setLoading(false);
  }
};
```

## Scaffold Files for Students
- `frontend/src/api/client.js` → NEVER scaffold
- `frontend/src/App.jsx` → NEVER scaffold
- `frontend/src/pages/Login.jsx` → scaffold (strip state + submit handler)
- `frontend/src/pages/PatientRegister.jsx` → scaffold (strip form state + submit)
- `frontend/src/components/Spinner.jsx` → NEVER scaffold (too minor, give it complete)
- `frontend/.env.example` → NEVER scaffold (pre-filled with Supabase values from key_facts.md)

## Teaching Notes
- Start: draw component tree on whiteboard before touching code
- Explain controlled vs uncontrolled components with live demo
- Show React DevTools in browser — let students inspect state live
- Assessment: login form must store JWT in sessionStorage after success
