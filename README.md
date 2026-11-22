# Contact Manager — Assignment 1



Student: HOUD SAUD ALSHAMMRI  

Student ID: 202206724  

Course: Advanced Computer Programming  

Repository URL: https://github.com/hood-saud/acp-assignment1-contact-manager  



## Overview



A PHP contact manager using MySQL through PDO and a custom MVC

structure, without frameworks.



Visitors can list contacts. One administrator can log in to add,

edit and delete them. Deletion requires confirmation.



The contacts table contains:

`id`, `name`, `email`, `phone`, `created_at`.



## Requirements



- PHP 8.2+ with PDO, pdo_mysql, mbstring, ctype and session.

- MySQL 8.0.16+ or MariaDB 10.4+.

- Apache with mod_rewrite and AllowOverride enabled.



## Installation with XAMPP



1. Place the project at `C:\xampp\htdocs\contact-manager`.

2. Start Apache and MySQL, then import `database/schema.sql`

&#x20;  through phpMyAdmin.

3. For a fresh installation, create the application database

&#x20;  account using a database administrator. Replace the password:



```sql

CREATE USER 'contact_app'@'127.0.0.1'

IDENTIFIED BY 'REPLACE_WITH_YOUR_PRIVATE_PASSWORD';



GRANT SELECT, INSERT, UPDATE, DELETE

ON contact_manager.contacts TO 'contact_app'@'127.0.0.1';



GRANT SELECT, INSERT, UPDATE

ON contact_manager.admins TO 'contact_app'@'127.0.0.1';

```



4. If missing, create `config/database.php` by copying

&#x20;  `config/database.example.php`. Set these connection details:



| Setting | Local configuration |

| --- | --- |

| Host | `127.0.0.1` |

| Port | `3307` |

| Database | `contact_manager` |

| Username | `contact_app` |

| Password | Your private database password |



Port 3307 is used on the student's computer. Use the actual

database port on another computer.



5. From the project directory, create the administrator:



```powershell

\& 'C:\xampp\php\php.exe' 'scripts/create_admin.php'

```



Choose a username of 3–50 letters, digits or underscores and a

password of 12–72 bytes without control characters. Terminal

input is visible. Only the password hash is stored.

The script refuses to create a second administrator.



6. Open `http://localhost/contact-manager/`.



Apache must honor the included `.htaccess`. This application is

intended for local coursework demonstrations using fictional data.



## MVC structure



| Location | Responsibility |

| --- | --- |

| `index.php` | Front controller and request routing |

| `controllers/` | Contact operations, login and logout |

| `models/` | PDO queries and data validation |

| `views/` | HTML pages with escaped output |

| `core/` | Database connection, sessions and security helpers |

| `database/schema.sql` | Database and table creation |

| `scripts/create_admin.php` | Local administrator setup |



Requests enter through `index.php`. A controller processes the

request, uses a model for database work and renders a view.



## Security list



- Native PDO prepared statements prevent user input from being

&#x20; inserted directly into SQL.

- `htmlspecialchars` escapes displayed values.

- `password_hash` and `password_verify` protect admin passwords.

- Server-side validation checks names, email addresses, phone

&#x20; numbers and contact IDs.

- All contact modifications require an authenticated administrator.

- POST requests require a valid CSRF token.

- GET requests never delete contacts.

- Session protection includes HttpOnly, SameSite, ID regeneration

&#x20; on login and inactivity expiry.

- Five failed login attempts trigger a 60-second account lock.

- A dedicated database account has limited table permissions.

- Internal files are restricted and database errors shown to

&#x20; visitors are generic.

- Local credentials are excluded from Git and must also be

&#x20; excluded manually from the submission ZIP.



## Testing



Manual tests personally performed:



| Date | Tests | Result |

| --- | --- | --- |

| 21 November 2026 | Login, list, add, edit, delete and logout | PASS |

| 21 November 2026 | Logged-out access to the create page | Redirected to login |

| 22 November 2026 | Direct access to database/schema.sql and docs/INTEGRITY.md | Both returned HTTP 403 |



These checks are not a complete security audit.

Automated test instructions and results are in `docs/TESTING.md`.



## Version control and progress



The supplied initial commits were created in one session.

They do not demonstrate the required development over time.

Week-5 progress evidence is unavailable.



Preserve the actual commit dates and authors, and record further

work honestly. The requirement for eight or more meaningful

commits over time remains unverified.



Keep the repository private and give the instructor access.



## Integrity statement



I used ChatGPT/Codex to generate the initial code, documentation

and automated tests. I completed the local setup and personally

performed the manual tests recorded above.



Declaration — sign after reviewing the code:



I submit this project individually. I have reviewed and tested

the submitted code and can explain it. My contribution, test

results and dates are accurate. I have not shared source code

with classmates or used another student's code.



Student: HOUD SAUD ALSHAMMRI  

Student ID: 202206724  

Signature: __________HOUD__________  

Actual date signed: ___________22/11/1026_________



The detailed declaration is in `docs/INTEGRITY.md`.



## References



- [PHP: PDO::prepare](https://www.php.net/manual/en/pdo.prepare.php)

- [PHP: password_hash](https://www.php.net/manual/en/function.password-hash.php)

- [PHP: htmlspecialchars](https://www.php.net/manual/en/function.htmlspecialchars.php)

- [OWASP: CSRF Prevention](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)

- The instructor's Assignment 1 instructions and rubric.

- ChatGPT/Codex assistance, as disclosed above.



## Submission



Submit 

the repository URL and a ZIP containing the project,

SQL script, README and completed integrity declaration.



Include `.htaccess` and `config/database.example.php`.

Exclude `config/database.php`, `.git`, private credentials

and real personal data.

