<?php
declare(strict_types=1);
// Run: php tests/validator_test.php
require __DIR__ . '/../src/Validator.php';

$failures = 0;
function check(string $name, bool $ok): void
{
    global $failures;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . "\n";
    if (!$ok) { $failures++; }
}

$today = new DateTimeImmutable('2026-12-01');

check('phone 0772123456',        Validator::normalisePhone('0772123456') === '+256772123456');
check('phone with spaces',       Validator::normalisePhone('0772 123 456') === '+256772123456');
check('phone +256 form',         Validator::normalisePhone('+256 701 000 002') === '+256701000002');
check('phone too short rejected', Validator::normalisePhone('07123') === null);
check('landline-style rejected', Validator::normalisePhone('0414123456') === null);

check('name key ignores case and spacing',
    Validator::nameKey(' Grace ', 'NAMULI') === Validator::nameKey('grace', 'namuli'));

$good = ['first_name' => 'Grace', 'last_name' => "O'Neil-Namuli", 'sex' => 'f',
         'date_of_birth' => '2012-03-14', 'phone' => '0772 123 456', 'community' => 'Kimaka'];
$r = Validator::validate($good, $today);
check('valid record has no errors', $r['errors'] === []);
check('sex upper-cased',            $r['clean']['sex'] === 'F');
check('phone normalised',           $r['clean']['phone'] === '+256772123456');

check('future date rejected',
    isset(Validator::validate(['date_of_birth' => '2027-01-01'] + $good, $today)['errors']['date_of_birth']));
check('impossible date rejected',
    isset(Validator::validate(['date_of_birth' => '2012-02-31'] + $good, $today)['errors']['date_of_birth']));
check('digits in name rejected',
    isset(Validator::validate(['first_name' => 'Gr4ce'] + $good, $today)['errors']['first_name']));
check('missing sex rejected',
    isset(Validator::validate(['sex' => ''] + $good, $today)['errors']['sex']));
check('blank optional phone accepted',
    !isset(Validator::validate(['phone' => ''] + $good, $today)['errors']['phone']));

exit($failures === 0 ? 0 : 1);
