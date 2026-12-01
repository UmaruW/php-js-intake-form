<?php
declare(strict_types=1);
require __DIR__ . '/../../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(405, ['error' => 'Use GET.']);
}

$result = Validator::validate($_GET);
foreach (['first_name', 'last_name', 'date_of_birth'] as $needed) {
    if (isset($result['errors'][$needed])) {
        json_response(422, ['error' => 'Name and date of birth must be valid first.', 'errors' => $result['errors']]);
    }
}

$c = $result['clean'];
$count = count_duplicates(Db::connect(), $c['first_name'], $c['last_name'], $c['date_of_birth']);
// Only a count is returned, so the check cannot be used to browse other people's records.
json_response(200, ['possible_duplicates' => $count]);
