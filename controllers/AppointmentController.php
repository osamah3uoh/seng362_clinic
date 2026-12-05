<?php
class AppointmentController
{
    private static function validate($post)
    {
        $errors = array();
        $data = array();
        $data['doctor_id'] = isset($post['doctor_id']) ? (int)$post['doctor_id'] : 0;
        $data['patient_name'] = isset($post['patient_name']) ? trim($post['patient_name']) : "";
        $data['patient_email'] = isset($post['patient_email']) ? trim($post['patient_email']) : "";
        $data['appointment_date'] = isset($post['appointment_date']) ? trim($post['appointment_date']) : "";
        $data['appointment_time'] = isset($post['appointment_time']) ? trim($post['appointment_time']) : "";
        $data['reason'] = isset($post['reason']) ? trim($post['reason']) : "";
        $data['status'] = isset($post['status']) ? trim($post['status']) : "pending";

        if ($data['doctor_id'] <= 0 || !Doctor::exists($data['doctor_id'])) {
            $errors[] = "Choose a valid doctor.";
        }
        if ($data['patient_name'] === "") {
            $errors[] = "Patient name is required.";
        } elseif (tooLong($data['patient_name'], 100)) {
            $errors[] = "Patient name is too long (max 100 characters).";
        }
        if (tooLong($data['patient_email'], 150)) {
            $errors[] = "Patient email is too long (max 150 characters).";
        } elseif (!validEmail($data['patient_email'])) {
            $errors[] = "Enter a valid patient email.";
        }
        if ($data['appointment_date'] === "") {
            $errors[] = "Appointment date is required.";
        } elseif (!validDate($data['appointment_date'])) {
            $errors[] = "Enter a valid date.";
        } elseif ($data['appointment_date'] < date("Y-m-d")) {
            $errors[] = "Date cannot be in the past.";
        }
        if ($data['appointment_time'] === "") {
            $errors[] = "Appointment time is required.";
        } elseif (!validTime($data['appointment_time'])) {
            $errors[] = "Enter a valid time.";
        }
        if ($data['reason'] === "") {
            $errors[] = "Reason is required.";
        } elseif (tooLong($data['reason'], 255)) {
            $errors[] = "Reason is too long (max 255 characters).";
        }
        if (!in_array($data['status'], array("pending", "confirmed", "cancelled"))) {
            $errors[] = "Choose a valid status.";
        }
        return array($data, $errors);
    }

    public static function index()
    {
        requireLogin();
        $appointments = Appointment::allForUser($_SESSION['user_id']);
        $title = "My Appointments";
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/appointments/list.php';
        include __DIR__ . '/../views/footer.php';
    }

    public static function create()
    {
        requireLogin();
        $doctors = Doctor::all();
        $title = "New Appointment";
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/appointments/add.php';
        include __DIR__ . '/../views/footer.php';
    }

    public static function store()
    {
        requireLogin();
        $parsed = self::validate($_POST);
        $data = $parsed[0];
        $errors = $parsed[1];
        if (empty($errors)) {
            $created = Appointment::create($_SESSION['user_id'], $data['doctor_id'], $data['patient_name'], $data['patient_email'], $data['appointment_date'], $data['appointment_time'], $data['reason'], $data['status']);
            if ($created) {
                clearOld();
                setFlash("Appointment added.");
                redirect("index.php?page=appointments");
            }
            $errors[] = "Could not save the appointment. Try again.";
        }
        setErrors($errors);
        setOld($data);
        redirect("index.php?page=appointments&action=add");
    }

    public static function edit()
    {
        requireLogin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $appointment = Appointment::find($id, $_SESSION['user_id']);
        if (!$appointment) {
            setFlash("Appointment not found.", "error");
            redirect("index.php?page=appointments");
        }
        $doctors = Doctor::all();
        $title = "Edit Appointment";
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/appointments/edit.php';
        include __DIR__ . '/../views/footer.php';
    }

    public static function update()
    {
        requireLogin();
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $appointment = Appointment::find($id, $_SESSION['user_id']);
        if (!$appointment) {
            setFlash("Appointment not found.", "error");
            redirect("index.php?page=appointments");
        }
        $parsed = self::validate($_POST);
        $data = $parsed[0];
        $errors = $parsed[1];
        if (empty($errors)) {
            $updated = Appointment::update($id, $_SESSION['user_id'], $data['doctor_id'], $data['patient_name'], $data['patient_email'], $data['appointment_date'], $data['appointment_time'], $data['reason'], $data['status']);
            if ($updated) {
                clearOld();
                setFlash("Appointment updated.");
                redirect("index.php?page=appointments");
            }
            $errors[] = "Could not update the appointment. Try again.";
        }
        setErrors($errors);
        setOld($data);
        redirect("index.php?page=appointments&action=edit&id=" . $id);
    }

    public static function delete()
    {
        requireLogin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $appointment = Appointment::find($id, $_SESSION['user_id']);
        if (!$appointment) {
            setFlash("Appointment not found.", "error");
            redirect("index.php?page=appointments");
        }
        $doctors = Doctor::all();
        $title = "Delete Appointment";
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/appointments/delete.php';
        include __DIR__ . '/../views/footer.php';
    }

    public static function destroy()
    {
        requireLogin();
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $appointment = Appointment::find($id, $_SESSION['user_id']);
        if (!$appointment) {
            setFlash("Appointment not found.", "error");
            redirect("index.php?page=appointments");
        }
        if (Appointment::delete($id, $_SESSION['user_id'])) {
            setFlash("Appointment deleted.");
        } else {
            setFlash("Could not delete the appointment.", "error");
        }
        redirect("index.php?page=appointments");
    }
}
