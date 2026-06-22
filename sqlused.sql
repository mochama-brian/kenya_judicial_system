kenya_judicial_system/
│
├── index.php                       <-- Public landing page
├── login.php                       <-- Login page
├── register.php                    <-- Staff/user registration
├── forget_password.php             <-- Reset page
├── logout.php                      <-- Logout script
├── about.php                       <-- About Judiciary System
├── contact.php                     <-- Contact form
│
├── admin/
│   ├── dashboard.php               <-- Admin dashboard
│   ├── users.php                   <-- Manage clerks/judges/admins
│   ├── cases.php                   <-- Manage filed cases
│   ├── documents.php              <-- Case documents
│   ├── reports.php                <-- Judiciary reports
│   ├── notifications.php          <-- Alerts & reminders
│   ├── nav.php                    <-- Admin navigation
│   └── footer.php                 <-- Admin footer (fixed)
│
├── staff/
│   ├── dashboard.php               <-- Clerks/Judges
│   ├── cases.php
│   ├── documents.php
│   ├── notifications.php
│   ├── nav.php
│   └── footer.php
│
├── includes/
│   ├── db.php                      <-- DB connection
│   ├── auth.php                    <-- Session & role guard
│   ├── header.php                  <-- Public header
│   └── footer.php                  <-- Public footer (fixed)
│
├── assets/
│   ├── css/
│   │   └── style.css               <-- Maroon/white theme
│   └── images/
│
├── uploads/                        <-- Uploaded court files
│
├── sql/
│   └── judicial_db.sql             <-- Database script
│
└── README.md                       <-- Setup instructions

lets create an offline xampp system "Project Title Kenya Judicial Filing System and Case Management
Presented by Brian Mochama Mokenye6. Objectives
General Objective
To develop an efficient, secure, and user-friendly electronic filing and case management 
system for the Kenyan judiciary.
Specific Objectives
1. Enable electronic filing and retrieval of judicial documents.
2.Allow tracking of case progress from initiation to completion.
3. Maintain a centralized database for all judicial records.
4. Improve transparency and reduce case backlog.
5. Generate automated reports and analytics for informed decision-making."...to check plain text password, admins name, Brian Mochama, phone number, 0741934436, theme color Maroon white. footer to be fixed below the page (even if the page is empty)
 use inlined style.css, javascript...everything in one code
-- ============================================================
-- Kenya Judicial Filing System & Case Management
-- Offline XAMPP Database Script
-- ============================================================

DROP DATABASE IF EXISTS kenya_judicial_db;

CREATE DATABASE kenya_judicial_db;
USE kenya_judicial_db;

-- ============================================================
-- USERS TABLE (ADMIN & STAFF)
-- ============================================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(50) NOT NULL,
    role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin Account
INSERT INTO users (name, phone, username, password, role)
VALUES (
    'Brian Mochama',
    '0741934436',
    'admin',
    '123',
    'admin'
);

-- ============================================================
-- CASES TABLE
-- ============================================================

CREATE TABLE cases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    case_number VARCHAR(60) UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM(
        'Filed',
        'Under Review',
        'In Court',
        'Judgment',
        'Closed'
    ) DEFAULT 'Filed',
    filed_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (filed_by) REFERENCES users(id)
        ON DELETE SET NULL
);

-- ============================================================
-- DOCUMENTS TABLE
-- ============================================================

CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    case_id INT NOT NULL,
    file_name VARCHAR(255),
    stored_name VARCHAR(255),
    uploaded_by INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (case_id) REFERENCES cases(id)
        ON DELETE CASCADE,

    FOREIGN KEY (uploaded_by) REFERENCES users(id)
        ON DELETE SET NULL
);

-- ============================================================
-- NOTIFICATIONS TABLE
-- ============================================================

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT,
    is_read BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

-- ============================================================
-- REPORT LOGS (AUDIT TRAIL)
-- ============================================================

CREATE TABLE report_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    generated_by INT,
    report_type VARCHAR(100),
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (generated_by) REFERENCES users(id)
        ON DELETE SET NULL
);

-- ============================================================
-- SAMPLE STAFF ACCOUNT
-- ============================================================

INSERT INTO users (name, phone, username, password, role)
VALUES (
    'Court Clerk',
    '0700000000',
    'clerk1',
    '123',
    'staff'
);

-- ============================================================
-- SAMPLE CASE
-- ============================================================

INSERT INTO cases (case_number, title, description, status, filed_by)
VALUES (
    'KJS-001-2026',
    'Republic vs Sample',
    'Initial test case filing',
    'Filed',
    1
);

-- ============================================================
-- REALISTIC HISTORICAL DATA (3+ MONTHS ACTIVITY)
-- ============================================================

-- ------------------------------------------------------------
-- ADD STAFF USERS
-- ------------------------------------------------------------

