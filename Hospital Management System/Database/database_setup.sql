-- Hospital Management System Database

-- Create Database
CREATE DATABASE IF NOT EXISTS hospital_management;
USE hospital_management;

-- Patients Table
CREATE TABLE IF NOT EXISTS patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    address VARCHAR(255),
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    blood_type VARCHAR(5),
    medical_history LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Doctors Table
CREATE TABLE IF NOT EXISTS doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    specialization VARCHAR(100),
    qualification VARCHAR(255),
    experience INT,
    license_number VARCHAR(50),
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    notes LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- Prescriptions Table
CREATE TABLE IF NOT EXISTS prescriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_id INT,
    medicine_name VARCHAR(100) NOT NULL,
    dosage VARCHAR(100),
    frequency VARCHAR(100),
    duration VARCHAR(100),
    instructions LONGTEXT,
    status ENUM('Active', 'Completed', 'Cancelled') DEFAULT 'Active',
    prescription_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
);

-- Billing Table
CREATE TABLE IF NOT EXISTS billing (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    appointment_id INT,
    description VARCHAR(255),
    amount DECIMAL(10, 2),
    payment_status ENUM('Pending', 'Paid', 'Partially Paid') DEFAULT 'Pending',
    payment_method VARCHAR(100),
    payment_date DATE,
    bill_date DATE,
    notes LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
);

-- Create Indexes for better performance
CREATE INDEX idx_patient_email ON patients(email);
CREATE INDEX idx_doctor_email ON doctors(email);
CREATE INDEX idx_appointment_patient ON appointments(patient_id);
CREATE INDEX idx_appointment_doctor ON appointments(doctor_id);
CREATE INDEX idx_prescription_patient ON prescriptions(patient_id);
CREATE INDEX idx_billing_patient ON billing(patient_id);

-- Activity Log Table
CREATE TABLE IF NOT EXISTS activity_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    action VARCHAR(50),
    table_name VARCHAR(50),
    record_id INT,
    record_name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Stored Procedure: Add Patient
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS AddPatient(
    IN p_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_phone VARCHAR(20),
    IN p_gender ENUM('Male', 'Female', 'Other'),
    IN p_blood_type VARCHAR(5),
    IN p_address VARCHAR(255),
    IN p_dob DATE,
    IN p_medical_history LONGTEXT
)
BEGIN
    INSERT INTO patients (name, email, phone, gender, blood_type, address, date_of_birth, medical_history)
    VALUES (p_name, p_email, p_phone, p_gender, p_blood_type, p_address, p_dob, p_medical_history);
END //
DELIMITER ;

-- Stored Procedure: Update Patient
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS UpdatePatient(
    IN p_id INT,
    IN p_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_phone VARCHAR(20),
    IN p_gender ENUM('Male', 'Female', 'Other'),
    IN p_blood_type VARCHAR(5),
    IN p_address VARCHAR(255),
    IN p_dob DATE,
    IN p_medical_history LONGTEXT
)
BEGIN
    UPDATE patients 
    SET name = p_name, 
        email = p_email, 
        phone = p_phone, 
        gender = p_gender, 
        blood_type = p_blood_type, 
        address = p_address, 
        date_of_birth = p_dob, 
        medical_history = p_medical_history
    WHERE id = p_id;
END //
DELIMITER ;

-- Stored Procedure: Delete Patient
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS DeletePatient(IN p_id INT)
BEGIN
    DELETE FROM patients WHERE id = p_id;
END //
DELIMITER ;

-- Trigger: Log Patient Insert
DELIMITER //
CREATE TRIGGER IF NOT EXISTS patient_insert_log
AFTER INSERT ON patients
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('INSERT', 'patients', NEW.id, NEW.name, NOW());
END //
DELIMITER ;

-- Trigger: Log Patient Update
DELIMITER //
CREATE TRIGGER IF NOT EXISTS patient_update_log
AFTER UPDATE ON patients
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('UPDATE', 'patients', NEW.id, NEW.name, NOW());
END //
DELIMITER ;

-- Trigger: Log Patient Delete
DELIMITER //
CREATE TRIGGER IF NOT EXISTS patient_delete_log
AFTER DELETE ON patients
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('DELETE', 'patients', OLD.id, OLD.name, NOW());
END //
DELIMITER ;

-- ===== DOCTORS PROCEDURES & TRIGGERS =====

