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
        }
        if (!validEmail($data['patient_email'])) {
            $errors[] = "Enter a valid patient email.";
        }
        if ($data['appointment_date'] === "") {
            $errors[] = "Appointment date is required.";
        } elseif ($data['appointment_date'] < date("Y-m-d")) {
            $errors[] = "Date cannot be in the past.";
        }
        if ($data['appointment_time'] === "") {
            $errors[] = "Appointment time is required.";
        }
        if ($data['reason'] === "") {
            $errors[] = "Reason is required.";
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
            Appointment::create($_SESSION['user_id'], $data['doctor_id'], $data['patient_name'], $data['patient_email'], $data['appointment_date'], $data['appointment_time'], $data['reason'], $data['status']);
            clearOld();
            setFlash("Appointment added.");
            redirect("index.php?page=appointments");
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
        $parsed = self::validate($_POST);
        $data = $parsed[0];
        $errors = $parsed[1];
        if (empty($errors)) {
            Appointment::update($id, $_SESSION['user_id'], $data['doctor_id'], $data['patient_name'], $data['patient_email'], $data['appointment_date'], $data['appointment_time'], $data['reason'], $data['status']);
            clearOld();
            setFlash("Appointment updated.");
            redirect("index.php?page=appointments");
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
        Appointment::delete($id, $_SESSION['user_id']);
        setFlash("Appointment deleted.");
        redirect("index.php?page=appointments");
    }
}
