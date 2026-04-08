# Module 02 — PHP + PDO CRUD
Weeks: 3–4 | Hours: 12 | Concept: PHP syntax, PDO, prepared statements, CRUD endpoints

## Learning Objective
Students build the first working API endpoints (patients resource) using
PHP with PDO prepared statements, reading from Supabase PostgreSQL.

## Solution Files to Build (in this order)
1. `backend/config/db.php` — PDO connection (NEVER scaffold)
2. `backend/index.php` — entry point, CORS headers (NEVER scaffold)
3. `backend/routes/api.php` — route table
4. `backend/controllers/PatientController.php` — full CRUD

## Key Patterns in This Module
```php
// PDO connection pattern (in db.php)
$pdo = new PDO("pgsql:host=$host;port=5432;dbname=$db", $user, $pass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Prepared statement pattern (in controllers)
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = :id");
$stmt->execute([':id' => $id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

// Response pattern
private function jsonResponse(bool $success, mixed $data, string $msg = '', int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $msg]);
    exit;
}
```

## Scaffold Files for Students
- `backend/config/db.php` → NEVER scaffold (copy verbatim)
- `backend/index.php` → NEVER scaffold (copy verbatim)
- `backend/routes/api.php` → scaffold (show route structure, strip handler assignments)
- `backend/controllers/PatientController.php` → scaffold (strip all method bodies, keep signatures + docblocks)

## Testing Reference (for Postman collection)
```
GET    http://localhost:8000/api/patients
GET    http://localhost:8000/api/patients/1
POST   http://localhost:8000/api/patients  body: {"name":"John Perera","postalCode":"11500"}
PUT    http://localhost:8000/api/patients/1  body: {"name":"John K. Perera"}
DELETE http://localhost:8000/api/patients/1
```

## Teaching Notes
- Start session with: what is PDO? Why not mysqli? Why not raw pg_query?
- Live demo: show SQL injection without prepared statements, then fix it
- Students test their endpoints with Postman (share collection link)
- Assessment: check that DELETE returns 404 for non-existent ID
