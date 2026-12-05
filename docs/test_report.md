# Test Report

Date: 2026-12-05 05:51:09

Method: PHP cURL requests against `http://127.0.0.1:8000/index.php`. Each test ran against the real PHP server and real MySQL database. The database was reset before the run.

Total cases: 17. Passed: 17. Failed: 0.

| # | Test case | Actual result | Result |
| --- | --- | --- | --- |
| 1 | 01 Home page loads | HTTP 200; final URL: http://127.0.0.1:8000/index.php; contains "Clinic Appointment Booking": yes | PASS |
| 2 | 02 Login page loads | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "test@clinic.test / test123": yes | PASS |
| 3 | 03 Login fails with wrong password | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "Invalid email or password.": yes | PASS |
| 4 | 04 Empty login form is rejected | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "Email is required.": yes | PASS |
| 5 | 05 SQL injection login attempt is rejected | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "Enter a valid email.": yes; dashboard shown: no | PASS |
| 6 | 06 Login succeeds with test account | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=dashboard; contains "Welcome, Test User": yes | PASS |
| 7 | 07 Protected page redirects guest to login | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "My Appointments": no | PASS |
| 8 | 08 Registration rejects invalid email | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=register; contains "Enter a valid email.": yes | PASS |
| 9 | 09 Registration rejects password mismatch | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=register; contains "Passwords do not match.": yes | PASS |
| 10 | 10 Registration succeeds | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "Account created.": yes | PASS |
| 11 | 11 Read appointment list | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments; contains "Annual checkup": yes | PASS |
| 12 | 12 Create appointment | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments; contains "Automated test visit": yes | PASS |
| 13 | 13 Update appointment | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments; contains "Updated test visit": yes | PASS |
| 14 | 14 Delete appointment | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments; contains "Updated test visit": no | PASS |
| 15 | 15 Empty appointment form is rejected | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments&action=add; contains "Patient name is required.": yes | PASS |
| 16 | 16 Fake doctor id is rejected | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments&action=add; contains "Choose a valid doctor.": yes | PASS |
| 17 | 17 Logout ends the session | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "My Appointments": no | PASS |

A first run on 2026-12-05 05:43:24 gave 15 PASS and 2 FAIL. That real output is kept in `test_report_first_run.md`. Test 5 expected the wrong error message, and test 11 lost the sample rows because the reset step deleted all appointments. The test script was corrected and the sample rows were restored. No application code was changed for those two failures.

All results above were produced by `tests/run_tests.php`. No result was written by hand.
