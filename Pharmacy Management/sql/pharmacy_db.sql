-- PharmaSys — Database Schema
-- Database : pharmacy_db
-- Engine   : MySQL / MariaDB (InnoDB)
-- Charset  : utf8mb4_unicode_ci

DROP DATABASE IF EXISTS pharmacy_db;
CREATE DATABASE pharmacy_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pharmacy_db;

-- ----------------------------------------------------------
-- dosage_forms
-- ----------------------------------------------------------
CREATE TABLE dosage_forms (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    form_name    VARCHAR(50)  NOT NULL UNIQUE,
    description  VARCHAR(200)
);

-- ----------------------------------------------------------
-- categories
-- ----------------------------------------------------------
CREATE TABLE categories (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100) NOT NULL UNIQUE,
    description  TEXT
);

-- ----------------------------------------------------------
-- manufacturers
-- ----------------------------------------------------------
CREATE TABLE manufacturers (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(150) NOT NULL,
    country      VARCHAR(100),
    phone        VARCHAR(20),
    email        VARCHAR(100),
    address      TEXT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------------------------------------
-- medicines
-- ----------------------------------------------------------
CREATE TABLE medicines (
    id                       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name                     VARCHAR(150) NOT NULL,
    generic_name             VARCHAR(150) NOT NULL,
    category_id              INT UNSIGNED NOT NULL,
    manufacturer_id          INT UNSIGNED NOT NULL,
    dosage_form_id           INT UNSIGNED NOT NULL,
    strength                 VARCHAR(50),
    unit_price               DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    reorder_level            INT UNSIGNED  NOT NULL DEFAULT 50,
    is_prescription_required TINYINT(1)    NOT NULL DEFAULT 0,
    description              TEXT,
    created_at               TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_med_category     FOREIGN KEY (category_id)     REFERENCES categories(id),
    CONSTRAINT fk_med_manufacturer FOREIGN KEY (manufacturer_id) REFERENCES manufacturers(id),
    CONSTRAINT fk_med_dosage_form  FOREIGN KEY (dosage_form_id)  REFERENCES dosage_forms(id)
);

-- ----------------------------------------------------------
-- suppliers
-- ----------------------------------------------------------
CREATE TABLE suppliers (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_name     VARCHAR(150) NOT NULL,
    contact_person   VARCHAR(100),
    phone            VARCHAR(20)  NOT NULL,
    email            VARCHAR(100),
    address          TEXT,
    city             VARCHAR(100),
    is_active        TINYINT(1) NOT NULL DEFAULT 1,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------------------------------------
-- customers
-- ----------------------------------------------------------
CREATE TABLE customers (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(150) NOT NULL,
    phone          VARCHAR(20)  NOT NULL UNIQUE,
    email          VARCHAR(100),
    address        TEXT,
    gender         ENUM('Male','Female','Other'),
    date_of_birth  DATE,
    registered_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------------------------------------
-- employees
-- ----------------------------------------------------------
CREATE TABLE employees (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(150) NOT NULL,
    role          ENUM('Admin','Pharmacist','Cashier','Manager') NOT NULL DEFAULT 'Cashier',
    phone         VARCHAR(20),
    email         VARCHAR(100),
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    hire_date     DATE,
    is_active     TINYINT(1)   NOT NULL DEFAULT 1,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------------------------------------
-- prescriptions
-- ----------------------------------------------------------
CREATE TABLE prescriptions (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id   INT UNSIGNED NOT NULL,
    doctor_name   VARCHAR(150) NOT NULL,
    doctor_phone  VARCHAR(20),
    issue_date    DATE NOT NULL,
    expiry_date   DATE,
    notes         TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_presc_customer FOREIGN KEY (customer_id) REFERENCES customers(id)
);

-- ----------------------------------------------------------
-- prescription_items
-- ----------------------------------------------------------
CREATE TABLE prescription_items (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prescription_id      INT UNSIGNED NOT NULL,
    medicine_id          INT UNSIGNED NOT NULL,
    dosage_instructions  VARCHAR(255),
    quantity_prescribed  INT UNSIGNED NOT NULL DEFAULT 1,

    UNIQUE KEY uq_presc_med (prescription_id, medicine_id),
    CONSTRAINT fk_pi_prescription FOREIGN KEY (prescription_id) REFERENCES prescriptions(id) ON DELETE CASCADE,
    CONSTRAINT fk_pi_medicine     FOREIGN KEY (medicine_id)     REFERENCES medicines(id)
);

-- ----------------------------------------------------------
-- purchase_orders
-- ----------------------------------------------------------
CREATE TABLE purchase_orders (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    supplier_id     INT UNSIGNED NOT NULL,
    employee_id     INT UNSIGNED NOT NULL,
    order_date      DATE NOT NULL,
    expected_date   DATE,
    received_date   DATE,
    status          ENUM('Pending','Received','Partial','Cancelled') NOT NULL DEFAULT 'Pending',
    notes           TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_po_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
    CONSTRAINT fk_po_employee FOREIGN KEY (employee_id) REFERENCES employees(id)
);

-- ----------------------------------------------------------
-- purchase_items
-- ----------------------------------------------------------
CREATE TABLE purchase_items (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    purchase_order_id INT UNSIGNED NOT NULL,
    medicine_id       INT UNSIGNED NOT NULL,
    batch_number      VARCHAR(50)  NOT NULL,
    quantity_ordered  INT UNSIGNED NOT NULL,
    quantity_received INT UNSIGNED NOT NULL DEFAULT 0,
    unit_cost         DECIMAL(10,2) NOT NULL,
    expiry_date       DATE NOT NULL,

    CONSTRAINT fk_pit_order    FOREIGN KEY (purchase_order_id) REFERENCES purchase_orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_pit_medicine FOREIGN KEY (medicine_id)       REFERENCES medicines(id)
);

-- ----------------------------------------------------------
-- inventory
-- ----------------------------------------------------------
CREATE TABLE inventory (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    medicine_id        INT UNSIGNED NOT NULL,
    batch_number       VARCHAR(50)  NOT NULL,
    quantity_available INT          NOT NULL DEFAULT 0,
    expiry_date        DATE         NOT NULL,
    purchase_item_id   INT UNSIGNED,

    UNIQUE KEY uq_inv_batch (medicine_id, batch_number),
    CONSTRAINT fk_inv_medicine      FOREIGN KEY (medicine_id)      REFERENCES medicines(id),
    CONSTRAINT fk_inv_purchase_item FOREIGN KEY (purchase_item_id) REFERENCES purchase_items(id)
);

-- ----------------------------------------------------------
-- sales
-- ----------------------------------------------------------
CREATE TABLE sales (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id     INT UNSIGNED,
    employee_id     INT UNSIGNED NOT NULL,
    prescription_id INT UNSIGNED,
    sale_date       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    subtotal        DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    tax_amount      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_amount    DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    payment_method  ENUM('Cash','Card','Mobile','Credit') NOT NULL DEFAULT 'Cash',
    payment_status  ENUM('Paid','Pending','Refunded')     NOT NULL DEFAULT 'Paid',

    CONSTRAINT fk_sale_customer     FOREIGN KEY (customer_id)     REFERENCES customers(id),
    CONSTRAINT fk_sale_employee     FOREIGN KEY (employee_id)     REFERENCES employees(id),
    CONSTRAINT fk_sale_prescription FOREIGN KEY (prescription_id) REFERENCES prescriptions(id)
);

-- ----------------------------------------------------------
-- sale_items
-- ----------------------------------------------------------
CREATE TABLE sale_items (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sale_id          INT UNSIGNED  NOT NULL,
    medicine_id      INT UNSIGNED  NOT NULL,
    quantity         INT UNSIGNED  NOT NULL,
    unit_price       DECIMAL(10,2) NOT NULL,
    discount_percent DECIMAL(5,2)  NOT NULL DEFAULT 0.00,
    subtotal         DECIMAL(10,2) NOT NULL,

    UNIQUE KEY uq_sale_med (sale_id, medicine_id),
    CONSTRAINT fk_si_sale     FOREIGN KEY (sale_id)     REFERENCES sales(id) ON DELETE CASCADE,
    CONSTRAINT fk_si_medicine FOREIGN KEY (medicine_id) REFERENCES medicines(id)
);

-- ----------------------------------------------------------
-- TRIGGERS
-- ----------------------------------------------------------

DELIMITER $$

CREATE TRIGGER trg_reduce_inventory_on_sale
AFTER INSERT ON sale_items
FOR EACH ROW
BEGIN
    UPDATE inventory
    SET    quantity_available = quantity_available - NEW.quantity
    WHERE  medicine_id = NEW.medicine_id
    ORDER BY expiry_date ASC
    LIMIT 1;
END$$

CREATE TRIGGER trg_increase_inventory_on_purchase
AFTER INSERT ON purchase_items
FOR EACH ROW
BEGIN
    INSERT INTO inventory (medicine_id, batch_number, quantity_available, expiry_date, purchase_item_id)
    VALUES (NEW.medicine_id, NEW.batch_number, NEW.quantity_received, NEW.expiry_date, NEW.id)
    ON DUPLICATE KEY UPDATE
        quantity_available = quantity_available + NEW.quantity_received;
END$$

DELIMITER ;

-- ----------------------------------------------------------
-- VIEWS
-- ----------------------------------------------------------

CREATE VIEW vw_stock_summary AS
SELECT
    m.id                       AS medicine_id,
    m.name                     AS medicine_name,
    m.generic_name,
    df.form_name               AS dosage_form,
    m.strength,
    m.unit_price,
    m.reorder_level,
    m.is_prescription_required,
    COALESCE(SUM(i.quantity_available), 0) AS total_stock,
    CASE
        WHEN COALESCE(SUM(i.quantity_available), 0) = 0             THEN 'Out of Stock'
        WHEN COALESCE(SUM(i.quantity_available), 0) <= m.reorder_level THEN 'Low Stock'
        ELSE 'In Stock'
    END AS stock_status
FROM medicines m
LEFT JOIN inventory   i  ON m.id = i.medicine_id AND i.quantity_available > 0
LEFT JOIN dosage_forms df ON m.dosage_form_id = df.id
GROUP BY m.id, m.name, m.generic_name, df.form_name, m.strength,
         m.unit_price, m.reorder_level, m.is_prescription_required;

CREATE VIEW vw_expiring_medicines AS
SELECT
    i.id                AS inventory_id,
    m.name              AS medicine_name,
    i.batch_number,
    i.quantity_available,
    i.expiry_date,
    DATEDIFF(i.expiry_date, CURDATE()) AS days_to_expiry
FROM inventory i
JOIN medicines m ON i.medicine_id = m.id
WHERE i.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 90 DAY)
  AND i.quantity_available > 0
ORDER BY i.expiry_date ASC;

CREATE VIEW vw_daily_sales AS
SELECT
    DATE(sale_date)      AS sale_day,
    COUNT(id)            AS total_transactions,
    SUM(subtotal)        AS gross_sales,
    SUM(discount_amount) AS total_discounts,
    SUM(total_amount)    AS net_sales
FROM sales
WHERE payment_status = 'Paid'
GROUP BY DATE(sale_date)
ORDER BY sale_day DESC;

CREATE VIEW vw_top_medicines AS
SELECT
    m.id            AS medicine_id,
    m.name          AS medicine_name,
    SUM(si.quantity) AS total_sold,
    SUM(si.subtotal) AS total_revenue
FROM sale_items si
JOIN medicines m ON si.medicine_id = m.id
GROUP BY m.id, m.name
ORDER BY total_sold DESC;

-- ----------------------------------------------------------
-- SEED DATA
-- ----------------------------------------------------------

INSERT INTO dosage_forms (form_name, description) VALUES
('Tablet',      'Solid compressed medication'),
('Capsule',     'Gelatin shell containing powder or liquid'),
('Syrup',       'Liquid medication with sugar base'),
('Injection',   'Solution for parenteral administration'),
('Ointment',    'Semi-solid topical preparation'),
('Drops',       'Ophthalmic or otic liquid'),
('Inhaler',     'Pressurised metered-dose inhaler'),
('Suppository', 'Rectal or vaginal solid dosage form');

INSERT INTO categories (name, description) VALUES
('Antibiotic',           'Medicines that kill or inhibit bacteria'),
('Antifungal',           'Medicines that kill or inhibit fungi'),
('Analgesic',            'Pain-relieving medicines'),
('Antipyretic',          'Fever-reducing medicines'),
('Antacid',              'Medicines that neutralise stomach acid'),
('Vitamin & Supplement', 'Nutritional vitamins and supplements'),
('Antihypertensive',     'Medicines for high blood pressure'),
('Antidiabetic',         'Medicines for diabetes management'),
('Antihistamine',        'Allergy and hay-fever medicines'),
('Antiseptic',           'Topical infection-preventing agents');

INSERT INTO manufacturers (name, country, phone, email, address) VALUES
('Square Pharmaceuticals Ltd.',  'Bangladesh', '01700000001', 'info@squarepharma.com.bd', 'Dhaka, Bangladesh'),
('Beximco Pharmaceuticals Ltd.', 'Bangladesh', '01700000002', 'info@beximco.com',          'Tongi, Gazipur, Bangladesh'),
('Incepta Pharmaceuticals Ltd.', 'Bangladesh', '01700000003', 'info@inceptapharma.com',    'Dhamrai, Dhaka, Bangladesh'),
('ACI Limited',                  'Bangladesh', '01700000004', 'info@aci-bd.com',            'Narayanganj, Bangladesh'),
('Eskayef Pharmaceuticals',      'Bangladesh', '01700000005', 'info@eskayef.com',           'Tongi, Gazipur, Bangladesh');

INSERT INTO medicines (name, generic_name, category_id, manufacturer_id, dosage_form_id, strength, unit_price, reorder_level, is_prescription_required) VALUES
('Napa',        'Paracetamol',          4, 1, 1, '500mg',      2.00, 200, 0),
('Napa Extra',  'Paracetamol+Caffeine', 4, 1, 1, '500mg+65mg', 3.50, 150, 0),
('Seclo',       'Omeprazole',           5, 2, 2, '20mg',       8.00, 100, 1),
('Fimoxyl',     'Amoxicillin',          1, 3, 2, '500mg',     12.00,  80, 1),
('Ciproflox',   'Ciprofloxacin',        1, 4, 1, '500mg',     15.00,  60, 1),
('Loratadine',  'Loratadine',           9, 5, 1, '10mg',       6.00,  80, 0),
('Amlodipine',  'Amlodipine',           7, 1, 1, '5mg',       10.00,  70, 1),
('Metformin',   'Metformin HCl',        8, 2, 1, '500mg',      7.00,  90, 1),
('Ceevit',      'Vitamin C',            6, 3, 1, '500mg',      3.00, 200, 0),
('Dextrose',    'Glucose',              6, 4, 3, '100mg/5ml', 25.00,  50, 0),
('Fluconazole', 'Fluconazole',          2, 5, 2, '150mg',     20.00,  40, 1),
('Povidone',    'Povidone Iodine',     10, 1, 5, '10%',       30.00,  30, 0);

INSERT INTO suppliers (company_name, contact_person, phone, email, address, city) VALUES
('MedEx Distributors',  'Rahim Ahmed',   '01811000001', 'rahim@medex.com',    'Mitford Road',  'Dhaka'),
('PharmaLink BD',       'Karim Hossain', '01811000002', 'karim@pharmalink.com','Nayapaltan',   'Dhaka'),
('HealthFirst Supply',  'Sonia Islam',   '01811000003', 'sonia@healthfirst.com','Agrabad',      'Chittagong'),
('MediCore Wholesale',  'Tanvir Khan',   '01811000004', 'tanvir@medicore.com', 'Shahib Bazar', 'Rajshahi');

-- password: 'password123' (bcrypt)
INSERT INTO employees (name, role, phone, email, username, password_hash, hire_date) VALUES
('Admin User',       'Admin',      '01900000001', 'admin@pharmacy.com',  'admin',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2023-01-01'),
('Dr. Farhan Kabir', 'Pharmacist', '01900000002', 'farhan@pharmacy.com', 'farhan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2023-03-15'),
('Nasrin Akter',     'Cashier',    '01900000003', 'nasrin@pharmacy.com', 'nasrin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2023-06-01'),
('Habib Manager',    'Manager',    '01900000004', 'habib@pharmacy.com',  'habib',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2022-11-01');

INSERT INTO customers (name, phone, email, address, gender, date_of_birth) VALUES
('Ayesha Begum',  '01712000001', 'ayesha@gmail.com', 'Mirpur, Dhaka',        'Female', '1985-05-12'),
('Kamal Uddin',   '01712000002', 'kamal@gmail.com',  'Gulshan, Dhaka',       'Male',   '1978-09-20'),
('Rina Parvin',   '01712000003', 'rina@gmail.com',   'Uttara, Dhaka',        'Female', '1992-03-08'),
('Shakib Hassan', '01712000004', 'shakib@gmail.com', 'Dhanmondi, Dhaka',     'Male',   '2000-11-25'),
('Fatema Khatun', '01712000005', 'fatema@gmail.com', 'Mohammadpur, Dhaka',   'Female', '1968-07-14');

INSERT INTO prescriptions (customer_id, doctor_name, doctor_phone, issue_date, expiry_date) VALUES
(1, 'Dr. Aminul Islam', '01600000001', '2026-03-10', '2026-04-10'),
(2, 'Dr. Bashir Ahmed', '01600000002', '2026-03-15', '2026-04-15'),
(3, 'Dr. Champa Roy',   '01600000003', '2026-04-01', '2026-05-01');

INSERT INTO prescription_items (prescription_id, medicine_id, dosage_instructions, quantity_prescribed) VALUES
(1, 4, '1 capsule 3 times daily after meals', 21),
(1, 3, '1 capsule at bedtime',                 7),
(2, 7, '1 tablet daily in the morning',       30),
(2, 8, '1 tablet twice daily with meals',     60),
(3, 5, '1 tablet twice daily for 7 days',     14);

INSERT INTO purchase_orders (supplier_id, employee_id, order_date, expected_date, received_date, status) VALUES
(1, 1, '2026-03-01', '2026-03-05', '2026-03-05', 'Received'),
(2, 1, '2026-03-15', '2026-03-20', '2026-03-20', 'Received'),
(3, 4, '2026-04-01', '2026-04-06', NULL,          'Pending');

INSERT INTO purchase_items (purchase_order_id, medicine_id, batch_number, quantity_ordered, quantity_received, unit_cost, expiry_date) VALUES
(1,  1, 'NP-2025-001', 500, 500, 1.20, '2027-06-30'),
(1,  2, 'NE-2025-001', 300, 300, 2.00, '2027-06-30'),
(1,  9, 'CV-2025-001', 400, 400, 1.80, '2027-12-31'),
(2,  3, 'SC-2025-002', 200, 200, 4.50, '2027-08-31'),
(2,  4, 'FM-2025-002', 150, 150, 7.00, '2026-12-31'),
(2,  5, 'CF-2025-002', 120, 120, 8.50, '2027-03-31'),
(2,  6, 'LR-2025-002', 180, 180, 3.00, '2027-09-30'),
(2,  7, 'AM-2025-002', 100, 100, 6.00, '2027-06-30'),
(2,  8, 'MF-2025-002', 200, 200, 4.00, '2027-05-31'),
(2, 10, 'DX-2025-002',  60,  60,15.00, '2027-01-31'),
(2, 11, 'FL-2025-002',  80,  80,12.00, '2026-11-30'),
(2, 12, 'PV-2025-002',  50,  50,18.00, '2027-07-31');

INSERT INTO sales (customer_id, employee_id, prescription_id, sale_date, subtotal, discount_amount, tax_amount, total_amount, payment_method, payment_status) VALUES
(1, 3, 1, '2026-03-12 10:30:00', 268.00,  0.00, 0.00, 268.00, 'Cash',   'Paid'),
(2, 3, 2, '2026-03-18 11:00:00', 510.00, 10.00, 0.00, 500.00, 'Card',   'Paid'),
(3, 2, NULL,'2026-04-02 09:15:00', 20.00,  0.00, 0.00,  20.00, 'Cash',   'Paid'),
(4, 3, NULL,'2026-04-03 14:00:00', 28.00,  0.00, 0.00,  28.00, 'Cash',   'Paid'),
(5, 2, 3, '2026-04-05 16:30:00', 210.00,  5.00, 0.00, 205.00, 'Mobile', 'Paid');

INSERT INTO sale_items (sale_id, medicine_id, quantity, unit_price, discount_percent, subtotal) VALUES
(1, 4, 21, 12.00, 0, 252.00),
(1, 3,  7,  8.00, 0,  56.00),
(2, 7, 30, 10.00, 0, 300.00),
(2, 8, 30,  7.00, 0, 210.00),
(3, 1, 10,  2.00, 0,  20.00),
(4, 9,  8,  3.00, 0,  24.00),
(4, 6,  1,  6.00, 0,   6.00),
(5, 5, 14, 15.00, 0, 210.00);
