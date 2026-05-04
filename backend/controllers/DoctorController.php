<?php

/**
 * DoctorController
 *
 * Handles all CRUD operations for the doctors resource.
 * Each doctor may have zero or more phone numbers (doctor_phones table).
 * Phone numbers are returned as an array in every response.
 */
class DoctorController
{
    public function __construct(private PDO $db) {}

    /**
     * GET /api/doctors
     * Returns all doctors with their phone numbers aggregated.
     */
    public function index(): void
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT d.id, d.name, d.specialization, d.created_at,
                        COALESCE(
                            ARRAY_AGG(dp.phone_number ORDER BY dp.id)
                            FILTER (WHERE dp.phone_number IS NOT NULL),
                            ARRAY[]::TEXT[]
                        ) AS phone_numbers
                 FROM doctors d
                 LEFT JOIN doctor_phones dp ON dp.doctor_id = d.id
                 GROUP BY d.id, d.name, d.specialization, d.created_at
                 ORDER BY d.id'
            );
            $stmt->execute();
            $rows = $stmt->fetchAll();
            $this->jsonResponse(true, array_map([$this, 'formatDoctor'], $rows));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to fetch doctors', 500);
        }
    }

    /**
     * GET /api/doctors/{id}
     * Returns a single doctor with phone numbers. 404 if not found.
     */
    public function show(int $id): void
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT d.id, d.name, d.specialization, d.created_at,
                        COALESCE(
                            ARRAY_AGG(dp.phone_number ORDER BY dp.id)
                            FILTER (WHERE dp.phone_number IS NOT NULL),
                            ARRAY[]::TEXT[]
                        ) AS phone_numbers
                 FROM doctors d
                 LEFT JOIN doctor_phones dp ON dp.doctor_id = d.id
                 WHERE d.id = :id
                 GROUP BY d.id, d.name, d.specialization, d.created_at'
            );
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();

            if (!$row) {
                $this->jsonResponse(false, null, 'Doctor not found', 404);
                return;
            }
            $this->jsonResponse(true, $this->formatDoctor($row));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to fetch doctor', 500);
        }
    }

    /**
     * POST /api/doctors
     * Creates a new doctor. Requires: name, specialization.
     * Optional: phoneNumbers (array of strings).
     */
    public function store(): void
    {
        $body           = json_decode(file_get_contents('php://input'), true) ?? [];
        $name           = trim($body['name'] ?? '');
        $specialization = trim($body['specialization'] ?? '');
        $phoneNumbers   = $body['phoneNumbers'] ?? [];

        if ($name === '') {
            $this->jsonResponse(false, null, 'name is required', 400);
            return;
        }
        if ($specialization === '') {
            $this->jsonResponse(false, null, 'specialization is required', 400);
            return;
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                'INSERT INTO doctors (name, specialization)
                 VALUES (:name, :specialization)
                 RETURNING id, name, specialization, created_at'
            );
            $stmt->execute([':name' => $name, ':specialization' => $specialization]);
            $doctor = $stmt->fetch();

            if (!empty($phoneNumbers)) {
                $phoneStmt = $this->db->prepare(
                    'INSERT INTO doctor_phones (doctor_id, phone_number) VALUES (:doctor_id, :phone_number)'
                );
                foreach ($phoneNumbers as $phone) {
                    $phone = trim((string) $phone);
                    if ($phone !== '') {
                        $phoneStmt->execute([':doctor_id' => $doctor['id'], ':phone_number' => $phone]);
                    }
                }
            }

            $this->db->commit();

            $doctor['phone_numbers'] = '{' . implode(',', array_filter(array_map('trim', (array) $phoneNumbers))) . '}';
            $this->jsonResponse(true, $this->formatDoctor($doctor), 'Doctor created', 201);
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to create doctor', 500);
        }
    }

    /**
     * PUT /api/doctors/{id}
     * Updates name and/or specialization. 404 if doctor does not exist.
     */
    public function update(int $id): void
    {
        $body           = json_decode(file_get_contents('php://input'), true) ?? [];
        $name           = trim($body['name'] ?? '');
        $specialization = trim($body['specialization'] ?? '');

        if ($name === '') {
            $this->jsonResponse(false, null, 'name is required', 400);
            return;
        }

        try {
            $stmt = $this->db->prepare(
                'UPDATE doctors SET name = :name, specialization = :specialization WHERE id = :id'
            );
            $stmt->execute([':name' => $name, ':specialization' => $specialization, ':id' => $id]);

            if ($stmt->rowCount() === 0) {
                $this->jsonResponse(false, null, 'Doctor not found', 404);
                return;
            }
            $this->jsonResponse(true, null, 'Doctor updated');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to update doctor', 500);
        }
    }

    /**
     * DELETE /api/doctors/{id}
     * Deletes a doctor. doctor_phones are removed via ON DELETE CASCADE.
     * 404 if not found.
     */
    public function destroy(int $id): void
    {
        try {
            $stmt = $this->db->prepare('DELETE FROM doctors WHERE id = :id');
            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() === 0) {
                $this->jsonResponse(false, null, 'Doctor not found', 404);
                return;
            }
            $this->jsonResponse(true, null, 'Doctor deleted');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to delete doctor', 500);
        }
    }

    // -------------------------------------------------------------------------

    /**
     * Transforms a DB row to the camelCase API shape.
     * phone_numbers comes back from PostgreSQL as a string like "{07712345,07798765}" or "{}".
     */
    private function formatDoctor(array $row): array
    {
        $phones = $row['phone_numbers'] ?? '{}';
        if (is_string($phones)) {
            $phones = trim($phones, '{}');
            $phones = $phones === '' ? [] : explode(',', $phones);
        }

        return [
            'id'             => (int) $row['id'],
            'name'           => $row['name'],
            'specialization' => $row['specialization'],
            'phoneNumbers'   => $phones,
            'createdAt'      => $row['created_at'],
        ];
    }

    private function jsonResponse(bool $success, mixed $data, string $message = '', int $status = 200): void
    {
        http_response_code($status);
        echo json_encode(['success' => $success, 'data' => $data, 'message' => $message]);
        exit;
    }
}
