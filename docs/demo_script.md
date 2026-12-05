# 10-Minute Demo Script

Open the app at `http://localhost/seng362_clinic/public/index.php` on XAMPP (or `http://127.0.0.1:8000/index.php` with the PHP server).

| Time | What to show | What to say |
| --- | --- | --- |
| 0:00-0:45 | Home page and folder tree | "This is a clinic appointment booking app. The folders are config, models, views, controllers and public. `public/index.php` is the only entry point." |
| 0:45-1:45 | Register a new account | "The form checks name, email and password in JavaScript. The controller checks them again on the server. The password is saved as a hash." |
| 1:45-2:30 | Log in with test@clinic.test / test123 | "Login reads the user by email with a prepared statement and verifies the hash. A session and a new session id are created." |
| 2:30-3:15 | Dashboard | "Only logged-in users can see this page. The number of appointments comes from the model." |
| 3:15-4:30 | Appointment list | "These rows belong to the logged-in user. The doctor name comes from the doctors table with a JOIN." |
| 4:30-5:45 | Add appointment | "I choose a doctor, date, time and reason. Empty fields are blocked by JavaScript and again by the controller." |
| 5:45-7:00 | Edit appointment | "I change the reason and status. The UPDATE statement also checks user_id, so I cannot touch another user's row." |
| 7:00-8:00 | Delete confirmation | "Delete uses a confirmation page and a POST request. DELETE also checks user_id." |
| 8:00-8:45 | Logout, then try to open the list | "Logout clears the session. A guest who opens the list is sent to the login page." |
| 8:45-9:30 | Show `tests/run_tests.php` and the report | "I ran 17 real HTTP tests. The first run had 2 failures, which I recorded. After fixes all 17 pass. Lighthouse went from 94/96/90 to 100/100/100 for accessibility, best practices and SEO." |
| 9:30-10:00 | Show README and database.sql | "The README has the setup steps and the test account. The SQL file creates the three tables and sample data." |

## Likely instructor questions and short answers

1. Q: Why did you use MVC? A: It separates the page, the logic and the database code. I can change a view without touching a query.
2. Q: How does the router work? A: `index.php` reads `page` and `action` from the URL and calls one controller method. POST requests call the store, update or destroy methods.
3. Q: How are passwords stored? A: With `password_hash()` and checked with `password_verify()`. Plain text is never saved.
4. Q: What is a prepared statement? A: The SQL text and the values are sent separately. The database treats values as data, not as SQL. This stops SQL injection.
5. Q: How do you protect a page? A: `requireLogin()` checks the session and redirects a guest to `index.php?page=login`.
6. Q: How do you stop a user from editing another user's appointment? A: The SELECT, UPDATE and DELETE statements all include `user_id = $_SESSION['user_id']`.
7. Q: Where is validation done? A: In `public/js/validation.js` for the browser and in the controllers for the server. Server checks always run.
8. Q: What is the second table for? A: `doctors` holds doctor names and specialties. Appointments store `doctor_id` as a foreign key. The add and edit forms show a dropdown from that table.
9. Q: What if two users register the same email? A: The email column is UNIQUE and the controller also checks with `findByEmail()` before inserting.
10. Q: Why does delete use POST? A: A GET link can be opened by accident or by a crawler. POST plus a confirmation page is safer.
11. Q: How did you test the app? A: A PHP cURL script sent real requests with cookies. It covered login, registration, CRUD, protection, injection and empty forms.
12. Q: What did Lighthouse show? A: Before changes: 100 / 94 / 96 / 90. After adding a description, better contrast and an icon link: 100 / 100 / 100 / 100. Performance was already 100.
13. Q: How do you run it on XAMPP? A: Copy the folder into `htdocs`, import `database.sql` in phpMyAdmin, then open `http://localhost/seng362_clinic/public/index.php`.
14. Q: What is `session_regenerate_id()` for? A: It changes the session id after login so an old id cannot be reused.
15. Q: What would you add next? A: Email confirmation, a calendar view and a cancel button with a reason.
