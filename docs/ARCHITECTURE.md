# Architecture & Technical Overview

The **Patient Health Referral System** is a full-stack web application for a hospital Department of
Psychiatry. Receptionists register patients and raise referrals to doctors; doctors track the status
of referrals assigned to them; administrators manage doctors, locations, and user accounts.

This document explains how the system is built and the engineering decisions behind it.

---

## 1. Stack

| Layer | Technology | Why |
|---|---|---|
| Database | PostgreSQL 15 (Supabase) | Strong relational integrity, constraints, hosted with a visual console |
| Backend | PHP 8.2 + PDO, no framework | Exposes the fundamentals a framework hides — routing, data access, the request lifecycle |
| Frontend | React 18 + Vite, Axios | Component-based SPA consuming the JSON API |
| Auth | JWT (Bearer tokens) | Stateless auth that suits a stateless PHP API |
| API style | REST + JSON | Predictable, uniform contract |

The backend deliberately uses no framework. Every request is handled by code you can read end to
end: a front controller, a router, a controller, and a PDO data-access layer. The same structure
maps directly onto Laravel/Symfony (routes → controllers → models/services → views), so the concepts
transfer.

---

## 2. High-level architecture

```
  Browser (React 18 SPA, :5173)
        |  HTTPS / JSON  (Authorization: Bearer <jwt>)
        v
  +-------------------------------------------------+
  |  PHP API  (:8000)                               |
  |                                                 |
  |  index.php ....... front controller: CORS,      |
  |                    OPTIONS preflight, wiring     |
  |     |                                           |
  |     v                                           |
  |  routes/api.php .. router: URL + method -> action|
  |     |                                           |
  |     v                                           |
  |  controllers/ .... one class per resource       |
  |     |             (PatientController, ...)      |
  |     v                                           |
  |  config/db.php ... PDO connection (prepared      |
  |                    statements only)             |
  +--------------------------|----------------------+
                             v
                    PostgreSQL 15 (Supabase)
```

Every request flows through a **single entry point** (front controller). Cross-cutting concerns
(CORS today, JWT auth next) live there once, instead of being duplicated across endpoints.

---

## 3. Request lifecycle

1. **`backend/index.php`** — the front controller. Sets CORS headers, answers `OPTIONS` preflight
   requests immediately, then wires up the app by requiring the DB connection, the controller, and
   the router.

   ```php
   header('Access-Control-Allow-Origin: http://localhost:5173');
   header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
   header('Access-Control-Allow-Headers: Content-Type, Authorization');
   header('Content-Type: application/json');

   if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

   require_once __DIR__ . '/config/db.php';
   require_once __DIR__ . '/controllers/PatientController.php';
   require_once __DIR__ . '/routes/api.php';
   ```

2. **`backend/config/db.php`** — opens one PDO connection, configured to throw on error and return
   associative arrays, and exposes `$pdo` to the router. Credentials come from an environment file,
   never from source.

   ```php
   $pdo = new PDO($dsn, $user, $password, [
       PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
       PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
   ]);
   ```

3. **`backend/routes/api.php`** — the router. Reads the path and HTTP method, matches the resource
   (literal path or a regex that captures `{id}`), and dispatches to a controller method via a
   `match` expression. Unknown routes → 404, wrong verb → 405.

   ```php
   $path = ltrim(strtok($_SERVER['REQUEST_URI'], '?'), '/');
   $patient = new PatientController($pdo);

   if ($path === 'api/patients') {
       match ($_SERVER['REQUEST_METHOD']) {
           'GET'  => $patient->index(),
           'POST' => $patient->store(),
           default => respond405(),
       };
   } elseif (preg_match('#^api/patients/(\d+)$#', $path, $m)) {
       $id = (int) $m[1];
       match ($_SERVER['REQUEST_METHOD']) {
           'GET'    => $patient->show($id),
           'PUT'    => $patient->update($id),
           'DELETE' => $patient->destroy($id),
           default  => respond405(),
       };
   }
   ```

4. **Controller** — runs the query through PDO and returns JSON. Then PHP tears down; nothing
   persists between requests, which is exactly why auth is designed to be stateless.

---

## 4. Backend design

### One controller per resource

Each resource (patients, and — following the same pattern — doctors and referrals) is a single class
with one method per action: `index`, `show`, `store`, `update`, `destroy`. The database connection is
**injected** through the constructor using PHP 8 constructor property promotion, which keeps the
class testable (a mock `PDO` can be passed in) and free of global state.

```php
class PatientController
{
    public function __construct(private PDO $db) {}

    public function index(): void
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT p.id, p.name, p.postal_code, l.district, p.created_at
                 FROM patients p
                 LEFT JOIN locations l ON p.postal_code = l.postal_code
                 ORDER BY p.id'
            );
            $stmt->execute();
            $this->jsonResponse(true, array_map([$this, 'formatPatient'], $stmt->fetchAll()));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to fetch patients', 500);
        }
    }
}
```

Notes on the choices above:

- **`LEFT JOIN` to locations** — a patient still appears even if their postal code has no matching
  location row; the district simply comes back `null`. An inner join would silently drop those
  patients — a correctness bug avoided by design.
- **`array_map` with a private formatter** — every row is transformed from the database's
  `snake_case` to the API's `camelCase` shape in one place.
- **`try/catch (PDOException)`** — the real error is logged server-side; the client gets a generic
  message and a 500. Internal details never leak.

### Consistent response envelope

Every endpoint responds through one private helper, so the frontend can treat every response the
same way — check `success`, then read `data` or show `message`.

```php
private function jsonResponse(bool $success, mixed $data, string $message = '', int $status = 200): void
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $message]);
    exit;
}
```

