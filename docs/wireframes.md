# Wireframe Descriptions

Use these sketches in Figma. Each screen uses a 1440 x 900 desktop frame and a 390 x 844 mobile frame. Font: Arial 16 px body, 28 px H1. Colors: dark header #1F2D3D, white text, blue button #2563A6, light page #F5F7FA, card white with border #DDE3EA. Put the header and footer on every screen.

## 1. Login

```
+--------------------------------------------------+
| Clinic Booking      Home  Login  Register        |
+--------------------------------------------------+
|                                                  |
|   +------------------------------------------+   |
|   | Login                                    |   |
|   | Email  [____________________]            |   |
|   | Password [__________________]            |   |
|   | [ Log in ]                               |   |
|   | No account? Register here.               |   |
|   | Test account: test@clinic.test / test123 |   |
|   +------------------------------------------+   |
|                                                  |
+--------------------------------------------------+
```

Card is 640 px wide, centered. Error text appears in red under each field.

## 2. Register

```
+--------------------------------------------------+
| Clinic Booking      Home  Login  Register        |
+--------------------------------------------------+
|                                                  |
|   +------------------------------------------+   |
|   | Create Account                           |   |
|   | Full name [________________]             |   |
|   | Email     [________________]             |   |
|   | Password  [________________]             |   |
|   | Confirm   [________________]             |   |
|   | [ Register ]                             |   |
|   | Already have an account? Log in here.    |   |
|   +------------------------------------------+   |
|                                                  |
+--------------------------------------------------+
```

Same card and spacing as login. Password helper text says "at least 6 characters".

## 3. Dashboard

```
+--------------------------------------------------+
| Clinic Booking  Home Dashboard Appointments Add  |
+--------------------------------------------------+
| Welcome, Test User                               |
| You have 2 appointment(s) booked.                |
| [ View Appointments ] [ Add Appointment ]        |
+--------------------------------------------------+
```

Left-aligned content inside the 980 px wrap. Buttons sit in one row and wrap on mobile.

## 4. Appointment list

```
+--------------------------------------------------+
| Clinic Booking  Home Dashboard Appointments Add  |
+--------------------------------------------------+
| My Appointments              [ Add Appointment ] |
| +----------------------------------------------+ |
| | Doctor | Date | Time | Reason | Status |Act|  |
| | Dr...  | .... | .... | ...... | conf.. |E D|  |
| | Dr...  | .... | .... | ...... | pend.. |E D|  |
| +----------------------------------------------+ |
+--------------------------------------------------+
```

Table on a white card with light grey header. On mobile the table scrolls sideways. Actions are text links "Edit" and "Delete".

## 5. Add form

```
+--------------------------------------------------+
| Clinic Booking  Home Dashboard Appointments Add  |
+--------------------------------------------------+
| +------------------------------------------+     |
| | New Appointment                          |     |
| | Patient name [_______________]           |     |
| | Patient email [______________]           |     |
| | Doctor [ Choose a doctor  v ]            |     |
| | Date [yyyy-mm-dd]  Time [hh:mm]          |     |
| | Reason for visit                         |     |
| | [_________________________]              |     |
| | Status [ Pending v ]                     |     |
| | [ Save Appointment ] [ Cancel ]          |     |
| +------------------------------------------+     |
+--------------------------------------------------+
```

Date and time sit side by side in a flex row. The doctor list comes from the doctors table.

## 6. Edit form

Same layout as the add form. H1 is "Edit Appointment". The date, time, reason and status fields are filled with the saved values. The button says "Update Appointment". A hidden id field is not drawn in Figma.

## 7. Delete confirmation

```
+--------------------------------------------------+
| Clinic Booking  Home Dashboard Appointments Add  |
+--------------------------------------------------+
|   +------------------------------------------+   |
|   | Delete Appointment                       |   |
|   | Are you sure you want to delete this?    |   |
|   | Dr. Ahmed Khan - 2026-12-20 at 09:30     |   |
|   | Annual checkup                           |   |
|   | [ Yes, delete ] [ Cancel ]               |   |
|   +------------------------------------------+   |
+--------------------------------------------------+
```

The delete button is red (#B3261E). The cancel button returns to the list.
