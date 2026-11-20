# Requirement-by-requirement review

| Handout requirement | Implementation / evidence | Status |
| --- | --- | --- |
| Individual assignment | AI assistance declared; personal review and signature left to student | Student action required |
| MySQL with PDO | MySQL DSN, native prepared statements, utf8mb4 | Implemented; compatible MariaDB tested |
| Own custom MVC; no frameworks | Plain PHP models, views, controllers and small core helpers | Implemented |
| `contacts(id, name, email, phone, created_at)` | `database/schema.sql` | Implemented |
| List contacts | `Contact::all`, controller index action, contact list view | Implemented and HTTP-tested |
| Add contacts | Validated create form and prepared INSERT | Implemented and HTTP-tested |
| Edit contacts | Existing-record form and prepared UPDATE | Implemented and HTTP-tested |
| Delete contacts | GET confirmation, authenticated CSRF-protected POST and prepared DELETE | Implemented and HTTP-tested |
| `models/`, `views/`, `controllers/` | Required folders at repository root | Present |
| Front controller `index.php` routes requests | Explicit page and HTTP-method allowlist | Implemented and HTTP-tested |
| One admin login | Single-row admin table, CLI setup, hash verification and session | Implemented and tested |
| Only authenticated users can add/edit/delete | Authorization inside each relevant controller action | HTTP-tested for direct GET and POST |
| Prepared statements | Every SQL statement with user data uses placeholders | Implemented; SQL payload tested |
| Escaping | Shared HTML escaping helper in all dynamic views | Implemented; stored XSS payload tested |
| Password hashing | `password_hash` at setup, `password_verify` at login | Implemented and tested |
| Validation | Required fields, format/length checks, strict IDs, scalar request checks | Implemented and tested |
| Git repository URL | Publishing status depends on authenticated repository creation | Must verify before submission |
| ZIP including SQL | Submission archive contains project and SQL | Prepared during delivery |
| Complete README and security list | Root README with setup, MVC, routes, security, testing, sources and checklist | Present |
| 8+ meaningful commits over time | Genuine step-by-step initial commits, all in one session | Count recorded; multi-week work NOT evidenced |
| Signed integrity statement with sources | README and `docs/INTEGRITY.md` | Sources and AI disclosure present; student signature pending |
| Week-5 progress shown | `docs/PROGRESS.md` records the missing evidence accurately | NOT evidenced; student must supply genuine record |
| No code sharing | Private repository recommended; no classmate code used | Student responsible for permitted sharing and instructor access |
| Undeclared AI code is plagiarism | Generated assistance explicitly declared | Disclosure included; do not remove |
| End-of-week-7 submission | No exact calendar deadline was supplied | Student must confirm date and submit |

No claim of guaranteed full marks is made: authorship, actual course timing,
student review, signature, progress evidence and instructor access cannot be
established by generating source files alone.
