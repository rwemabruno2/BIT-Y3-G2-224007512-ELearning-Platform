# LearnSpace — Online E-Learning Platform

A responsive PHP/MySQL application where instructors publish courses and lessons, and students enrol and track their completion. It uses server-rendered pages with an optional Fetch-powered course search.

## Requirements

- XAMPP (Apache, PHP 7.4+ with PDO MySQL, and MySQL/MariaDB), or an equivalent PHP/MySQL setup.
- A modern browser with JavaScript enabled for the enhanced live search. Course browsing and CRUD forms remain server-rendered.

## Setup on XAMPP

1. Copy the project folder to `C:\xampp\htdocs\e_learning`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin or a MySQL client and import `schema.sql`, followed by `seed.sql`.
4. The default local connection values are host `127.0.0.1`, database `e_learning`, username `root`, and an empty password. For another setup, set `ELEARN_DB_HOST`, `ELEARN_DB_NAME`, `ELEARN_DB_USER`, and `ELEARN_DB_PASS` in the Apache/PHP environment before starting Apache.
5. Browse to `http://localhost/e_learning/public/`.

The project intentionally serves `public/` as the web entry point. For deployment, configure the web-server document root to the project's `public` directory and set non-default database credentials. Do not expose `src/`, `config/`, or SQL files through a public web root. Turn off public PHP error display and use protected server logs.

### Seed accounts

All seed accounts use the development-only password `password`:

| Role | Username | Email |
|---|---|---|
| Administrator | `admin` | `admin@learnspace.local` |
| Instructor | `maya.instructor` | `maya@learnspace.local` |
| Student | `sam.student` | `sam@learnspace.local` |

Change these credentials and passwords before any deployment. Passwords are stored with PHP's `password_hash()` and checked with `password_verify()`.

## Routes

Routes use the `route` query parameter through `public/index.php`.

| Route | Access | Purpose |
|---|---|---|
| `?route=courses` | Public | Course catalog; supports `&search=...` |
| `?route=course&id=1` | Public | Course detail and available lessons |
| `?route=course-new` | Instructor, admin | Create course |
| `?route=course-edit&id=1` | Owning instructor, admin | Edit course |
| `?route=course-delete` | POST, owning instructor, admin | Delete course, its lessons and enrolments |
| `?route=lesson-new&course_id=1` | Owning instructor, admin | Create lesson |
| `?route=lesson-edit&id=1` | Owning instructor, admin | Edit lesson |
| `?route=lesson-delete` | POST, owning instructor, admin | Delete lesson |
| `?route=enrolments` | Signed-in user | View own enrolments; admin sees all |
| `?route=enrolment-store` | POST, student | Enrol in a course |
| `?route=enrolment-edit&id=1` | Owner, admin | Update progress (0–100) |
| `?route=enrolment-delete` | POST, owner, admin | Remove enrolment |
| `?route=users` | Admin | Manage users |
| `?route=user-new`, `?route=user-edit&id=1`, `?route=user-delete` | Admin | Create, update, and delete users |
| `?route=register`, `?route=login`, `?route=logout` | Public / signed-in | Student registration and session access |
| `?route=profile` | Signed-in user | Update your own username/email or password after confirming your current password |
| `?route=api-courses&search=...` | Public, GET | JSON course search |

The JSON endpoint returns `{"data":[...],"meta":{"count":N}}`; a search longer than 100 characters returns HTTP 400 and a JSON `message`. Unhandled API errors return a generic JSON message with HTTP 500.

## Database design

`schema.sql` defines four normalized entities:

- `users`: unique username and email; password hash and constrained role.
- `courses`: instructor FK to `users`; course title, description, price.
- `lessons`: course FK; content and an order number unique within its course.
- `enrolments`: course and student FKs; unique course/student pair; enrollment date and progress.

Each table has a single-column primary key. User deletion is restricted while referenced by a course or enrolment. Course deletion cascades to its lessons and enrolments. The design keeps user, course, lesson, and enrolment facts in their own tables, avoiding duplicated user/course descriptions and transitive dependencies.

## Application structure

- `public/index.php`: session setup and front-controller route table.
- `public/assets/`: responsive CSS and JavaScript for native form validation, confirmations, and debounced Fetch search. Search results are added with safe DOM `textContent`.
- `src/Controllers/`: request orchestration, access control, validation flow, redirects, and JSON response.
- `src/Models/`: PDO prepared queries and CRUD persistence.
- `src/Services/Validator.php`: server-side rules.
- `src/Support/`: database connection, escaping, session, CSRF, routing, and view helpers.
- `src/Views/`: server-rendered templates; dynamic output is escaped using `htmlspecialchars()`.
- `config/config.php`: local environment-based DB defaults.
- `schema.sql`, `seed.sql`: database setup and development sample records.

## Security and behavior

- All form mutations use POST and validate a session-bound CSRF token.
- Server-side validation is authoritative; HTML constraints are progressive enhancement.
- SQL values use PDO prepared statements. User-supplied output is escaped in HTML; Fetch results use DOM text nodes.
- Passwords use `password_hash()` / `password_verify()`. Successful login regenerates the session ID; session cookies are HttpOnly and SameSite=Lax, and Secure when HTTPS is active.
- The profile menu lets every signed-in role change their own username/email and optionally password. Current-password verification and CSRF validation are required; role changes remain admin-only.
- Controllers enforce role and record ownership. Admin-only user management; instructors manage only their courses; students manage only their enrolments and progress.
- Post/Redirect/Get and one-time session flash messages are used after successful mutations. Database constraint failures on user/course deletion are reported without displaying SQL details.

## Validation and evidence

See [TEST_PLAN.md](./TEST_PLAN.md) for 20 happy-path, failure-path, boundary, API, authorization, CSRF, and XSS manual cases.

Verification performed during implementation:

| Check | Result |
|---|---|
| PHP 8.2 syntax lint over all project `.php` files | Passed |
| Focused valid/invalid server-side validator checks | Passed |
| Profile form/menu render and optional/invalid new-password validation | Passed |
| Seed `password` hash checked with PHP `password_verify()` | Passed |
| Local HTTP smoke checks for login/register pages, CSS/JS assets, and unknown route 404 | Passed |
| POST without CSRF token and GET to POST-only logout | Returned 403 and 405 respectively |
| Mobile login page at 390px viewport | No horizontal overflow; browser page-error count 0 |
| Database-backed CRUD and the 20 manual test cases | Not run: the available MySQL80 service rejected root access without a password. Configure the target XAMPP database, then execute the test plan and record actual evidence. |

## Code and learning scope

Implementation patterns follow the supplied `knowledge/file1.md`–`knowledge/file10.md` notes: semantic HTML, responsive CSS Grid/Flexbox, DOM events, server-side PHP validation, sessions, PDO prepared statements, 3NF relational tables, MVC/front-controller organization, Fetch/JSON, CSRF, output escaping, and PRG.