INSERT INTO users (name, phone, username, password, role, created_at) VALUES
('Alice Wanjiru', '0712345678', 'awanjiru', '123', 'staff', DATE_SUB(NOW(), INTERVAL 95 DAY)),
('Samuel Otieno', '0722334455', 'sotieno', '123', 'staff', DATE_SUB(NOW(), INTERVAL 82 DAY)),
('Faith Njeri', '0709887766', 'fnjeri', '123', 'staff', DATE_SUB(NOW(), INTERVAL 74 DAY)),
('Peter Mwangi', '0711998877', 'pmwangi', '123', 'staff', DATE_SUB(NOW(), INTERVAL 61 DAY));

-- ------------------------------------------------------------
-- ADD HISTORICAL CASES
-- ------------------------------------------------------------

INSERT INTO cases (case_number, title, description, status, filed_by, created_at) VALUES
('KJS-002-2025', 'Republic vs Kamau', 'Fraud investigation case', 'Under Review', 2, DATE_SUB(NOW(), INTERVAL 88 DAY)),
('KJS-003-2025', 'Mutiso vs County Gov', 'Land ownership dispute', 'In Court', 3, DATE_SUB(NOW(), INTERVAL 79 DAY)),
('KJS-004-2025', 'State vs Ochieng', 'Traffic offense appeal', 'Closed', 2, DATE_SUB(NOW(), INTERVAL 70 DAY)),
('KJS-005-2025', 'Njeri vs Bank Ltd', 'Loan recovery litigation', 'Judgment', 4, DATE_SUB(NOW(), INTERVAL 58 DAY)),
('KJS-006-2025', 'Republic vs Hassan', 'Criminal appeal filing', 'In Court', 5, DATE_SUB(NOW(), INTERVAL 47 DAY)),
('KJS-007-2025', 'County vs Builders Ltd', 'Public procurement dispute', 'Under Review', 3, DATE_SUB(NOW(), INTERVAL 34 DAY)),
('KJS-008-2025', 'Wambui vs Insurance PLC', 'Accident compensation claim', 'Filed', 2, DATE_SUB(NOW(), INTERVAL 20 DAY));

-- ------------------------------------------------------------
-- DOCUMENT UPLOAD HISTORY
-- ------------------------------------------------------------

INSERT INTO documents (case_id, file_name, stored_name, uploaded_by, uploaded_at) VALUES
(2, 'charge_sheet.pdf', 'doc_1002.pdf', 2, DATE_SUB(NOW(), INTERVAL 87 DAY)),
(3, 'land_title_scan.pdf', 'doc_1003.pdf', 3, DATE_SUB(NOW(), INTERVAL 78 DAY)),
(4, 'appeal_judgment.pdf', 'doc_1004.pdf', 2, DATE_SUB(NOW(), INTERVAL 69 DAY)),
(5, 'bank_statements.pdf', 'doc_1005.pdf', 4, DATE_SUB(NOW(), INTERVAL 55 DAY)),
(6, 'witness_statement.pdf', 'doc_1006.pdf', 5, DATE_SUB(NOW(), INTERVAL 45 DAY)),
(7, 'procurement_contract.pdf', 'doc_1007.pdf', 3, DATE_SUB(NOW(), INTERVAL 33 DAY)),
(8, 'medical_report.pdf', 'doc_1008.pdf', 2, DATE_SUB(NOW(), INTERVAL 19 DAY));

-- ------------------------------------------------------------
-- NOTIFICATIONS HISTORY
-- ------------------------------------------------------------

INSERT INTO notifications (user_id, message, is_read, created_at) VALUES
(2, 'New case assigned for preliminary review.', 1, DATE_SUB(NOW(), INTERVAL 88 DAY)),
(3, 'Court hearing scheduled for KJS-003-2025.', 1, DATE_SUB(NOW(), INTERVAL 77 DAY)),
(4, 'Judgment uploaded for KJS-005-2025.', 1, DATE_SUB(NOW(), INTERVAL 54 DAY)),
(5, 'Upload additional witness documents.', 0, DATE_SUB(NOW(), INTERVAL 44 DAY)),
(2, 'Case status updated to Filed.', 0, DATE_SUB(NOW(), INTERVAL 19 DAY));

-- ------------------------------------------------------------
-- REPORT LOGS / AUDIT TRAIL
-- ------------------------------------------------------------

INSERT INTO report_logs (generated_by, report_type, generated_at) VALUES
(1, 'Monthly Case Summary – December', DATE_SUB(NOW(), INTERVAL 85 DAY)),
(1, 'Pending Cases Report – January', DATE_SUB(NOW(), INTERVAL 55 DAY)),
(1, 'Judgments Issued – February', DATE_SUB(NOW(), INTERVAL 28 DAY)),
(1, 'User Activity Audit – March', DATE_SUB(NOW(), INTERVAL 7 DAY));

-- ============================================================
-- END HISTORICAL DATA
-- ============================================================
