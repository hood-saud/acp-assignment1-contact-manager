# Contact Manager — Assignment 1

A small contact manager for Advanced Computer Programming, using PHP, MySQL
through PDO, and a custom MVC structure. No Laravel, other framework, Composer
package, JavaScript library, or external asset is required.

**AI assistance is declared.** OpenAI ChatGPT / Codex generated the initial code,
documentation and tests. Student review and the personal signature are still
required. See the integrity statement below and `docs/INTEGRITY.md`.

## Features

- Public contact list showing name, email, phone and creation time.
- One administrator can log in, add, edit, and delete contacts.
- A confirmation page appears before deletion; GET never deletes a contact.
- Validation errors preserve entered values and identify the affected fields.
- Arabic and other Unicode names are supported.
- No default account, default password, or real personal data is included.

## Requirements

- PHP 8.2 or newer, with PDO, pdo_mysql, mbstring, ctype and session enabled.
- MySQL 8.0.16+ or MariaDB 10.4+.
- Apache 2.4 with mod_rewrite and AllowOverride enabled, **or** PHP's local server
  with the supplied `router.php`.
- Python 3 is optional, only for the included HTTP tests.

The checked environment and actual results are recorded in `docs/TESTING.md`.
This is a coursework application intended for local demonstration.

## Setup

### 1. Import the schema

Import `database/schema.sql` through phpMyAdmin, or run:

```sh
mysql -u root -p < database/schema.sql
```

The script creates `contact_manager`, `contacts`, and `admins`. It does not drop
existing tables or add an administrator.

### 2. Create a database account

Using a database administrator in phpMyAdmin's SQL tab or a MySQL terminal, run
the following after replacing the example password with your own local secret:

```sql
CREATE USER 'contact_app'@'127.0.0.1'
    IDENTIFIED BY 'REPLACE_WITH_YOUR_OWN_LOCAL_PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE ON contact_manager.contacts
    TO 'contact_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE ON contact_manager.admins
    TO 'contact_app'@'127.0.0.1';
```

The application does not need schema changes, database-wide privileges or a
database root account. INSERT on `admins` is used by the local setup script.

### 3. Configure PDO

Copy `config/database.example.php` to `config/database.php`:

```sh
cp config/database.example.php config/database.php
```

On Windows Command Prompt:

```bat
copy config\database.example.php config\database.php
```

Set the database host, port, database name, username and local password in the
copied file. Use `127.0.0.1` with the database account above. This local file is
excluded from Git and the submission archive. Never commit real credentials.

### 4. Create the single administrator

From the project directory:

```sh
php scripts/create_admin.php
```

On Windows with a standard XAMPP installation:

```bat
C:\xampp\php\php.exe scripts\create_admin.php
```

Choose a username of 3–50 ASCII letters, digits or underscores, then a new
password of 12–72 bytes and confirm it. Input is visible in this simple terminal
prompt, so use a private terminal. No password is passed as a command-line
argument or stored in the source. Only its `password_hash` result is saved.
The script refuses to create a second account or overwrite an existing one.

### 5. Start the application

The portable local option is:

```sh
php -S 127.0.0.1:8000 router.php
```

On Windows:

```bat
C:\xampp\php\php.exe -S 127.0.0.1:8000 router.php
```

Visit <http://127.0.0.1:8000>. Keep the terminal open. Do **not** omit `router.php`:
it prevents the development server from serving SQL, documentation and internal
files. This development server is for local use, not public hosting.

Alternatively, place `contact-manager` in XAMPP's `htdocs`, start Apache and
MySQL, and visit <http://localhost/contact-manager/>. Apache must honor the
included `.htaccess`. Verify that `/contact-manager/database/schema.sql` and
`/contact-manager/.git/config` return 403 or 404 before using this option.

The public list is intentional: the task requires authentication for writes.
Use fictional contacts in demonstrations. If deployed beyond localhost, configure
HTTPS and equivalent internal-file restrictions on the actual web server.

## Custom MVC structure

| Location | Responsibility |
| --- | --- |
| `index.php` | Front controller; allowlisted pages and request methods |
| `controllers/ContactController.php` | List, create, edit and delete request handling |
| `controllers/AuthController.php` | Login and logout request handling |
| `models/Contact.php` | Contact SQL operations and field validation |
| `models/Admin.php` | Administrator lookup and failed-login counter |
| `views/` | Escaped HTML pages and shared layout |
| `core/Database.php` | PDO connection and database options |
| `core/bootstrap.php`, `core/helpers.php` | Session, CSRF, escaping and small rendering helpers |
| `database/schema.sql` | Database and table creation |
| `scripts/create_admin.php` | Terminal-only administrator setup |
| `assets/style.css` | Local responsive styling |
| `router.php`, `.htaccess` | Local-server and Apache file restrictions |
| `docs/`, `tests/` | Requirement evidence, integrity, progress and test instructions |

A form submits to `index.php`. The selected controller validates the request,
calls the model, and either renders a view or redirects after a successful write.
The model owns SQL; the view owns HTML. Request values never become file paths
or unrestricted controller method names.

## Routes

| Page parameter | Method | Access | Behavior |
| --- | --- | --- | --- |
| `contacts` (default) | GET | Public | List contacts |
| `login` | GET / POST | Public | Show form / verify credentials |
| `logout` | POST | Admin | Verify CSRF and end session |
| `create` | GET / POST | Admin | Show form / validate and insert |
| `edit&id=…` | GET / POST | Admin | Show existing contact / validate and update |
| `delete&id=…` | GET / POST | Admin | Show confirmation / verify and delete |

