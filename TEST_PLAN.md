# LearnSpace Manual Test Plan

Run these checks against a clean database imported with `schema.sql` and `seed.sql`. “Expected evidence” is the observation to record during execution; this workspace does not include a running Apache/PHP/MySQL web server, so the results must be filled in on the target XAMPP installation.

| # | Scenario | Steps / input | Expected result and evidence |
|---|---|---|---|
| 1 | Browse courses | Open `public/index.php` without signing in. | Course cards show the three seeded courses and instructor; record the rendered page. |
| 2 | Valid login | Sign in as `admin` / `password`. | Redirects to courses, admin navigation appears, and the session user is shown. |
| 3 | Invalid login | Submit an unknown account or incorrect password. | A generic credential error appears; no session is created. |
| 4 | Register student | Submit a unique username, valid email, and password with 8+ characters. | Redirects to sign-in with one success notice; one student row exists with a password hash (not plaintext). |
| 5 | Registration validation | Submit an invalid email, short username/password, then a duplicate username/email. | Form displays field errors, retains non-password input, and creates no duplicate row. |
| 6 | Create course | As the seeded instructor, create a course with valid title, description, and price. | Course appears once in the catalog and its `instructor_id` is the current instructor. |
| 7 | Course validation | Submit a blank/short title, blank description, or negative price. | Server rejects invalid values, displays field errors, and preserves the entered values. |
| 8 | Update and delete course | Edit the instructor’s own course; then delete it using the confirmation form. | Updated data is visible; deletion removes the course and cascades its lessons/enrolments. |
| 9 | Course ownership | Sign in as another instructor (create one as admin) and try the first instructor’s edit/delete URLs. | Server returns 403; the course remains unchanged. |
| 10 | Lesson CRUD and uniqueness | Add, edit, and delete lessons; submit a second lesson with the same course/order number. | CRUD succeeds; duplicate order is rejected with a field error; course detail shows lessons ordered correctly. |
| 11 | Enrol in a course | Sign in as `sam.student` / `password`, enrol in a course, and submit the enrolment again. | First request creates one enrolment; second request shows duplicate feedback and does not add another row. |
| 12 | Track progress | Update the student’s progress to `72`; then submit `-1`, `101`, or a decimal value. | `72` is saved; invalid values are rejected and do not alter progress. |
| 13 | Enrolment privacy | While signed in as another student, request the first student’s enrolment edit/delete route. | Server returns 403; the other student’s progress and enrolment remain unchanged. |
| 14 | User administration | As admin, create, edit, and delete an unreferenced test user; attempt to delete a user referenced by a course. | CRUD works for the test user; referenced deletion displays a friendly constraint message; admin cannot delete/demote self. |
| 15 | CSRF rejection | Remove or modify the hidden `csrf_token` in any POST form and submit. | Server returns 403 and makes no database change. |
| 16 | XSS output | Put `<script>alert(1)</script>` in a course title/description through a direct POST request. | Validation/output escaping prevents script execution; browser renders text, not executable markup. |
| 17 | Fetch search | Type rapidly in the course search and search for a word with no matches. | Search is debounced, only the matching cards are refreshed, the latest result wins, and an empty state is shown when appropriate. |
| 18 | API error and fallback | Request `?route=api-courses&search=`; submit a query over 100 characters; then disable JavaScript and reload courses. | Valid response is JSON `{data: [...], meta: {count: n}}`; invalid search returns 400 JSON; server-rendered catalog remains usable without JS. |
| 19 | PRG / refresh | Create or update a record successfully, then refresh the redirected page. | Mutation occurs once; a flash message is displayed once and is absent on the next reload. |
| 20 | Foreign-key protection | Try deleting a referenced instructor/student in admin user management. | Database restriction is handled with a friendly message; related records remain intact. |
| 21 | Update personal credentials | As student, instructor, and admin separately, open the profile menu. Change username/email with the correct current password; try a wrong current password, duplicate email, and a new password with mismatched confirmation. Then change the password and sign in again using the new value. | Profile link is available to every signed-in role; valid changes persist without changing the role; incorrect/duplicate/mismatched values show field errors and make no update; the new password works and the old one no longer does. |

## Result record

For each row, record `PASS` or `FAIL`, execution date, tester, and a screenshot or database/API observation in the submission evidence. Do not mark a case passed until it has been run against the configured application.
