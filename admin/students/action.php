<?php

include '../../config/setup.php';
include '../../config/auth.php';
require_once __DIR__ . '/../../config/session.php';

$base_url = "/PTA-MS";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: $base_url/admin/students/index.php");
    exit;
}

// =====================================================
// APPROVE
// =====================================================

if (isset($_GET['approve'])) {

    $stmt = mysqli_prepare($conn, "UPDATE users SET status = 'active' WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    set_flash('success', 'Student approved successfully.');

    header("Location: $base_url/admin/students/index.php");
    exit;
}

// =====================================================
// REJECT (DELETE)
// =====================================================

if (isset($_GET['reject'])) {

    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    set_flash('danger', 'Student application rejected and removed.');

    header("Location: $base_url/admin/students/index.php");
    exit;
}

header("Location: $base_url/admin/students/index.php");
exit;
