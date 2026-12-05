# Extended Audit Report - First Run (2026-12-05 05:54:50)

This is the real output of the first execution of `tests/audit.php`. It is kept to show the three failures and what was fixed afterwards.

Total checks: 28. Passed: 25. Failed: 3.

| # | Check | Actual result | Result |
| --- | --- | --- | --- |
| 1 | Static CSS loads | HTTP 200 style.css?, bytes 4103 | PASS |
| 2 | Static JavaScript loads | HTTP 200 validation.js?, bytes 5104 | PASS |
| 3 | Unknown page returns 404 view | HTTP 404 index.php?page=doesnotexist | PASS |
| 4 | Owner login works | HTTP 200 index.php?page=dashboard | PASS |
| 5 | Dashboard is protected and loads | HTTP 200 index.php?page=dashboard | PASS |
| 6 | Appointment list loads for owner | HTTP 200 index.php?page=appointments | PASS |
| 7 | Add form loads with four doctors | HTTP 200 index.php?page=appointments&action=add, option tags: 8 | PASS |
| 8 | Edit form loads saved values | HTTP 200 index.php?page=appointments&action=edit&id=4 | PASS |
| 9 | Delete confirmation loads saved values | HTTP 200 index.php?page=appointments&action=delete&id=4 | PASS |
| 10 | Edit missing id shows error | HTTP 200 index.php?page=appointments | PASS |
| 11 | Delete missing id shows error | HTTP 200 index.php?page=appointments | PASS |
| 12 | Create normal appointment | HTTP 200 index.php?page=appointments | PASS |
| 13 | Stored XSS is escaped on output | escaped: yes, raw script: no | PASS |
| 14 | SQL injection in reason is stored as text and table survives | table exists: yes, literal text shown: yes | PASS |
| 15 | Past date is rejected | HTTP 200 index.php?page=appointments&action=add | PASS |
| 16 | Invalid status is rejected | HTTP 200 index.php?page=appointments&action=add | PASS |
| 17 | Fake doctor id is rejected | HTTP 200 index.php?page=appointments&action=add | PASS |
| 18 | Old form values are cleared after leaving the form | value="Stale Check" present: yes | FAIL |
| 19 | Second user login works | HTTP 200 index.php?page=dashboard | PASS |
| 20 | Second user cannot open owner edit form | HTTP 200 index.php?page=appointments | PASS |
| 21 | Second user cannot change owner appointment | reason before: "Annual checkup", after: "Annual checkup" | PASS |
| 22 | Update missing appointment shows error, not success | HTTP 200 index.php?page=appointments, says updated: yes | FAIL |
| 23 | Second user cannot delete owner appointment | row still exists: yes | PASS |
| 24 | Delete missing appointment shows error, not success | HTTP 200 index.php?page=appointments, says deleted: yes | FAIL |
| 25 | GET request cannot delete an appointment | row still exists: yes | PASS |
| 26 | Duplicate email registration is rejected | HTTP 200 index.php?page=register | PASS |
| 27 | Short password registration is rejected | HTTP 200 index.php?page=register | PASS |
| 28 | Logout destroys the session | HTTP 200 index.php?page=login then HTTP 200 index.php?page=login | PASS |

## What was fixed

- Stale form values stayed in the session after leaving a form. `clearOld()` now runs at the end of the login, register, add and edit views.
- `AppointmentController::update()` and `destroy()` did not check ownership before running. They now call `Appointment::find()` first and show "Appointment not found." when the row is missing or belongs to another user.
- `Doctor::all()` used `$conn->query()`. It now uses a prepared statement, so every query in the app is prepared.
