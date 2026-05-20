<?php

include '../../config/setup.php';
include '../../config/session.php';
include '../../config/auth.php';

// =====================================================
// CREATE PTA FEE
// =====================================================
if (isset($_POST['create_fee'])) {

    $school_year_id = intval($_POST['school_year_id']);
    $semester_id = intval($_POST['semester_id']);
    $amount = floatval($_POST['amount']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if ($amount <= 0) {
        set_flash('error', 'Invalid amount.');
        header("Location: index.php");
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO pta_fees (school_year_id, semester_id, amount, description)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("iids", $school_year_id, $semester_id, $amount, $description);

    if ($stmt->execute()) {
        set_flash('success', 'PTA Fee created successfully.');
    } else {
        set_flash('error', 'Failed to create PTA Fee.');
    }

    header("Location: index.php");
    exit;
}

// =====================================================
// UPDATE PTA FEE
// =====================================================
if (isset($_POST['update_fee'])) {

    $id = intval($_POST['id']);
    $amount = floatval($_POST['amount']);
    $status = $_POST['status'];

    if ($amount <= 0) {
        set_flash('error', 'Invalid amount.');
        header("Location: index.php");
        exit;
    }

    $stmt = $conn->prepare("
        UPDATE pta_fees
        SET amount = ?, status = ?, updated_at = NOW()
        WHERE id = ?
    ");

    $stmt->bind_param("dsi", $amount, $status, $id);

    if ($stmt->execute()) {
        set_flash('success', 'PTA Fee updated successfully.');
    } else {
        set_flash('error', 'Failed to update PTA Fee.');
    }

    header("Location: index.php");
    exit;
}

// =====================================================
// DELETE PTA FEE
// =====================================================
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    // Optional safety check (prevent deleting active used fees later)
    $stmt = $conn->prepare("DELETE FROM pta_fees WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        set_flash('success', 'PTA Fee deleted successfully.');
    } else {
        set_flash('error', 'Failed to delete PTA Fee.');
    }

    header("Location: index.php");
    exit;
}

// =====================================================
// INVALID ACCESS
// =====================================================
header("Location: index.php");
exit;
