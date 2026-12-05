# Test Report - First Run (2026-12-05 05:43:24)

This is the real output of the first execution of `tests/run_tests.php`.
It is kept to show the two failures and what was changed afterwards.

Method: PHP cURL requests against `http://127.0.0.1:8000/index.php` with a real PHP server and a real MySQL database.

Total cases: 17. Passed: 15. Failed: 2.

| # | Test case | Actual result | Result |
| --- | --- | --- | --- |
| 1 | 01 Home page loads | HTTP 200; final URL: http://127.0.0.1:8000/index.php; contains "Clinic Appointment Booking": yes | PASS |
| 2 | 02 Login page loads | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "test@clinic.test / test123": yes | PASS |
| 3 | 03 Login fails with wrong password | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "Invalid email or password.": yes | PASS |
| 4 | 04 Empty login form is rejected | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "Email is required.": yes | PASS |
| 5 | 05 SQL injection login attempt is rejected | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "Invalid email or password.": no | FAIL |
| 6 | 06 Login succeeds with test account | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=dashboard; contains "Welcome, Test User": yes | PASS |
| 7 | 07 Protected page redirects guest to login | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "My Appointments": no | PASS |
| 8 | 08 Registration rejects invalid email | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=register; contains "Enter a valid email.": yes | PASS |
| 9 | 09 Registration rejects password mismatch | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=register; contains "Passwords do not match.": yes | PASS |
| 10 | 10 Registration succeeds | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "Account created.": yes | PASS |
| 11 | 11 Read appointment list | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments; contains "Annual checkup": no | FAIL |
| 12 | 12 Create appointment | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments; contains "Automated test visit": yes | PASS |
| 13 | 13 Update appointment | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments; contains "Updated test visit": yes | PASS |
| 14 | 14 Delete appointment | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments; contains "Updated test visit": no | PASS |
| 15 | 15 Empty appointment form is rejected | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments&action=add; contains "Patient name is required.": yes | PASS |
| 16 | 16 Fake doctor id is rejected | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=appointments&action=add; contains "Choose a valid doctor.": yes | PASS |
| 17 | 17 Logout ends the session | HTTP 200; final URL: http://127.0.0.1:8000/index.php?page=login; contains "My Appointments": no | PASS |

## What caused the two failures

- Test 5: the injection string is not a valid email, so the server returned "Enter a valid email." instead of "Invalid email or password.". The attack was still rejected, but the test expected the wrong message. The test expectation was corrected, not the application code.
- Test 11: the reset step deleted every appointment, including the two sample appointments loaded from `database.sql`. The reset step was changed to delete only rows created by the test run, and the two sample rows were restored.

Both runs are shown. The final report is in `test_report.md`.
