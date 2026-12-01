<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['error' => 'Use POST.']);
}
require_csrf();

$body = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($body)) {
    json_response(400, ['error' => 'Send a JSON body.']);
}

$result = Validator::validate($body);
if ($result['errors'] !== []) {
    json_response(422, ['error' => 'Please correct the highlighted fields.', 'errors' => $result['errors']]);
}

$c   = $result['clean'];
$pdo = Db::connect();

if (count_duplicates($pdo, $c['first_name'], $c['last_name'], $c['date_of_birth']) > 0
    && empty($body['confirm_duplicate'])) {
    json_response(409, ['error' => 'A person with this name and date of birth already exists. Confirm to save anyway.']);
}

$stmt = $pdo->prepare(
    'INSERT INTO person (first_name, last_name, name_key, sex, date_of_birth, phone, community)
     VALUES (:first, :last, :key, :sex, :dob, :phone, :community)'
);
$stmt->execute([
    ':first'     => $c['first_name'],
    ':last'      => $c['last_name'],
    ':key'       => Validator::nameKey($c['first_name'], $c['last_name']),
    ':sex'       => $c['sex'],
    ':dob'       => $c['date_of_birth'],
    ':phone'     => $c['phone'],
    ':community' => $c['community'],
]);

json_response(201, ['person_id' => (int)$pdo->lastInsertId()]);
