DROP DATABASE IF EXISTS clinic_booking;
CREATE DATABASE clinic_booking;
USE clinic_booking;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_id INT NOT NULL,
    patient_name VARCHAR(100) NOT NULL,
    patient_email VARCHAR(150) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id)
);

INSERT INTO users (name, email, password) VALUES
('Test User', 'test@clinic.test', '$2y$10$IEBK8Kl67A/hUWDpsp96RO7UXjp2mEwsIZJn8./YrriISmm8/oTFy');

INSERT INTO doctors (name, specialty) VALUES
('Dr. Ahmed Khan', 'General Practice'),
('Dr. Sara Ali', 'Dentistry'),
('Dr. Mohammed Noor', 'Dermatology'),
('Dr. Layla Hassan', 'Pediatrics');

INSERT INTO appointments (user_id, doctor_id, patient_name, patient_email, appointment_date, appointment_time, reason, status) VALUES
(1, 1, 'Test User', 'test@clinic.test', '2026-12-20', '09:30:00', 'Annual checkup', 'confirmed'),
(1, 2, 'Test User', 'test@clinic.test', '2026-12-22', '14:00:00', 'Tooth pain', 'pending');
