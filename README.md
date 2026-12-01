# PHP + JavaScript beneficiary intake form (sample)

A small data-entry form that shows how I split data-quality checks between the browser and the server:

- **JavaScript (`public/app.js`)** gives immediate feedback: required fields, name and phone formats, impossible or future dates, and a duplicate warning as soon as name and date of birth are filled in.
- **PHP (`src/Validator.php`, `public/api/*.php`)** repeats every rule on the server, because browser checks can be bypassed. It uses PDO prepared statements, CSRF protection and escaped output.

It is a **portfolio sample with synthetic data**. It has no login and is not production software.

## Behaviour

| Request | Result |
|---|---|
| `POST /api/submit.php` with valid data | `201` and the new `person_id` |
| Same name and date of birth already on file | `409`; the user must confirm to save anyway |
| Invalid fields | `422` with a message per field |
| Missing or wrong CSRF token | `403` |
| `GET /api/check_duplicate.php` | `200` with a **count only**, so it cannot be used to browse records |

Phone numbers are accepted as `0772 123 456`, `+256 772 123 456` and similar, then stored in one normalised form (`+256772123456`). Names are trimmed and compared case-insensitively to find duplicates.

## Run it

Requirements: PHP 8.1+ with `pdo_sqlite` and `mbstring`.

```bash
php db/init.php                 # creates data/registry.sqlite
php -S localhost:8000 -t public # then open http://localhost:8000
php tests/validator_test.php    # unit tests for the validation rules
```

To use MySQL instead of SQLite, set `DB_DSN`, `DB_USER` and `DB_PASS`, and create a `person` table with the same columns. `name_key` must be a normal column here because the application computes it.

## Structure

```
public/index.php            form page (embeds the CSRF token)
public/app.js               browser-side checks and duplicate warning
public/api/submit.php       validate, de-duplicate, insert
public/api/check_duplicate.php   count of possible duplicates
src/Validator.php           validation rules and phone/name normalisation
src/Db.php                  PDO connection (SQLite by default, MySQL via env vars)
src/bootstrap.php           JSON responses, sessions, CSRF helpers
db/init.php                 creates the sample table
tests/validator_test.php    dependency-free tests
```

## Security notes

- Every query uses prepared statements; user input is never concatenated into SQL.
- State-changing requests require a per-session CSRF token sent in a header.
- Session cookie is `HttpOnly` and `SameSite=Strict`.
- A real deployment would add authentication, HTTPS, rate limiting and role-based access.

## Testing status

Unit tests pass, and I exercised the API end to end with `curl` on PHP 8.3 (valid, duplicate, confirmed duplicate, invalid, missing CSRF and an SQL-injection string, which is stored as plain text). The JavaScript was syntax-checked but not browser-tested, so try it in a browser before relying on the UI behaviour.

## Licence

MIT. See `LICENSE`.
