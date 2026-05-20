<?php

// =====================================================
// ERROR REPORTING
// =====================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

// =====================================================
// START SESSION
// =====================================================

if (session_status() === PHP_SESSION_NONE) {

    session_start();
}

// =====================================================
// DEFAULT TIME ZONE
// =====================================================

date_default_timezone_set('Asia/Manila');

// =====================================================
// INCLUDE CORE FILES
// =====================================================

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/session.php';

// =====================================================
// UPLOAD PATHS
// =====================================================

define(
    'SCHOOL_ID_UPLOAD_PATH',
    __DIR__ . '/../assets/uploads/school_ids/'
);

define(
    'PAYMENT_PROOF_UPLOAD_PATH',
    __DIR__ . '/../assets/uploads/payment_proofs/'
);

$base_url = "/PTA-MS";
// =====================================================
// CREATE UPLOAD FOLDERS IF NOT EXISTS
// =====================================================

if (!file_exists(SCHOOL_ID_UPLOAD_PATH)) {

    mkdir(
        SCHOOL_ID_UPLOAD_PATH,
        0777,
        true
    );
}

if (!file_exists(PAYMENT_PROOF_UPLOAD_PATH)) {

    mkdir(
        PAYMENT_PROOF_UPLOAD_PATH,
        0777,
        true
    );
}

// =====================================================
// SANITIZE INPUT
// =====================================================

function sanitize_input($data)
{
    return htmlspecialchars(
        trim($data),
        ENT_QUOTES,
        'UTF-8'
    );
}

// =====================================================
// REDIRECT FUNCTION
// =====================================================

function redirect($location)
{
    header("Location: " . $location);
    exit;
}

// =====================================================
// CHECK POST REQUEST
// =====================================================

function is_post_request()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// =====================================================
// GENERATE UNIQUE FILE NAME
// =====================================================

function generate_file_name($username, $original_name)
{
    $file_extension = strtolower(
        pathinfo(
            $original_name,
            PATHINFO_EXTENSION
        )
    );

    $clean_username = preg_replace(
        '/[^a-zA-Z0-9]/',
        '_',
        strtolower($username)
    );

    return $clean_username . '_'
        . time() . '_'
        . uniqid() . '.'
        . $file_extension;
}

// =====================================================
// VALIDATE IMAGE FILE
// =====================================================

function validate_image($file)
{
    $allowed_extensions = [
        'jpg',
        'jpeg',
        'png'
    ];

    $max_size = 5 * 1024 * 1024;

    if ($file['size'] > $max_size) {

        return "Image size must not exceed 5MB.";
    }

    $file_extension = strtolower(
        pathinfo(
            $file['name'],
            PATHINFO_EXTENSION
        )
    );

    if (!in_array($file_extension, $allowed_extensions)) {

        return "Only JPG, JPEG, and PNG files are allowed.";
    }

    return true;
}

// =====================================================
// FORMAT DATE
// =====================================================

function format_date($date)
{
    return date(
        "F d, Y h:i A",
        strtotime($date)
    );
}

// =====================================================
// GENERATE RECEIPT NUMBER
// =====================================================

function generate_receipt_number()
{
    return 'RCPT-' . date('Ymd') . '-' . rand(1000, 9999);
}

// =====================================================
// GET CURRENT SCHOOL YEAR
// =====================================================

function get_active_school_year($conn)
{
    $query = "
        SELECT *
        FROM school_years
        WHERE status = 'active'
        LIMIT 1
    ";

    $result = mysqli_query($conn, $query);

    return mysqli_fetch_assoc($result);
}

// =====================================================
// GET CURRENT SEMESTERS
// =====================================================

function get_semesters($conn)
{
    $query = "
        SELECT *
        FROM semesters
        ORDER BY id ASC
    ";

    $result = mysqli_query($conn, $query);

    $semesters = [];

    while ($row = mysqli_fetch_assoc($result)) {

        $semesters[] = $row;
    }

    return $semesters;
}

?>
