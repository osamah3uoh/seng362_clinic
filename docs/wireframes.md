The interface was designed as 1440 x 900 desktop frames and 390 x 844 mobile frames. The editable SVG sources are in docs/wireframes/svg/ and the PNG exports are in docs/wireframes/png/. The SVG files can be imported into Figma, and figma-board.svg places all nine frames on one board.

Design system: Arial 16 px body and 28 px H1 on desktop. Colors: dark header #1F2D3D, white text, blue button #2563A6, light page #F5F7FA, white cards with border #DDE3EA, error text #B3261E. The header and footer appear on every screen.

## 1. Login

![Login screen](wireframes/png/01-login.png)

The card is 640 px wide and centered. The form has email and password fields, a login button and a link to the register page. Client and server validation show an error under the field.

## 2. Register

![Register screen](wireframes/png/02-register.png)

The register card uses the same width and spacing as login. It contains full name, email, password and confirm password. The password helper says at least 6 characters.

## 3. Dashboard

![Dashboard screen](wireframes/png/03-dashboard.png)

The dashboard greets the logged-in user, shows the number of booked appointments and gives two actions: view the list or add a new appointment.

## 4. Appointment list

![Appointment list screen](wireframes/png/04-appointments.png)

Appointments appear in a white table with doctor, specialty, date, time, reason, status and actions. The status column uses a green pill for confirmed and an amber pill for pending. Edit and delete are text links.

## 5. Add appointment

![Add appointment screen](wireframes/png/05-add-appointment.png)

The add form contains patient name, patient email, doctor, date, time, reason and status. Date and time sit side by side. The doctor list comes from the doctors table.

## 6. Edit appointment

![Edit appointment screen](wireframes/png/06-edit-appointment.png)

The edit form uses the same layout as the add form. The fields are filled with the saved values and the button says Update Appointment.

## 7. Delete confirmation

![Delete confirmation screen](wireframes/png/07-delete-appointment.png)

The delete page shows the doctor, date, time and reason before the user confirms. The destructive button is red and the cancel button returns to the list.

## 8. Mobile frames

![Mobile dashboard and appointment list](wireframes/png/08-responsive.png)

Below 700 px the header wraps, buttons stack, cards use smaller padding and the appointment table scrolls sideways. The two mobile frames show the dashboard and the appointment list at 390 x 844.
