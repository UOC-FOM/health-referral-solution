<?php
// Route table — maps URI + method to controller actions.
// Module 03 will extend this with doctors and referrals routes.

$uri    = strtok($_SERVER['REQUEST_URI'], '?');
$method = $_SERVER['REQUEST_METHOD'];

// Strip leading slash for matching
$path = ltrim($uri, '/');

$patient = new PatientController($pdo);

if ($path === 'api/patients') {
    match ($method) {
        'GET'    => $patient->index(),
        'POST'   => $patient->store(),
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
} else {
    http_response_code(404);
    echo json_encode(['success' => false, 'data' => null, 'message' => 'Route not found']);
}

function respond405(): void {
    http_response_code(405);
    echo json_encode(['success' => false, 'data' => null, 'message' => 'Method not allowed']);
    exit;
}
