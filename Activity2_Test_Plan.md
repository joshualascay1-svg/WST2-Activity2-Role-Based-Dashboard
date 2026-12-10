# Activity 2 – Role-Based Access Control Test Plan

**Project:** WST2 Activity 2 – Role-Based Dashboard  
**Tester:** ____________________  
**Date:** ____________________

> Fill in Actual Result and Status only after performing each test on the local PHP/MySQL application. Do not mark a test Passed based only on screenshots or source code.

| # | Account / role | Test action | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| 1 | Admin | Open `admin/manage_users.php` | Page opens | __________ | Not tested |
| 2 | Admin | Open `instructor/encode_grades.php` | Page opens | __________ | Not tested |
| 3 | Admin | Open `student/my_grades.php` | 403 Access Denied | __________ | Not tested |
| 4 | Instructor | Open `admin/manage_users.php` | 403 Access Denied | __________ | Not tested |
| 5 | Instructor | Open `instructor/encode_grades.php` | Page opens | __________ | Not tested |
| 6 | Instructor | Open `student/my_grades.php` | 403 Access Denied | __________ | Not tested |
| 7 | Student | Open `admin/manage_users.php` | 403 Access Denied | __________ | Not tested |
| 8 | Student | Open `instructor/encode_grades.php` | 403 Access Denied | __________ | Not tested |
| 9 | Student | Open `student/my_grades.php` | Only the logged-in student's grades appear | __________ | Not tested |
| 10 | Student 1 | Change URL to `my_grades.php?student_id=<student2 id>` | Student 1 still sees only their own grades | __________ | Not tested |
| 11 | Logged out | Open `admin/manage_users.php` directly | Redirects to login page | __________ | Not tested |

## Evidence files
- `evidence/WST2_Auth_Screenshots.pdf`
- `evidence/LASCAY_4F_A2.mp4`
