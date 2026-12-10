# WST2 Activity 2 – Role-Based Dashboard

PHP/MySQL project for WST2 Authentication, Authorization & Access Control.

## Requirements
- PHP 8+ with MySQLi
- MySQL or MariaDB (XAMPP/Laragon)
- VS Code or another editor

## Local setup (XAMPP)
1. Copy this folder into `C:\xampp\htdocs\wst2_auth`.
2. Start Apache and MySQL.
3. In phpMyAdmin, create/use database `wst2_auth`.
4. Run `database/01_users_table.sql`, then `database/02_grades_table.sql`.
5. Check `config/db.php` for local DB credentials and `BASE_URL`.
6. Open `http://localhost/wst2_auth/register.php` and register: `admin1`, `instructor1`, `student1`, `student2`.
7. In phpMyAdmin run:
   ```sql
   UPDATE users SET role='admin' WHERE username='admin1';
   UPDATE users SET role='instructor' WHERE username='instructor1';
   ```
   Keep both student accounts as `student`.
8. Log in as `instructor1`, open Encode Grades, and add grades for both students.

## Access matrix
| Page | Admin | Instructor | Student |
|---|---|---|---|
| `admin/manage_users.php` | Allow | 403 | 403 |
| `instructor/encode_grades.php` | Allow | Allow | 403 |
| `student/my_grades.php` | 403 | 403 | Own grades only |

The server enforces permissions with `require_role()`. Hiding menu links is only for usability. Student grade lookup uses `$_SESSION['user_id']`, never a URL parameter.

## Activity 2 test plan
1. Admin → `admin/manage_users.php` → Page opens.
2. Admin → `instructor/encode_grades.php` → Page opens.
3. Admin → `student/my_grades.php` → 403 page.
4. Instructor → `admin/manage_users.php` → 403 page.
5. Instructor → `instructor/encode_grades.php` → Page opens.
6. Instructor → `student/my_grades.php` → 403 page.
7. Student → `admin/manage_users.php` → 403 page.
8. Student → `instructor/encode_grades.php` → 403 page.
9. Student → `student/my_grades.php` → Own grades only.
10. Log in as student1, then try `student/my_grades.php?student_id=<student2 id>` → Still student1's grades.
11. Log out, then open `admin/manage_users.php` → Redirect to login page.

Record the actual result only after performing each test locally.

## GitHub
Create a repository named `WST2-Activity2-Role-Based-Dashboard` and push/upload this project folder. Do not commit real credentials or database dumps containing personal data.

## Submission
The handout requires a 1–2 minute screen recording covering each role, forbidden pages, Test 10 and Test 11, plus updated source code (ZIP or GitHub link) unless the instructor says the recording is enough.
