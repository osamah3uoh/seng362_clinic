# Edge Case Report

Date: 2026-12-10 13:29:08

Method: real HTTP requests with PHP cURL against `http://127.0.0.1:8000/index.php` and the real MySQL database. This report checks invalid dates, invalid times, text longer than the database columns, and Arabic text.

Total checks: 10. Passed: 10. Failed: 0.

| # | Check | Actual result | Result |
| --- | --- | --- | --- |
| 1 | Owner login works | HTTP 200 | PASS |
| 2 | Invalid date 2026-13-99 is rejected | HTTP 200, no PHP error: yes, rows saved: 0 | PASS |
| 3 | Non-ISO date 05/12/2026 is rejected | HTTP 200, no PHP error: yes, rows saved: 0 | PASS |
| 4 | Invalid time 99:99 is rejected | HTTP 200, no PHP error: yes, rows saved: 0 | PASS |
| 5 | 300-char patient name is rejected | HTTP 200, no PHP error: yes, rows saved: 0 | PASS |
| 6 | 200-char patient email is rejected | HTTP 200, no PHP error: yes, rows saved: 0 | PASS |
| 7 | 300-char reason is rejected | HTTP 200, no PHP error: yes, rows saved: 0 | PASS |
| 8 | Arabic patient name and reason are saved | HTTP 200, db name: أحمد علي | PASS |
| 9 | 150+ char login email is rejected | HTTP 200, no PHP error: yes | PASS |
| 10 | 100+ char register name is rejected | HTTP 200, no PHP error: yes | PASS |

The first run before the validation fixes showed PHP fatal errors for the invalid date, invalid time and overlong text. After the fixes, every invalid input is rejected with a clear message, no row is saved, and no PHP error is shown.