-- Stored Procedure: Add Doctor
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS AddDoctor(
    IN p_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_phone VARCHAR(20),
    IN p_specialization VARCHAR(100),
    IN p_qualification VARCHAR(255),
    IN p_experience INT,
    IN p_license_number VARCHAR(50),
    IN p_status ENUM('Active', 'Inactive')
)
BEGIN
    INSERT INTO doctors (name, email, phone, specialization, qualification, experience, license_number, status)
    VALUES (p_name, p_email, p_phone, p_specialization, p_qualification, p_experience, p_license_number, p_status);
END //
DELIMITER ;

-- Stored Procedure: Update Doctor
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS UpdateDoctor(
    IN p_id INT,
    IN p_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_phone VARCHAR(20),
    IN p_specialization VARCHAR(100),
    IN p_qualification VARCHAR(255),
    IN p_experience INT,
    IN p_license_number VARCHAR(50),
    IN p_status ENUM('Active', 'Inactive')
)
BEGIN
    UPDATE doctors 
    SET name = p_name, 
        email = p_email, 
        phone = p_phone, 
        specialization = p_specialization, 
        qualification = p_qualification, 
        experience = p_experience, 
        license_number = p_license_number,
        status = p_status
    WHERE id = p_id;
END //
DELIMITER ;

-- Stored Procedure: Delete Doctor
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS DeleteDoctor(IN p_id INT)
BEGIN
    DELETE FROM doctors WHERE id = p_id;
END //
DELIMITER ;

-- Trigger: Log Doctor Insert
DELIMITER //
CREATE TRIGGER IF NOT EXISTS doctor_insert_log
AFTER INSERT ON doctors
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('INSERT', 'doctors', NEW.id, NEW.name, NOW());
END //
DELIMITER ;

-- Trigger: Log Doctor Update
DELIMITER //
CREATE TRIGGER IF NOT EXISTS doctor_update_log
AFTER UPDATE ON doctors
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('UPDATE', 'doctors', NEW.id, NEW.name, NOW());
END //
DELIMITER ;

-- Trigger: Log Doctor Delete
DELIMITER //
CREATE TRIGGER IF NOT EXISTS doctor_delete_log
AFTER DELETE ON doctors
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('DELETE', 'doctors', OLD.id, OLD.name, NOW());
END //
DELIMITER ;

-- ===== APPOINTMENTS PROCEDURES & TRIGGERS =====

-- Stored Procedure: Add Appointment
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS AddAppointment(
    IN p_patient_id INT,
    IN p_doctor_id INT,
    IN p_appointment_date DATE,
    IN p_appointment_time TIME,
    IN p_status ENUM('Scheduled', 'Completed', 'Cancelled'),
    IN p_notes LONGTEXT
)
BEGIN
    INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, notes)
    VALUES (p_patient_id, p_doctor_id, p_appointment_date, p_appointment_time, p_status, p_notes);
END //
DELIMITER ;

-- Stored Procedure: Update Appointment
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS UpdateAppointment(
    IN p_id INT,
    IN p_patient_id INT,
    IN p_doctor_id INT,
    IN p_appointment_date DATE,
    IN p_appointment_time TIME,
    IN p_status ENUM('Scheduled', 'Completed', 'Cancelled'),
    IN p_notes LONGTEXT
)
BEGIN
    UPDATE appointments 
    SET patient_id = p_patient_id, 
        doctor_id = p_doctor_id, 
        appointment_date = p_appointment_date, 
        appointment_time = p_appointment_time, 
        status = p_status,
        notes = p_notes
    WHERE id = p_id;
END //
DELIMITER ;

-- Stored Procedure: Delete Appointment
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS DeleteAppointment(IN p_id INT)
BEGIN
    DELETE FROM appointments WHERE id = p_id;
END //
DELIMITER ;

-- Trigger: Log Appointment Insert
DELIMITER //
CREATE TRIGGER IF NOT EXISTS appointment_insert_log
AFTER INSERT ON appointments
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('INSERT', 'appointments', NEW.id, CONCAT('Apt-', NEW.id), NOW());
END //
DELIMITER ;

-- Trigger: Log Appointment Update
DELIMITER //
CREATE TRIGGER IF NOT EXISTS appointment_update_log
AFTER UPDATE ON appointments
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('UPDATE', 'appointments', NEW.id, CONCAT('Apt-', NEW.id), NOW());
END //
DELIMITER ;

-- Trigger: Log Appointment Delete
DELIMITER //
CREATE TRIGGER IF NOT EXISTS appointment_delete_log
AFTER DELETE ON appointments
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('DELETE', 'appointments', OLD.id, CONCAT('Apt-', OLD.id), NOW());
END //
DELIMITER ;

-- ===== PRESCRIPTIONS PROCEDURES & TRIGGERS =====

