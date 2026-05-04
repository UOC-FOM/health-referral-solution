<?php

/**
 * ReferralController
 *
 * Handles CRUD operations for the referrals resource.
 * Referrals link a patient to a doctor with a reason and status.
 * Also handles the nested route GET /api/patients/{id}/referrals.
 */
class ReferralController
{
    public function __construct(private PDO $db) {}

    /**
     * GET /api/referrals
     * Returns all referrals with patient name and doctor name joined.
     */
    public function index(): void
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT r.id, r.patient_id, p.name AS patient_name,
                        r.doctor_id, d.name AS doctor_name,
                        r.reason, r.status, r.referral_date, r.created_at
                 FROM referrals r
                 JOIN patients p ON p.id = r.patient_id
                 JOIN doctors  d ON d.id = r.doctor_id
                 ORDER BY r.id'
            );
            $stmt->execute();
            $rows = $stmt->fetchAll();
            $this->jsonResponse(true, array_map([$this, 'formatReferral'], $rows));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to fetch referrals', 500);
        }
    }

    /**
     * GET /api/referrals/{id}
     * Returns a single referral. 404 if not found.
     */
    public function show(int $id): void
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT r.id, r.patient_id, p.name AS patient_name,
                        r.doctor_id, d.name AS doctor_name,
                        r.reason, r.status, r.referral_date, r.created_at
                 FROM referrals r
                 JOIN patients p ON p.id = r.patient_id
                 JOIN doctors  d ON d.id = r.doctor_id
                 WHERE r.id = :id'
            );
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();

            if (!$row) {
                $this->jsonResponse(false, null, 'Referral not found', 404);
                return;
            }
            $this->jsonResponse(true, $this->formatReferral($row));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to fetch referral', 500);
        }
    }

    /**
     * POST /api/referrals
     * Creates a new referral. Requires: patientId, doctorId, reason.
     * status defaults to 'pending'; referralDate defaults to today.
     */
    public function store(): void
    {
        $body         = json_decode(file_get_contents('php://input'), true) ?? [];
        $patientId    = isset($body['patientId'])  ? (int) $body['patientId']  : 0;
        $doctorId     = isset($body['doctorId'])   ? (int) $body['doctorId']   : 0;
        $reason       = trim($body['reason'] ?? '');
        $status       = trim($body['status'] ?? 'pending');
        $referralDate = trim($body['referralDate'] ?? '') ?: null;

        if ($patientId === 0) {
            $this->jsonResponse(false, null, 'patientId is required', 400);
            return;
        }
        if ($doctorId === 0) {
            $this->jsonResponse(false, null, 'doctorId is required', 400);
            return;
        }
        if ($reason === '') {
            $this->jsonResponse(false, null, 'reason is required', 400);
            return;
        }
        if (!in_array($status, ['pending', 'approved', 'completed'], true)) {
            $this->jsonResponse(false, null, 'status must be pending, approved, or completed', 422);
            return;
        }

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO referrals (patient_id, doctor_id, reason, status, referral_date)
                 VALUES (:patient_id, :doctor_id, :reason, :status, COALESCE(:referral_date::DATE, CURRENT_DATE))
                 RETURNING id, patient_id, doctor_id, reason, status, referral_date, created_at'
            );
            $stmt->execute([
                ':patient_id'    => $patientId,
                ':doctor_id'     => $doctorId,
                ':reason'        => $reason,
                ':status'        => $status,
                ':referral_date' => $referralDate,
            ]);
            $row = $stmt->fetch();
            $row['patient_name'] = null;
            $row['doctor_name']  = null;
            $this->jsonResponse(true, $this->formatReferral($row), 'Referral created', 201);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to create referral', 500);
        }
    }

    /**
     * PUT /api/referrals/{id}
     * Updates the status of a referral. 404 if not found.
     */
    public function update(int $id): void
    {
        $body   = json_decode(file_get_contents('php://input'), true) ?? [];
        $status = trim($body['status'] ?? '');

        if ($status === '') {
            $this->jsonResponse(false, null, 'status is required', 400);
            return;
        }
        if (!in_array($status, ['pending', 'approved', 'completed'], true)) {
            $this->jsonResponse(false, null, 'status must be pending, approved, or completed', 422);
            return;
        }

        try {
            $stmt = $this->db->prepare('UPDATE referrals SET status = :status WHERE id = :id');
            $stmt->execute([':status' => $status, ':id' => $id]);

            if ($stmt->rowCount() === 0) {
                $this->jsonResponse(false, null, 'Referral not found', 404);
                return;
            }
            $this->jsonResponse(true, null, 'Referral updated');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to update referral', 500);
        }
    }

    /**
     * GET /api/patients/{id}/referrals
     * Returns all referrals for a specific patient.
     * 404 if the patient does not exist.
     */
    public function byPatient(int $patientId): void
    {
        try {
            $check = $this->db->prepare('SELECT id FROM patients WHERE id = :id');
            $check->execute([':id' => $patientId]);
            if (!$check->fetch()) {
                $this->jsonResponse(false, null, 'Patient not found', 404);
                return;
            }

            $stmt = $this->db->prepare(
                'SELECT r.id, r.patient_id, p.name AS patient_name,
                        r.doctor_id, d.name AS doctor_name,
                        r.reason, r.status, r.referral_date, r.created_at
                 FROM referrals r
                 JOIN patients p ON p.id = r.patient_id
                 JOIN doctors  d ON d.id = r.doctor_id
                 WHERE r.patient_id = :patient_id
                 ORDER BY r.id'
            );
            $stmt->execute([':patient_id' => $patientId]);
            $rows = $stmt->fetchAll();
            $this->jsonResponse(true, array_map([$this, 'formatReferral'], $rows));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $this->jsonResponse(false, null, 'Failed to fetch referrals', 500);
        }
    }

    // -------------------------------------------------------------------------

    private function formatReferral(array $row): array
    {
        return [
            'id'           => (int) $row['id'],
            'patientId'    => (int) $row['patient_id'],
            'patientName'  => $row['patient_name'] ?? null,
            'doctorId'     => (int) $row['doctor_id'],
            'doctorName'   => $row['doctor_name'] ?? null,
            'reason'       => $row['reason'],
            'status'       => $row['status'],
            'referralDate' => $row['referral_date'],
            'createdAt'    => $row['created_at'],
        ];
    }

    private function jsonResponse(bool $success, mixed $data, string $message = '', int $status = 200): void
    {
        http_response_code($status);
        echo json_encode(['success' => $success, 'data' => $data, 'message' => $message]);
        exit;
    }
}
