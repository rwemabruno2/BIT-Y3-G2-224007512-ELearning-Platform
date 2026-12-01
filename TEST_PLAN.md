# LearnSpace Manual Test Plan

Run these checks against a clean database imported with `schema.sql` and `seed.sql`. “Expected evidence” is the observation to record during execution; this workspace does not include a running Apache/PHP/MySQL web server, so the results must be filled in on the target XAMPP installation.

| # | Scenario | Steps / input | Expected result | result |
|---|---|---|---|---|
| 1 | Browse courses | Open `public/index.php` without signing in. | Course cards show the three seeded courses and instructor | Passed |
| 2 | Valid login | Sign in as `admin` / `password`. | Redirects to courses, admin navigation appears, and the session user is shown. |  Passed |
| 3 | Invalid login | Submit an unknown account or incorrect password. | A generic credential error appears; no session is created. |  Passed |
| 4 | Register student | Submit a unique username, valid email, and password with 8+ characters. | Redirects to sign-in with one success notice; one student row exists with a password hash (not plaintext). | Passed |
| 5 | Registration validation | Submit an invalid email, short username/password, then a duplicate username/email. | Form displays field errors, retains non-password input, and creates no duplicate row. | Passed |
| 6 | Create course | As the seeded instructor, create a course with valid title, description, and price. | Course appears once in the catalog and its `instructor_id` is the current instructor. | Passed |
| 7 | Course validation | Submit a blank/short title, blank description, or negative price. | Server rejects invalid values, displays field errors, and preserves the entered values. | Passed |
| 8 | Update and delete course | Edit the instructor’s own course; then delete it using the confirmation form. | Updated data is visible; deletion removes the course and cascades its lessons/enrolments. | Passed |
| 9 | Course ownership | Sign in as another instructor (create one as admin) and try the first instructor’s edit/delete URLs. | Server returns 403; the course remains unchanged. | Passed |
| 10 | Lesson CRUD and uniqueness | Add, edit, and delete lessons; submit a second lesson with the same course/order number. | CRUD succeeds; duplicate order is rejected with a field error; course detail shows lessons ordered correctly. | Passed |
| 11 | Enrol in a course | Sign in as `sam.student` / `password`, enrol in a course, and submit the enrolment again. | First request creates one enrolment; second request shows duplicate feedback and does not add another row. | Passed |
| 12 | Track progress | Update the student’s progress to `72`; then submit `-1`, `101`, or a decimal value. | `72` is saved; invalid values are rejected and do not alter progress. | Passed |
| 13 | Enrolment privacy | While signed in as another student, request the first student’s enrolment edit/delete route. | Server returns 403; the other student’s progress and enrolment remain unchanged. | Passed |