-- Stored Procedure: Add Prescription
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS AddPrescription(
    IN p_patient_id INT,
    IN p_doctor_id INT,
    IN p_appointment_id INT,
    IN p_medicine_name VARCHAR(100),
    IN p_dosage VARCHAR(100),
    IN p_frequency VARCHAR(100),
    IN p_duration VARCHAR(100),
    IN p_instructions LONGTEXT,
    IN p_status ENUM('Active', 'Completed', 'Cancelled'),
    IN p_prescription_date DATE
)
BEGIN
    INSERT INTO prescriptions (patient_id, doctor_id, appointment_id, medicine_name, dosage, frequency, duration, instructions, status, prescription_date)
    VALUES (p_patient_id, p_doctor_id, p_appointment_id, p_medicine_name, p_dosage, p_frequency, p_duration, p_instructions, p_status, p_prescription_date);
END //
DELIMITER ;

-- Stored Procedure: Update Prescription
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS UpdatePrescription(
    IN p_id INT,
    IN p_patient_id INT,
    IN p_doctor_id INT,
    IN p_appointment_id INT,
    IN p_medicine_name VARCHAR(100),
    IN p_dosage VARCHAR(100),
    IN p_frequency VARCHAR(100),
    IN p_duration VARCHAR(100),
    IN p_instructions LONGTEXT,
    IN p_status ENUM('Active', 'Completed', 'Cancelled'),
    IN p_prescription_date DATE
)
BEGIN
    UPDATE prescriptions 
    SET patient_id = p_patient_id, 
        doctor_id = p_doctor_id, 
        appointment_id = p_appointment_id,
        medicine_name = p_medicine_name,
        dosage = p_dosage,
        frequency = p_frequency,
        duration = p_duration,
        instructions = p_instructions,
        status = p_status,
        prescription_date = p_prescription_date
    WHERE id = p_id;
END //
DELIMITER ;

-- Stored Procedure: Delete Prescription
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS DeletePrescription(IN p_id INT)
BEGIN
    DELETE FROM prescriptions WHERE id = p_id;
END //
DELIMITER ;

-- Trigger: Log Prescription Insert
DELIMITER //
CREATE TRIGGER IF NOT EXISTS prescription_insert_log
AFTER INSERT ON prescriptions
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('INSERT', 'prescriptions', NEW.id, NEW.medicine_name, NOW());
END //
DELIMITER ;

-- Trigger: Log Prescription Update
DELIMITER //
CREATE TRIGGER IF NOT EXISTS prescription_update_log
AFTER UPDATE ON prescriptions
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('UPDATE', 'prescriptions', NEW.id, NEW.medicine_name, NOW());
END //
DELIMITER ;

-- Trigger: Log Prescription Delete
DELIMITER //
CREATE TRIGGER IF NOT EXISTS prescription_delete_log
AFTER DELETE ON prescriptions
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('DELETE', 'prescriptions', OLD.id, OLD.medicine_name, NOW());
END //
DELIMITER ;

-- ===== BILLING PROCEDURES & TRIGGERS =====

-- Stored Procedure: Add Billing
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS AddBilling(
    IN p_patient_id INT,
    IN p_appointment_id INT,
    IN p_description VARCHAR(255),
    IN p_amount DECIMAL(10, 2),
    IN p_payment_status ENUM('Pending', 'Paid', 'Partially Paid'),
    IN p_payment_method VARCHAR(100),
    IN p_payment_date DATE,
    IN p_bill_date DATE,
    IN p_notes LONGTEXT
)
BEGIN
    INSERT INTO billing (patient_id, appointment_id, description, amount, payment_status, payment_method, payment_date, bill_date, notes)
    VALUES (p_patient_id, p_appointment_id, p_description, p_amount, p_payment_status, p_payment_method, p_payment_date, p_bill_date, p_notes);
END //
DELIMITER ;

-- Stored Procedure: Update Billing
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS UpdateBilling(
    IN p_id INT,
    IN p_patient_id INT,
    IN p_appointment_id INT,
    IN p_description VARCHAR(255),
    IN p_amount DECIMAL(10, 2),
    IN p_payment_status ENUM('Pending', 'Paid', 'Partially Paid'),
    IN p_payment_method VARCHAR(100),
    IN p_payment_date DATE,
    IN p_bill_date DATE,
    IN p_notes LONGTEXT
)
BEGIN
    UPDATE billing 
    SET patient_id = p_patient_id, 
        appointment_id = p_appointment_id,
        description = p_description,
        amount = p_amount,
        payment_status = p_payment_status,
        payment_method = p_payment_method,
        payment_date = p_payment_date,
        bill_date = p_bill_date,
        notes = p_notes
    WHERE id = p_id;
