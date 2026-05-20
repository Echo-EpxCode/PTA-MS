<?php

// =====================================================
// START SESSION
// =====================================================

if (session_status() === PHP_SESSION_NONE) {

    session_start();
}

// =====================================================
// INCLUDE REQUIRED FILES
// =====================================================

include_once __DIR__ . '/setup.php';

// =====================================================
// CHECK IF ADMIN IS LOGGED IN
// =====================================================

function require_admin()
{
    if (!isset($_SESSION['admin_id'])) {

        set_flash(
            "Please login first.",
            "danger"
        );

        redirect("../auth/admin_login.php");
    }
}

// =====================================================
// CHECK IF STUDENT IS LOGGED IN
// =====================================================

function require_student()
{
    if (!isset($_SESSION['student_id'])) {

        set_flash(
            "Please login first.",
            "danger"
        );

        redirect("../auth/login.php");
    }
}

// =====================================================
// REDIRECT IF ADMIN ALREADY LOGGED IN
// =====================================================

function admin_guest_only()
{
    if (isset($_SESSION['admin_id'])) {

        redirect("../admin/dashboard.php");
    }
}

// =====================================================
// REDIRECT IF STUDENT ALREADY LOGGED IN
// =====================================================

function student_guest_only()
{
    if (isset($_SESSION['student_id'])) {

        redirect("../student/dashboard.php");
    }
}

// =====================================================
// GET CURRENT ADMIN DATA
// =====================================================

function get_admin_data($conn)
{
    if (!isset($_SESSION['admin_id'])) {

        return null;
    }

    $admin_id = $_SESSION['admin_id'];

    $query = "
        SELECT *
        FROM admin
        WHERE id = ?
        LIMIT 1
    ";

    $stmt = mysqli_prepare(
        $conn,
        $query
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $admin_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $admin = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $admin;
}

// =====================================================
// GET CURRENT STUDENT DATA
// =====================================================

function get_student_data($conn)
{
    if (!isset($_SESSION['student_id'])) {

        return null;
    }

    $student_id = $_SESSION['student_id'];

    $query = "
        SELECT *
        FROM users
        WHERE id = ?
        LIMIT 1
    ";

    $stmt = mysqli_prepare(
        $conn,
        $query
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $student_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $student = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $student;
}

// =====================================================
// CHECK IF CURRENT PAGE IS ACTIVE
// =====================================================

function is_active_page($page_name)
{
    return basename($_SERVER['PHP_SELF']) === $page_name
        ? 'active'
        : '';
}

?>
