<?php
class Doctor
{
    public static function all()
    {
        global $conn;
        $stmt = $conn->prepare("SELECT id, name, specialty FROM doctors ORDER BY name");
        $stmt->execute();
        $result = $stmt->get_result();
        $doctors = array();
        while ($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
        $stmt->close();
        return $doctors;
    }

    public static function exists($id)
    {
        global $conn;
        $stmt = $conn->prepare("SELECT id FROM doctors WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $ok = $result->num_rows > 0;
        $stmt->close();
        return $ok;
    }
}
