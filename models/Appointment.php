<?php
class Appointment
{
    public static function allForUser($userId)
    {
        global $conn;
        $sql = "SELECT a.*, d.name AS doctor_name, d.specialty FROM appointments a
                JOIN doctors d ON a.doctor_id = d.id
                WHERE a.user_id = ? ORDER BY a.appointment_date, a.appointment_time";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = array();
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();
        return $rows;
    }

    public static function find($id, $userId)
    {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ? AND user_id = ? LIMIT 1");
        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public static function create($userId, $doctorId, $patientName, $patientEmail, $date, $time, $reason, $status)
    {
        global $conn;
        $sql = "INSERT INTO appointments (user_id, doctor_id, patient_name, patient_email,
                appointment_date, appointment_time, reason, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissssss", $userId, $doctorId, $patientName, $patientEmail, $date, $time, $reason, $status);
        $ok = $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $ok ? $id : false;
    }

    public static function update($id, $userId, $doctorId, $patientName, $patientEmail, $date, $time, $reason, $status)
    {
        global $conn;
        $sql = "UPDATE appointments SET doctor_id = ?, patient_name = ?, patient_email = ?,
                appointment_date = ?, appointment_time = ?, reason = ?, status = ?
                WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssssii", $doctorId, $patientName, $patientEmail, $date, $time, $reason, $status, $id, $userId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public static function delete($id, $userId)
    {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $userId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public static function countForUser($userId)
    {
        global $conn;
        $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['total'];
    }
}