## Security list

| Measure | Implementation and evidence |
| --- | --- |
| Prepared statements | All SQL containing request values uses PDO placeholders and `execute`; emulated prepares are disabled. Fixed list/counter SQL has no user interpolation. |
| HTML escaping | `e()` uses `htmlspecialchars` with `ENT_QUOTES`, `ENT_SUBSTITUTE` and UTF-8; applied to contact fields, form values, messages and usernames. |
| Password hashing | CLI setup uses `password_hash(PASSWORD_DEFAULT)`; login uses `password_verify`; hashes use a 255-character column. No plaintext/default password is shipped. |
| Server validation | Name: 2–100 Unicode characters, no controls; email: valid format, maximum 254 bytes; phone: 7–15 digits and selected formatting characters, maximum 25 bytes. |
| Identifier validation | Positive integer IDs within the database column range; malformed IDs return 400 and missing contacts return 404. |
| Authorization | Every create/edit/delete controller action calls `require_login()`, including direct POST requests. Hiding UI buttons is additional presentation only. |
| CSRF protection | A session token from `random_bytes(32)` is checked with `hash_equals` on login, logout, create, edit and delete POST requests. |
| Safe deletion | GET only shows a confirmation page. Actual deletion needs a logged-in session, POST and the correct CSRF token. |
| Session protection | Strict session mode, cookies only, HttpOnly, SameSite=Lax, Secure when HTTPS is detected, ID regeneration on login, 30-minute inactivity expiry, complete logout. |
| Basic login throttling | Five failed attempts for the admin account cause a 60-second database-backed lock; changing cookies does not reset it. Login failures use a generic message. |
| Restricted routing | Fixed route/method allowlist; unknown pages return 404 and wrong methods return 405. |
| File and secret protection | Ignored local DB settings, internal-file restrictions, no directory listing; database errors are logged and a generic message is shown. |
| Browser headers | No-store, nosniff, same-origin referrer policy and a restrictive content security policy. |
| Minimum DB permissions | Dedicated app account with only the table operations required for this assignment. |

## Tests

Use a separate local test database and a test administrator, then run:

```sh
python tests/smoke_test.py http://127.0.0.1:8000
```

The script asks for the test credentials, creates and removes its own fictional
contacts, and checks CRUD, authorization, CSRF, validation, escaping, SQL payloads,
sessions, routes and internal-file restrictions. It deliberately locks the test
account for one minute at the end. See `docs/TESTING.md` for results and limits.

## Version control and project management

Development commits were created for real implementation steps on 20 November
2026, in one session, under the author `OpenAI Codex (AI assistance)`. The history
is not evidence of student development across several course weeks.

```sh
git log --date=iso --format="%h %ad %an %s"
```

The supplied Git bundle preserves that original local history. See the Arabic
guide for restoring it. Continue recording your own genuine reviews, changes
and test results with their actual dates. Do not backdate commits or manufacture
an earlier progress record. Week-5 evidence has not been supplied; its status
and the fields to complete are in `docs/PROGRESS.md`.

Keep the repository private because sharing code with classmates is prohibited.
Provide the instructor with access through the course's approved method.

## Integrity statement and sources

**Status: unsigned; personal review is not yet attested.**

OpenAI ChatGPT / Codex generated the initial implementation, documentation and
test script in this work session. This assistance is explicitly disclosed. The
student must personally review, understand and test the code and accurately
record any changes they make. No claim that the student wrote this initial code
without assistance is made. No previous week's work or student signature has
been invented.

The statement below becomes a personal declaration only after the student has
completed the relevant review and signed it:

> I submit this project individually. I declare the AI assistance described
> above and the sources listed below. I have personally reviewed and tested
> the submitted version and can explain its code. I have not shared source
> code with classmates or used another student's source code. My progress
> records and stated personal contributions are accurate.

- Student full name: ____________________
- Student ID: ____________________
- Personal contributions and review: complete `docs/INTEGRITY.md`
- Signature: ____________________
- Actual date signed: ____________________

Official references consulted for the implementation:

1. PHP manual, [PDO::prepare](https://www.php.net/manual/en/pdo.prepare.php).
2. PHP manual, [password_hash](https://www.php.net/manual/en/function.password-hash.php).
3. PHP manual, [htmlspecialchars](https://www.php.net/manual/en/function.htmlspecialchars.php).
4. OWASP, [Cross-Site Request Forgery Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html).
5. The Assignment 1 task and rubric supplied by the instructor, as provided by the student.
6. OpenAI ChatGPT / Codex assistance in the work session dated 20 November 2026.

Sources informed the security choices; no external framework or third-party
application code was copied into the project.

## Submission checklist

- [ ] Review the code, run it locally, and complete the signed integrity statement.
- [ ] Add genuine week-5 progress evidence, or accurately explain its absence to the instructor.
- [ ] Check the actual commit history against the requirement for 8+ meaningful commits **over time**.
- [ ] Provide the Git repository URL and ensure the instructor can access it.
- [ ] Rebuild a ZIP after your final edits; include the project, SQL script and README, and exclude local credentials and real data.
- [ ] Submit before the course's actual end-of-week-7 deadline.

The handout says both 5 marks and 3 marks in different places, while the three
rubric rows total 5 (1 + 2 + 2). This project addresses all listed rows; only the
instructor can resolve the inconsistency or confirm the course-week dates.