END //
DELIMITER ;

-- Stored Procedure: Delete Billing
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS DeleteBilling(IN p_id INT)
BEGIN
    DELETE FROM billing WHERE id = p_id;
END //
DELIMITER ;

-- Trigger: Log Billing Insert
DELIMITER //
CREATE TRIGGER IF NOT EXISTS billing_insert_log
AFTER INSERT ON billing
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('INSERT', 'billing', NEW.id, CONCAT('Bill-', NEW.id), NOW());
END //
DELIMITER ;

-- Trigger: Log Billing Update
DELIMITER //
CREATE TRIGGER IF NOT EXISTS billing_update_log
AFTER UPDATE ON billing
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('UPDATE', 'billing', NEW.id, CONCAT('Bill-', NEW.id), NOW());
END //
DELIMITER ;

-- Trigger: Log Billing Delete
DELIMITER //
CREATE TRIGGER IF NOT EXISTS billing_delete_log
AFTER DELETE ON billing
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (action, table_name, record_id, record_name, created_at)
    VALUES ('DELETE', 'billing', OLD.id, CONCAT('Bill-', OLD.id), NOW());
END //
DELIMITER ;

-- ===== BACKUP VIEWS =====

-- Create Backup View: Patients
CREATE OR REPLACE VIEW backup_patients AS
SELECT * FROM patients;

-- Create Backup View: Doctors
CREATE OR REPLACE VIEW backup_doctors AS
SELECT * FROM doctors;

-- Create Backup View: Appointments
CREATE OR REPLACE VIEW backup_appointments AS
SELECT * FROM appointments;

-- Create Backup View: Prescriptions
CREATE OR REPLACE VIEW backup_prescriptions AS
SELECT * FROM prescriptions;

-- Create Backup View: Billing
CREATE OR REPLACE VIEW backup_billing AS
SELECT * FROM billing;

-- ===== SAMPLE DATA =====

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- ===== INSERT PATIENTS =====
INSERT INTO patients (name, email, phone, address, date_of_birth, gender, blood_type, medical_history) VALUES
('Ahmed Hassan', 'ahmed.hassan@email.com', '01712345678', '123 Main Street, Dhaka', '1985-05-15', 'Male', 'O+', 'Diabetes, Hypertension'),
('Fatima Khan', 'fatima.khan@email.com', '01798765432', '456 Park Avenue, Chittagong', '1990-08-22', 'Female', 'B+', 'Asthma'),
('Mohammad Ali', 'mohammad.ali@email.com', '01645678901', '789 Beach Road, Sylhet', '1975-03-10', 'Male', 'A+', 'Heart condition'),
('Ayesha Rahman', 'ayesha.rahman@email.com', '01534567890', '321 Hill Street, Rajshahi', '1988-11-30', 'Female', 'AB-', 'Thyroid'),
('Karim Sheikh', 'karim.sheikh@email.com', '01856789012', '654 Valley Lane, Khulna', '1992-07-18', 'Male', 'B-', 'Anxiety disorder'),
('Nadia Ahmed', 'nadia.ahmed@email.com', '01767890123', '987 Garden Path, Barisal', '1995-02-14', 'Female', 'O-', 'Migraines'),
('Hassan Malik', 'hassan.malik@email.com', '01645123456', '147 River Road, Mymensingh', '1980-09-25', 'Male', 'A-', 'Arthritis'),
('Zainab Ali', 'zainab.ali@email.com', '01912345678', '258 Forest Lane, Rangpur', '1993-12-05', 'Female', 'AB+', 'No known conditions');

