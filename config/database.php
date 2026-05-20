<?php

// =====================================================
// DATABASE CONFIGURATION
// =====================================================

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "pta_db";

// =====================================================
// CONNECT TO MYSQL SERVER
// =====================================================

$conn = mysqli_connect(
    $db_host,
    $db_user,
    $db_pass
);

if (!$conn) {
    die("Database Server Connection Failed: " . mysqli_connect_error());
}

// =====================================================
// CREATE DATABASE IF NOT EXISTS
// =====================================================

$create_database = "
    CREATE DATABASE IF NOT EXISTS `$db_name`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci
";

if (!mysqli_query($conn, $create_database)) {
    die("Database Creation Failed: " . mysqli_error($conn));
}

// =====================================================
// SELECT DATABASE
// =====================================================

mysqli_select_db($conn, $db_name);

// =====================================================
// SET CHARACTER SET
// =====================================================

mysqli_set_charset($conn, "utf8mb4");

// =====================================================
// CREATE TABLE: admin
// =====================================================

$admin_table = "
CREATE TABLE IF NOT EXISTS admin (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(50) NOT NULL UNIQUE,

    password_hash VARCHAR(255) NOT NULL,

    first_name VARCHAR(100) NOT NULL,

    last_name VARCHAR(100) NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
";

mysqli_query($conn, $admin_table);

// =====================================================
// CREATE TABLE: school_years
// =====================================================

$school_years_table = "
CREATE TABLE IF NOT EXISTS school_years (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,

    school_year VARCHAR(20) NOT NULL UNIQUE,

    status ENUM('active', 'inactive')
    DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
";

mysqli_query($conn, $school_years_table);

// =====================================================
// CREATE TABLE: semesters
// =====================================================

$semesters_table = "
CREATE TABLE IF NOT EXISTS semesters (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,

    semester_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;
";

mysqli_query($conn, $semesters_table);

// =====================================================
// CREATE TABLE: users
// =====================================================

$users_table = "
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,

    student_id VARCHAR(50) NOT NULL UNIQUE,

    username VARCHAR(50) NOT NULL UNIQUE,

    password_hash VARCHAR(255) NOT NULL,

    first_name VARCHAR(100) NOT NULL,

    middle_name VARCHAR(100) DEFAULT NULL,

    last_name VARCHAR(100) NOT NULL,

    sex ENUM('Male', 'Female') NOT NULL,

    contact_number VARCHAR(20) NOT NULL,

    address TEXT NOT NULL,

    course VARCHAR(100) NOT NULL,

    year_level VARCHAR(50) NOT NULL,

    department VARCHAR(100) NOT NULL,

    school_id_image VARCHAR(255) NOT NULL,

    status ENUM(
        'pending',
        'active',
        'rejected',
        'inactive'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;
";

mysqli_query($conn, $users_table);

// =====================================================
// CREATE TABLE: pta_fees
// =====================================================

$pta_fees_table = "
CREATE TABLE IF NOT EXISTS pta_fees (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,

    school_year_id INT(11) NOT NULL,

    semester_id INT(11) NOT NULL,

    amount DECIMAL(10,2) NOT NULL,

    description TEXT DEFAULT NULL,

    status ENUM('active', 'inactive')
    DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NULL DEFAULT NULL,

    UNIQUE KEY unique_fee_per_semester (
        school_year_id,
        semester_id
    ),

    CONSTRAINT fk_school_year
    FOREIGN KEY (school_year_id)
    REFERENCES school_years(id),

    CONSTRAINT fk_semester
    FOREIGN KEY (semester_id)
    REFERENCES semesters(id)

) ENGINE=InnoDB;
";

mysqli_query($conn, $pta_fees_table);

// =====================================================
// CREATE TABLE: payments
// =====================================================

$payments_table = "
CREATE TABLE IF NOT EXISTS payments (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,

    user_id INT(11) NOT NULL,

    pta_fee_id INT(11) NOT NULL,

    reference_number VARCHAR(100) NOT NULL,

    payment_method VARCHAR(50)
    DEFAULT 'GCash',

    amount_paid DECIMAL(10,2) NOT NULL,

    proof_image VARCHAR(255) NOT NULL,

    status ENUM(
        'pending',
        'approved',
        'rejected'
    ) DEFAULT 'pending',

    rejection_reason TEXT DEFAULT NULL,

    verified_at TIMESTAMP NULL DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NULL DEFAULT NULL,

    UNIQUE KEY unique_student_payment (
        user_id,
        pta_fee_id
    ),

    CONSTRAINT fk_payment_user
    FOREIGN KEY (user_id)
    REFERENCES users(id),

    CONSTRAINT fk_payment_fee
    FOREIGN KEY (pta_fee_id)
    REFERENCES pta_fees(id)

) ENGINE=InnoDB;
";

mysqli_query($conn, $payments_table);

// =====================================================
// CREATE TABLE: receipts
// =====================================================

$receipts_table = "
CREATE TABLE IF NOT EXISTS receipts (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,

    payment_id INT(11) NOT NULL UNIQUE,

    receipt_number VARCHAR(100) NOT NULL UNIQUE,

    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_receipt_payment
    FOREIGN KEY (payment_id)
    REFERENCES payments(id)

) ENGINE=InnoDB;
";

mysqli_query($conn, $receipts_table);

// =====================================================
// INSERT DEFAULT SEMESTERS
// =====================================================

$insert_semesters = "
INSERT IGNORE INTO semesters (
    semester_name
)
VALUES
('1st Semester'),
('2nd Semester')
";

mysqli_query($conn, $insert_semesters);

// =====================================================
// INSERT DEFAULT SCHOOL YEAR
// =====================================================

$insert_school_year = "
INSERT IGNORE INTO school_years (
    school_year,
    status
)
VALUES (
    '2025-2026',
    'active'
)
";

mysqli_query($conn, $insert_school_year);

// =====================================================
// CREATE DEFAULT ADMIN ACCOUNT
// =====================================================

$check_admin_query = "
    SELECT id
    FROM admin
    LIMIT 1
";

$check_admin_result = mysqli_query(
    $conn,
    $check_admin_query
);

if (mysqli_num_rows($check_admin_result) == 0) {

    $default_username = "admin";

    $default_password = password_hash(
        "admin123",
        PASSWORD_DEFAULT
    );

    $default_first_name = "System";
    $default_last_name = "Administrator";

    $insert_admin_query = "
        INSERT INTO admin (
            username,
            password_hash,
            first_name,
            last_name
        )
        VALUES (
            ?, ?, ?, ?
        )
    ";

    $stmt = mysqli_prepare(
        $conn,
        $insert_admin_query
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $default_username,
        $default_password,
        $default_first_name,
        $default_last_name
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
}
?>