```json
{ "success": true,  "data": { "id": 1, "name": "Alice" }, "message": "" }
{ "success": false, "data": null, "message": "Patient not found" }
```

### HTTP status codes used

| Situation | Code |
|---|---|
| List / get / update / delete OK | 200 |
| Created | 201 |
| Missing required field | 400 |
| Semantically invalid value | 422 |
| Resource / route not found | 404 |
| Wrong HTTP method for a route | 405 |
| Caught server/database error | 500 |

---

## 5. Database design

The schema was produced by **normalising a deliberately broken table** to Third Normal Form. Each
normal form fixed a specific class of anomaly:

| Normal form | Problem in the broken table | Fix |
|---|---|---|
| **1NF** — atomic values | Doctor phone numbers stored as one comma-separated string | Split into a `doctor_phones` table, one number per row |
| **2NF** — no partial key dependency | `doctor_name` depended on only part of the composite key | Extract a `doctors` table |
| **3NF** — no transitive dependency | `district` depended on `postal_code`, not on the patient | Extract a `locations` table keyed by `postal_code` |

Resulting tables:

```
locations(postal_code PK, district)
patients(id PK, name, postal_code -> locations, created_at)
doctors(id PK, name, specialization, created_at)
doctor_phones(id PK, doctor_id -> doctors, phone_number)
referrals(id PK, patient_id -> patients, doctor_id -> doctors,
          referral_date, reason, status, created_at)
users(id PK, email UNIQUE, password_hash, role, created_at)
```

Integrity is enforced at the database, not just in application code:

- **Foreign keys** with deliberate delete behaviour — `ON DELETE CASCADE` for referrals and phones
  (removing a doctor removes their dependents), `ON DELETE SET NULL` for a patient's location
  (removing a location must not remove patients).
- **CHECK constraints** on enumerated columns — `referrals.status ∈ {pending, approved, completed}`
  and `users.role ∈ {admin, doctor, receptionist}` — so invalid values can't be stored even if
  application code has a bug.
- **Indexes** on every foreign key and on the `referrals.status` filter, matching the real access
  patterns ("referrals for a patient", "phones for a doctor", "pending referrals").

> Portability note: the project runs on PostgreSQL (`SERIAL`, `TIMESTAMPTZ`, `RETURNING`). The design
> maps directly to MySQL — `AUTO_INCREMENT`, `TIMESTAMP`, `LAST_INSERT_ID()` — with identical
> relational concepts.

---

## 6. API surface

```
GET    /api/patients                 list all (with district via JOIN)
GET    /api/patients/{id}            get one
POST   /api/patients                 create
PUT    /api/patients/{id}            update
DELETE /api/patients/{id}            delete

GET    /api/doctors ...              doctors resource (same pattern)
GET    /api/referrals ...            referrals resource (same pattern)
GET    /api/patients/{id}/referrals  nested: a patient's referrals

POST   /api/auth/login               issue JWT
POST   /api/auth/register            create user (bcrypt-hashed password)
```

Resource URLs are plural nouns; the HTTP method carries the verb; relationships are expressed as
nested routes. `PUT` and `DELETE` are idempotent, and both check the affected row count so a
non-existent id returns 404 rather than silently succeeding.

---

## 7. Security model

- **SQL injection** — PDO prepared statements with named placeholders everywhere; user input is
  always a bound value, never concatenated into SQL. Ids are additionally cast to `int` in the
  router.
- **Passwords** — hashed with bcrypt via `password_hash()` / verified with `password_verify()`;
  only the hash is stored, and it is never returned by the API or logged.
- **Authentication** — JWT bearer tokens carrying `{ userId, email, role, exp }`, verified on every
  protected route; everything except `/api/auth/*` requires a valid token.
- **Authorization** — role-based (`admin` / `doctor` / `receptionist`), enforced in middleware and
  constrained at the database.
- **CORS** — a specific allowed origin (not a wildcard), set once in the front controller.
- **Secrets** — credentials and the JWT secret live in an environment file that is git-ignored; a
  committed `.env.example` documents the required keys.
- **Error hygiene** — internal errors are logged; clients receive only generic messages.

---

## 8. Frontend design

The React SPA consumes the API through a shared Axios instance whose base URL comes from an
environment variable, with an interceptor that attaches the JWT. Every data-fetching component
follows a three-state pattern — `data`, `loading`, `error` — so the UI always has a defined state:

```jsx
const [patients, setPatients] = useState([]);
const [loading, setLoading]   = useState(true);
const [error, setError]       = useState(null);

useEffect(() => {
  api.get('/patients')
    .then(res => setPatients(res.data.data))   // unwrap the { success, data, message } envelope
    .catch(() => setError('Failed to load patients'))
    .finally(() => setLoading(false));
}, []);                                         // run once on mount
```

Routing uses React Router v6, with protected routes that redirect to login when no token is present.

---

## 9. Repository layout

```
backend/
  index.php              front controller (CORS + wiring)
  config/db.php          PDO connection
  routes/api.php         router (URL + method -> controller action)
  controllers/           one class per resource
  middleware/            JWT verification (auth module)
frontend/
  src/api/               Axios client
  src/pages/             route-level components
  src/components/        reusable UI
database/
  migrations/            001_initial_schema.sql, 002_indexes.sql
  seeds/                 normalisation exercise data
docs/                    module briefs, theory notes, this document
```

---

## 10. Engineering principles at a glance

- **Separation of concerns** — front controller, router, controller, and data access are distinct.
- **Dependency injection** — the connection is passed in, not grabbed from a global.
- **Single, uniform contract** — one response envelope and one error-handling path for every endpoint.
- **Integrity at the source** — constraints in the database, not only checks in code.
- **Security by default** — parameterised queries, hashed secrets, least-privilege access, locked-down CORS.
