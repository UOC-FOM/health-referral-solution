# React Rules
globs: frontend/src/**/*.jsx, frontend/src/**/*.tsx, frontend/src/**/*.js

## Component Rules
- Functional components ONLY — no class components
- One component per file
- File name = component name (PascalCase): PatientList.jsx
- Props: destructure in function signature
- Default exports for pages, named exports for shared components

## State Management
- useState for local component state
- No Redux/Zustand for this project — keep it simple
- Lift state up when two siblings need the same data
- Three states for every data-fetching component:
  ```jsx
  const [data, setData] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  ```

## API Calls
- ALWAYS use `api/client.js` (Axios instance) — never raw fetch()
- Always call inside useEffect with empty [] dependency for mount
- Always use .finally(() => setLoading(false))
- Always handle errors with try/catch or .catch()
- Token is auto-attached by the Axios interceptor in client.js

## Folder Structure
```
src/
├── api/
│   └── client.js          ← Axios instance (never edit)
├── components/            ← Reusable UI (Button, Table, Modal, Spinner)
├── pages/                 ← Route-level components (PatientList, Login, Dashboard)
├── styles/
│   └── global.css         ← Global styles only
└── App.jsx                ← Router config
```

## Forms
- Controlled components: value={state} onChange={handler}
- Validate client-side before submitting (don't rely on backend alone)
- Disable submit button while loading (prevent double-submit)
- Clear form after successful submit

## Routing
- react-router-dom v6
- Protected routes: wrap with PrivateRoute component that checks token in sessionStorage
- Redirects: useNavigate() not window.location

## Styling
- CSS modules OR plain CSS in styles/ folder
- No inline styles except for dynamic values
- No Tailwind (keeps focus on React logic, not CSS framework)
