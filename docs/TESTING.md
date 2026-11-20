# Verification report

Date: 20 November 2026. Performed by OpenAI ChatGPT / Codex during preparation.
These are assistant-run checks, not a claim that the student ran them.

## Actual environment

- Debian Linux, PHP 8.4.27, PDO_MYSQL with native prepared statements.
- MariaDB 11.8.6 (a MySQL-compatible server), utf8mb4 tables.
- PHP built-in HTTP server with the supplied `router.php`.
- A disposable database with synthetic contacts and a generated test password.
- A dedicated database user with only the permissions documented in the README.
- Python 3, standard-library HTTP client; no testing framework dependency.

## Results

PHP syntax checks passed for all 18 shipped PHP files.

The included HTTP suite completed **12 tests successfully**, including multiple
subcases and full CRUD cycles for Arabic, HTML-like and SQL-like input:

| Test | Result |
| --- | --- |
| Public contact listing | PASS |
| Anonymous direct GET/POST access to all write routes | PASS — redirected to login |
| Login changes session ID; old ID loses access | PASS |
| HttpOnly / SameSite cookies and security headers | PASS |
| Missing, invalid and cross-session CSRF tokens | PASS — rejected with 403 |
| Invalid names, email, phone, long Unicode input and array-shaped form input | PASS — rejected with 422 |
| Create/read/update/delete with Arabic, script-like and SQL-like names | PASS — text escaped; prepared statements preserved data |
| Invalid IDs, unknown pages and unsupported HTTP methods | PASS — 400, 404 or 405 as appropriate |
| Direct access to configuration, SQL, Git, models, scripts and test source | PASS — blocked; stylesheet accessible |
| Logout, invalid logout token and post-logout access | PASS |
| SQL-like and array-shaped login values | PASS — no authentication bypass |
| Five wrong passwords lock the account across new browser sessions | PASS |

Runner output:

```text
Ran 12 tests in 1.716s
OK
```

Additional actual setup/integration checks:

- Schema import on a fresh database succeeded.
- CLI administrator setup succeeded; attempting a second account was refused.
- The administrator's stored password differed from the input and was a bcrypt hash.
- No rows remained after the HTTP suite: invalid submissions did not create
  contacts and the suite removed all of its temporary contacts.
- Moving the test lock timestamp into the past permitted a valid login and reset
  the failed-attempt count. This checks expiry logic without pretending to wait
  a minute.
- Temporarily removing the local DB configuration produced a generic 500 page
  without the test password or a stack trace.

## Reproduce locally

1. Use a disposable local database and test administrator.
2. Start the app with `php -S 127.0.0.1:8000 router.php`.
3. Run `python tests/smoke_test.py http://127.0.0.1:8000` in a second terminal.
4. Enter test credentials at the prompts. The test password is not echoed.
5. Wait one minute before logging in again or rerunning: the final test
   intentionally activates the account lock.

The test script creates temporary contacts and removes only the contacts it
created. A terminated/failed test can leave those fictional rows for manual
cleanup. Do not use the script on a production instance.

## Limits of this verification

- Oracle MySQL, Windows/XAMPP and Apache were not run in this environment.
  Their setup is documented, but should be verified on the student's machine.
- `.htaccess` restrictions were reviewed; the file-access tests here exercised
  the PHP development router, not Apache.
- HTTPS cookie behavior and the 30-minute inactivity timeout were reviewed in
  source, not exercised under live HTTPS or by waiting 30 minutes.
- The cooldown is a simple account lock, not comprehensive protection against
  distributed attacks. An attacker who knows the username can temporarily
  lock the account. The app is designed for coursework demonstration.
- Testing does not establish a student signature, week-5 progress, multi-week
  development or compliance with a policy beyond the supplied handout.
