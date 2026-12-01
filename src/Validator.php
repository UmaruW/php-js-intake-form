<?php
declare(strict_types=1);

/** Server-side validation. public/app.js applies the same rules for fast feedback; this is the one that counts. */
final class Validator
{
    /** Normalise a Ugandan mobile number to +2567XXXXXXXX, or return null if it does not look valid. */
    public static function normalisePhone(string $raw): ?string
    {
        $digits = preg_replace('/[\s\-\(\)\.]/', '', $raw) ?? '';
        if (preg_match('/^(?:\+?256|0)?(7\d{8})$/', $digits, $m) === 1) {
            return '+256' . $m[1];
        }
        return null;
    }

    public static function nameKey(string $first, string $last): string
    {
        return mb_strtolower(self::collapse($first)) . '|' . mb_strtolower(self::collapse($last));
    }

    private static function collapse(string $s): string
    {
        return trim(preg_replace('/\s+/u', ' ', $s) ?? '');
    }

    /** @return array{errors: array<string,string>, clean: array<string,string|null>} */
    public static function validate(array $in, ?DateTimeImmutable $today = null): array
    {
        $today ??= new DateTimeImmutable('today');
        $errors = [];

        $first = self::collapse((string)($in['first_name'] ?? ''));
        $last  = self::collapse((string)($in['last_name'] ?? ''));
        foreach (['first_name' => $first, 'last_name' => $last] as $field => $value) {
            if ($value === '' || mb_strlen($value) > 60) {
                $errors[$field] = 'Required, up to 60 characters.';
            } elseif (preg_match("/^[\p{L}][\p{L} '\-]*$/u", $value) !== 1) {
                $errors[$field] = 'Letters, spaces, hyphens and apostrophes only.';
            }
        }

        $sex = strtoupper(trim((string)($in['sex'] ?? '')));
        if (!in_array($sex, ['F', 'M'], true)) {
            $errors['sex'] = 'Choose F or M.';
        }

        $dob = trim((string)($in['date_of_birth'] ?? ''));
        $dobDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dob);
        if ($dobDate === false || $dobDate->format('Y-m-d') !== $dob) {
            $errors['date_of_birth'] = 'Use a real date in YYYY-MM-DD format.';
        } elseif ($dobDate > $today) {
            $errors['date_of_birth'] = 'Date of birth cannot be in the future.';
        } elseif ($dobDate->diff($today)->y > 120) {
            $errors['date_of_birth'] = 'Date of birth is implausibly old.';
        }

        $phoneRaw = trim((string)($in['phone'] ?? ''));
        $phone = null;
        if ($phoneRaw !== '') {
            $phone = self::normalisePhone($phoneRaw);
            if ($phone === null) {
                $errors['phone'] = 'Enter a Ugandan mobile number, e.g. 0772 123 456.';
            }
        }

        $community = self::collapse((string)($in['community'] ?? ''));
        if (mb_strlen($community) > 100) {
            $errors['community'] = 'Up to 100 characters.';
        }

        return [
            'errors' => $errors,
            'clean'  => [
                'first_name'    => $first,
                'last_name'     => $last,
                'sex'           => $sex,
                'date_of_birth' => $dob,
                'phone'         => $phone,
                'community'     => $community === '' ? null : $community,
            ],
        ];
    }
}
