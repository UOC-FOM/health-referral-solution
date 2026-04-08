# Module 06 — API Integration
Weeks: 11–12 | Hours: 12 | Concept: fetch/axios, state handling, table rendering, CRUD UI

## Learning Objective
Students wire the React frontend to the PHP API. Every resource (patients,
doctors, referrals) gets a full CRUD UI with proper loading and error states.

## Solution Files to Build
1. `frontend/src/pages/PatientList.jsx` (list + delete)
2. `frontend/src/pages/PatientForm.jsx` (create + edit)
3. `frontend/src/pages/DoctorList.jsx`
4. `frontend/src/pages/ReferralList.jsx`
5. `frontend/src/components/Table.jsx` (reusable)
6. `frontend/src/components/Modal.jsx` (reusable confirmation)

## Three-State Pattern (mandatory in every data component)
```jsx
const [patients, setPatients] = useState([]);
const [loading, setLoading] = useState(true);
const [error, setError] = useState(null);

useEffect(() => {
  api.get('/patients')
    .then(res => setPatients(res.data.data))
    .catch(err => setError(err.response?.data?.message || 'Failed to load'))
    .finally(() => setLoading(false));
}, []);

if (loading) return <Spinner />;
if (error) return <p className="error">{error}</p>;
```

## Scaffold Files for Students
- `frontend/src/pages/PatientList.jsx` → scaffold (strip useEffect + handlers)
- `frontend/src/pages/PatientForm.jsx` → scaffold (strip state + submit)
- `frontend/src/pages/DoctorList.jsx` → scaffold (less hints — they should apply pattern now)
- `frontend/src/pages/ReferralList.jsx` → scaffold
- `frontend/src/components/Table.jsx` → NEVER scaffold (give it complete)
- `frontend/src/components/Modal.jsx` → NEVER scaffold (give it complete)

## Teaching Notes
- Students have seen PHP responses — now they consume them
- Live demo: open Network tab in DevTools while a component loads
- Assessment: PatientList must show spinner, then table, then handle delete with confirmation modal
