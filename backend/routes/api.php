<?php
// Route table — maps URI + method to controller actions.

$uri    = strtok($_SERVER['REQUEST_URI'], '?');
$method = $_SERVER['REQUEST_METHOD'];

$path = ltrim($uri, '/');

$patient  = new PatientController($pdo);
$doctor   = new DoctorController($pdo);
$referral = new ReferralController($pdo);

if ($path === 'api/patients') {
    match ($method) {
        'GET'    => $patient->index(),
        'POST'   => $patient->store(),
        default  => respond405(),
    };
} elseif (preg_match('#^api/patients/(\d+)/referrals$#', $path, $m)) {
    // Nested route: must be matched BEFORE the generic patients/{id} block
    $id = (int) $m[1];
    match ($method) {
        'GET'    => $referral->byPatient($id),
        default  => respond405(),
    };
} elseif (preg_match('#^api/patients/(\d+)$#', $path, $m)) {
    $id = (int) $m[1];
    match ($method) {
        'GET'    => $patient->show($id),
        'PUT'    => $patient->update($id),
        'DELETE' => $patient->destroy($id),
        default  => respond405(),
    };
} elseif ($path === 'api/doctors') {
    match ($method) {
        'GET'    => $doctor->index(),
        'POST'   => $doctor->store(),
        default  => respond405(),
    };
} elseif (preg_match('#^api/doctors/(\d+)$#', $path, $m)) {
    $id = (int) $m[1];
    match ($method) {
        'GET'    => $doctor->show($id),
        'PUT'    => $doctor->update($id),
        'DELETE' => $doctor->destroy($id),
        default  => respond405(),
    };
} elseif ($path === 'api/referrals') {
    match ($method) {
        'GET'    => $referral->index(),
        'POST'   => $referral->store(),
        default  => respond405(),
    };
} elseif (preg_match('#^api/referrals/(\d+)$#', $path, $m)) {
    $id = (int) $m[1];
    match ($method) {
        'GET'    => $referral->show($id),
        'PUT'    => $referral->update($id),
        default  => respond405(),
    };
} else {
    http_response_code(404);
    echo json_encode(['success' => false, 'data' => null, 'message' => 'Route not found']);
}

function respond405(): void {
    http_response_code(405);
    echo json_encode(['success' => false, 'data' => null, 'message' => 'Method not allowed']);
    exit;
}
