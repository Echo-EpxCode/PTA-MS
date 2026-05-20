<?php

include '../../config/setup.php';
include '../../config/auth.php';
include '../../config/mailer.php';
include '../../config/sms.php';

// =====================================================
// AUTH CHECK (ADMIN ONLY)
// =====================================================

if (!isset($_SESSION['admin_id'])) {
    redirect('../../auth/login.php');
}

// =====================================================
// GET ACTION + PAYMENT ID
// =====================================================

$payment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($payment_id <= 0) {
    set_flash("Invalid payment ID.", "danger");
    redirect("index.php");
}

// =====================================================
// APPROVE PAYMENT
// =====================================================

if (isset($_GET['approve'])) {

    // GET PAYMENT + USER DATA
    $payment = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT payments.*, users.email, users.contact_number, users.first_name
        FROM payments
        INNER JOIN users ON users.id = payments.user_id
        WHERE payments.id = $payment_id
    "));

    $status = "approved";

    $query = "
        UPDATE payments
        SET status = ?,
            verified_at = NOW(),
            updated_at = NOW()
        WHERE id = ?
    ";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $status, $payment_id);

    if (mysqli_stmt_execute($stmt)) {

        // EMAIL
        $subject = "Payment Approved";
        $message = "
            <h3>Payment Approved</h3>
            <p>Hello {$payment['first_name']},</p>
            <p>Your PTA payment has been <b>APPROVED</b>.</p>
            <p>Thank you.</p>
        ";

        send_email($payment['email'], $subject, $message);

        // SMS
        $sms = "PTA Payment Approved. Thank you for your payment.";
        send_sms($payment['contact_number'], $sms);

        set_flash("Payment approved + notification sent.", "success");

    } else {

        set_flash("Approval failed.", "danger");
    }

    redirect("index.php");
}

// =====================================================
// REJECT PAYMENT (OPTIONAL SUPPORT)
// =====================================================

if (isset($_GET['reject'])) {

    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

    $payment = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT payments.*, users.email, users.contact_number, users.first_name
        FROM payments
        INNER JOIN users ON users.id = payments.user_id
        WHERE payments.id = $payment_id
    "));

    $status = "rejected";

    $query = "
        UPDATE payments
        SET status = ?,
            rejection_reason = ?,
            updated_at = NOW()
        WHERE id = ?
    ";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssi", $status, $reason, $payment_id);

    if (mysqli_stmt_execute($stmt)) {

        $subject = "Payment Rejected";
        $message = "
            <h3>Payment Rejected</h3>
            <p>Hello {$payment['first_name']},</p>
            <p>Your payment was <b>REJECTED</b>.</p>
            <p><b>Reason:</b> {$reason}</p>
        ";

        send_email($payment['email'], $subject, $message);

        $sms = "PTA Payment Rejected. Reason: $reason";
        send_sms($payment['contact_number'], $sms);

        set_flash("Payment rejected + notification sent.", "warning");

    } else {

        set_flash("Rejection failed.", "danger");
    }

    redirect("index.php");
}

// =====================================================
// DEFAULT REDIRECT
// =====================================================

redirect("index.php");
