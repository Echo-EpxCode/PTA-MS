<?php

include_once __DIR__ . '/../config/setup.php';

// =====================================================
// INIT VARIABLES
// =====================================================

$student_id = $username = $first_name = $middle_name = '';
$last_name = $sex = $contact_number = $address = '';
$course = $year_level = $department = '';

$errors = [];

// =====================================================
// HANDLE POST
// =====================================================

if (is_post_request()) {

    // =====================================================
    // SANITIZE INPUT
    // =====================================================

    $student_id = sanitize_input($_POST['student_id']);
    $username = sanitize_input($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_pass = trim($_POST['confirm_password']);

    $first_name = sanitize_input($_POST['first_name']);
    $middle_name = sanitize_input($_POST['middle_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $sex = sanitize_input($_POST['sex']);
    $contact_number = sanitize_input($_POST['contact_number']);
    $address = sanitize_input($_POST['address']);
    $course = sanitize_input($_POST['course']);
    $year_level = sanitize_input($_POST['year_level']);
    $department = sanitize_input($_POST['department']);

    // =====================================================
    // VALIDATION
    // =====================================================

    if ($student_id === '')
        $errors[] = "Student ID required";
    if ($username === '')
        $errors[] = "Username required";

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if ($password !== $confirm_pass) {
        $errors[] = "Password mismatch";
    }

    if ($first_name === '' || $last_name === '') {
        $errors[] = "Name required";
    }

    if ($sex === '')
        $errors[] = "Sex required";
    if ($contact_number === '')
        $errors[] = "Contact number required";
    if ($course === '')
        $errors[] = "Course required";
    if ($year_level === '')
        $errors[] = "Year level required";
    if ($department === '')
        $errors[] = "Department required";

    // =====================================================
    // IMAGE VALIDATION
    // =====================================================

    if (!isset($_FILES['school_id_image']) || $_FILES['school_id_image']['error'] !== 0) {
        $errors[] = "School ID image required";
    } else {
        $image_check = validate_image($_FILES['school_id_image']);

        if ($image_check !== true) {
            $errors[] = $image_check;
        }
    }

    // =====================================================
    // CHECK DUPLICATES
    // =====================================================

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE student_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $student_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $errors[] = "Student ID already exists";
    }
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $errors[] = "Username already exists";
    }
    mysqli_stmt_close($stmt);

    // =====================================================
    // INSERT USER
    // =====================================================

    if (empty($errors)) {

        // -------------------------------------------------
        // CREATE FILE NAME STARTING WITH USERNAME
        // -------------------------------------------------

        $file_ext = pathinfo($_FILES['school_id_image']['name'], PATHINFO_EXTENSION);

        $safe_username = preg_replace('/[^a-zA-Z0-9_-]/', '', $username);

        $school_id_name = $safe_username . '_' . time() . '.' . $file_ext;

        $upload_path = SCHOOL_ID_UPLOAD_PATH . $school_id_name;

        move_uploaded_file(
            $_FILES['school_id_image']['tmp_name'],
            $upload_path
        );

        // -------------------------------------------------
        // HASH PASSWORD
        // -------------------------------------------------

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // -------------------------------------------------
        // INSERT QUERY
        // -------------------------------------------------

        $sql = "
            INSERT INTO users (
                student_id,
                username,
                password_hash,
                first_name,
                middle_name,
                last_name,
                sex,
                contact_number,
                address,
                course,
                year_level,
                department,
                school_id_image,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssssssssss",
            $student_id,
            $username,
            $password_hash,
            $first_name,
            $middle_name,
            $last_name,
            $sex,
            $contact_number,
            $address,
            $course,
            $year_level,
            $department,
            $school_id_name
        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success_popup'] =
                "Successfully registered. Please wait for admin approval.";

            redirect("login.php");

        } else {

            $errors[] =
                "Registration failed. Try again.";
        }

        mysqli_stmt_close($stmt);
    }
}