-- ===== INSERT DOCTORS =====
INSERT INTO doctors (name, email, phone, specialization, qualification, experience, license_number, status) VALUES
('Dr. Rajib Kumar', 'rajib.kumar@hospital.com', '01712000001', 'Cardiologist', 'MBBS, MD (Cardiology)', 15, 'LIC-2008-001', 'Active'),
('Dr. Priya Sharma', 'priya.sharma@hospital.com', '01712000002', 'Neurologist', 'MBBS, MD (Neurology)', 12, 'LIC-2011-002', 'Active'),
('Dr. Iqbal Hossain', 'iqbal.hossain@hospital.com', '01712000003', 'Orthopedist', 'MBBS, MS (Orthopedics)', 18, 'LIC-2006-003', 'Active'),
('Dr. Mina Roy', 'mina.roy@hospital.com', '01712000004', 'General Practitioner', 'MBBS', 8, 'LIC-2016-004', 'Active'),
('Dr. Arjun Dutta', 'arjun.dutta@hospital.com', '01712000005', 'Pulmonologist', 'MBBS, MD (Respiratory)', 14, 'LIC-2010-005', 'Active'),
('Dr. Sonali Gupta', 'sonali.gupta@hospital.com', '01712000006', 'Dermatologist', 'MBBS, MD (Dermatology)', 10, 'LIC-2014-006', 'Active'),
('Dr. Ravi Singh', 'ravi.singh@hospital.com', '01712000007', 'Gastroenterologist', 'MBBS, MD (Gastroenterology)', 16, 'LIC-2008-007', 'Active'),
('Dr. Neha Patel', 'neha.patel@hospital.com', '01712000008', 'Pediatrician', 'MBBS, MD (Pediatrics)', 11, 'LIC-2013-008', 'Active');

-- ===== INSERT APPOINTMENTS =====
INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, notes) VALUES
(1, 1, '2026-04-19', '09:00:00', 'Scheduled', 'Regular cardiac check-up'),
(2, 2, '2026-04-19', '10:30:00', 'Scheduled', 'Migraine consultation'),
(3, 1, '2026-04-19', '11:00:00', 'Completed', 'Heart condition follow-up'),
(4, 6, '2026-04-19', '14:00:00', 'Scheduled', 'Skin allergy check'),
(5, 2, '2026-04-20', '15:30:00', 'Scheduled', 'Anxiety assessment'),
(6, 3, '2026-04-23', '09:30:00', 'Scheduled', 'Joint pain evaluation'),
(7, 4, '2026-04-21', '13:00:00', 'Completed', 'General check-up'),
(8, 5, '2026-04-24', '10:00:00', 'Scheduled', 'Respiratory function test');

-- ===== INSERT PRESCRIPTIONS =====
INSERT INTO prescriptions (patient_id, doctor_id, appointment_id, medicine_name, dosage, frequency, duration, instructions) VALUES
(1, 1, 1, 'Aspirin', '100mg', 'Once daily', '30 days', 'Take after breakfast'),
(2, 2, 2, 'Ibuprofen', '400mg', 'Twice daily', '7 days', 'Take with food'),
(3, 1, 3, 'Atorvastatin', '20mg', 'Once daily', '90 days', 'Take at bedtime'),
(4, 6, 4, 'Clotrimazole Cream', '1%', 'Twice daily', '14 days', 'Apply to affected area'),
(5, 2, 5, 'Sertraline', '50mg', 'Once daily', '60 days', 'Take morning with water'),
(6, 3, 6, 'Paracetamol', '500mg', 'Twice daily', '10 days', 'As needed for pain'),
(7, 4, 7, 'Multivitamin', '1 tablet', 'Once daily', '30 days', 'Take with breakfast'),
(8, 5, 8, 'Albuterol Inhaler', '2 puffs', 'As needed', 'Ongoing', 'Use when breathing difficulty occurs');

-- ===== INSERT BILLING =====
INSERT INTO billing (patient_id, appointment_id, description, amount, payment_status, payment_method, payment_date, bill_date, notes) VALUES
(1, 1, 'Cardiac Consultation + ECG', 2500.00, 'Paid', 'Cash', '2026-04-20', '2026-04-20', 'Regular check-up completed'),
(2, 2, 'Neurology Consultation', 1800.00, 'Pending', 'Card', NULL, '2026-04-21', 'Awaiting payment'),
(3, 3, 'Cardiology Follow-up + Tests', 3200.00, 'Partially Paid', 'Bank Transfer', '2026-04-22', '2026-04-22', '1600 paid, 1600 pending'),
(4, 4, 'Dermatology Consultation', 1500.00, 'Paid', 'Cash', '2026-04-19', '2026-04-19', 'Skin condition treated'),
(5, 5, 'Psychiatric Consultation', 2000.00, 'Pending', 'Cash', NULL, '2026-04-20', 'First session scheduled'),
(6, 6, 'Orthopedic Assessment + X-ray', 2800.00, 'Paid', 'Card', '2026-04-23', '2026-04-23', 'Joint imaging completed'),
(7, 7, 'General Check-up + Blood Test', 1200.00, 'Paid', 'Cash', '2026-04-21', '2026-04-21', 'All tests normal'),
(8, 8, 'Pulmonology Test + Consultation', 2200.00, 'Pending', 'Bank Transfer', NULL, '2026-04-24', 'Waiting for payment processing');

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
