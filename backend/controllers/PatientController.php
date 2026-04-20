<?php

/**
 * PatientController
 *
 * Handles all CRUD operations for the patients resource.
 * Every public method corresponds to one route in routes/api.php.
 * All DB operations use PDO prepared statements — never string concatenation.
 */
class PatientController
{
    public function __construct(private PDO $db) {}

    /**
     * GET /api/patients
     * Returns all patients with their district (joined from locations).
     */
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
            $rows = $stmt->fetchAll();
            $this->jsonResponse(true, array_map([$this, 'formatPatient'], $rows));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to fetch patients', 500);
        }
    }

    /**
     * GET /api/patients/{id}
     * Returns a single patient. 404 if not found.
     */
    public function show(int $id): void
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT p.id, p.name, p.postal_code, l.district, p.created_at
                 FROM patients p
                 LEFT JOIN locations l ON p.postal_code = l.postal_code
                 WHERE p.id = :id'
            );
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();

            if (!$row) {
                $this->jsonResponse(false, null, 'Patient not found', 404);
                return;
            }
            $this->jsonResponse(true, $this->formatPatient($row));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to fetch patient', 500);
        }
    }

    /**
     * POST /api/patients
     * Creates a new patient. Requires: name. Optional: postalCode.
     */
    public function store(): void
    {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];

        $name       = trim($body['name'] ?? '');
        $postalCode = trim($body['postalCode'] ?? '') ?: null;

        if ($name === '') {
            $this->jsonResponse(false, null, 'name is required', 400);
            return;
        }

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO patients (name, postal_code)
                 VALUES (:name, :postal_code)
                 RETURNING id, name, postal_code, created_at'
            );
            $stmt->execute([':name' => $name, ':postal_code' => $postalCode]);
            $row = $stmt->fetch();
            $this->jsonResponse(true, $this->formatPatient($row), 'Patient created', 201);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to create patient', 500);
        }
    }

    /**
     * PUT /api/patients/{id}
     * Updates name and/or postalCode. 404 if patient does not exist.
     */
    public function update(int $id): void
    {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];

        $name       = trim($body['name'] ?? '');
        $postalCode = trim($body['postalCode'] ?? '') ?: null;

        if ($name === '') {
            $this->jsonResponse(false, null, 'name is required', 400);
            return;
        }

        try {
            $stmt = $this->db->prepare(
                'UPDATE patients SET name = :name, postal_code = :postal_code WHERE id = :id'
            );
            $stmt->execute([':name' => $name, ':postal_code' => $postalCode, ':id' => $id]);

            if ($stmt->rowCount() === 0) {
                $this->jsonResponse(false, null, 'Patient not found', 404);
                return;
            }
            $this->jsonResponse(true, null, 'Patient updated');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to update patient', 500);
        }
    }

    /**
     * DELETE /api/patients/{id}
     * Deletes a patient. 404 if not found.
     */
    public function destroy(int $id): void
    {
        try {
            $stmt = $this->db->prepare('DELETE FROM patients WHERE id = :id');
            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() === 0) {
                $this->jsonResponse(false, null, 'Patient not found', 404);
                return;
            }
            $this->jsonResponse(true, null, 'Patient deleted');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to delete patient', 500);
        }
    }

    // -------------------------------------------------------------------------

    /**
     * Transforms a DB row (snake_case) to the camelCase API shape.
     * district is null when postal_code has no matching location row.
     */
    private function formatPatient(array $row): array
    {
        return [
            'id'         => (int) $row['id'],
            'name'       => $row['name'],
            'postalCode' => $row['postal_code'],
            'district'   => $row['district'] ?? null,
            'createdAt'  => $row['created_at'],
        ];
    }

    private function jsonResponse(bool $success, mixed $data, string $message = '', int $status = 200): void
    {
        http_response_code($status);
        echo json_encode(['success' => $success, 'data' => $data, 'message' => $message]);
        exit;
    }
}
