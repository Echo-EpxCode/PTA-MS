<?php

include '../../config/setup.php';
include '../../config/auth.php';

include '../../includes/header.php';
include '../../includes/student_sidebar.php';

// =====================================================
// CHECK LOGIN
// =====================================================

if (!isset($_SESSION['user_id'])) {
    redirect('../../auth/login.php');
}

$user_id = $_SESSION['user_id'];

// =====================================================
// ACTIVE PTA FEE
// =====================================================

$fee_query = "
    SELECT pta_fees.id, pta_fees.amount, pta_fees.description,
           semesters.semester_name, school_years.school_year
    FROM pta_fees
    INNER JOIN semesters ON pta_fees.semester_id = semesters.id
    INNER JOIN school_years ON pta_fees.school_year_id = school_years.id
    WHERE pta_fees.status = 'active'
    ORDER BY pta_fees.id DESC
    LIMIT 1
";

$fee_result = mysqli_query($conn, $fee_query);
$active_fee = mysqli_fetch_assoc($fee_result);

// =====================================================
// SUBMIT PAYMENT
// =====================================================

if (isset($_POST['submit_payment'])) {

    $pta_fee_id = intval($_POST['pta_fee_id']);
    $reference_number = trim($_POST['reference_number']);
    $payment_method = trim($_POST['payment_method']);
    $amount_paid = floatval($_POST['amount_paid']);

    $proof_image = $_FILES['proof_image']['name'];
    $tmp_name = $_FILES['proof_image']['tmp_name'];

    $upload_dir = "../../assets/uploads/proofs/";

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($proof_image, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        set_flash("Invalid file type.", "danger");
        redirect("index.php");
    }

    $new_name = time() . "_" . $proof_image;
    move_uploaded_file($tmp_name, $upload_dir . $new_name);

    $status = "pending";

    $query = "
        INSERT INTO payments
        (user_id, pta_fee_id, reference_number, payment_method,
         amount_paid, proof_image, status, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "iissdss",
        $user_id,
        $pta_fee_id,
        $reference_number,
        $payment_method,
        $amount_paid,
        $new_name,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {

        set_flash("Payment submitted successfully.", "success");
        redirect("index.php");

    } else {

        set_flash("Failed to submit payment.", "danger");
        redirect("index.php");
    }
}

// =====================================================
// PAYMENT HISTORY
// =====================================================

$history_query = "
    SELECT payments.*,
           semesters.semester_name,
           school_years.school_year
    FROM payments
    INNER JOIN pta_fees ON payments.pta_fee_id = pta_fees.id
    INNER JOIN semesters ON pta_fees.semester_id = semesters.id
    INNER JOIN school_years ON pta_fees.school_year_id = school_years.id
    WHERE payments.user_id = ?
    ORDER BY payments.created_at DESC
";

$stmt = mysqli_prepare($conn, $history_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$history = mysqli_stmt_get_result($stmt);

?>

<div class="main-content text-dark">

    <?php include '../../includes/navbar.php'; ?>

    <div class="container-fluid mt-4">

        <h2 class="fw-bold mb-4">Payments</h2>

        <!-- FLASH MESSAGE -->
        <?php if (isset($_SESSION['flash_message'])): ?>

            <div class="alert alert-<?php echo $_SESSION['flash_type']; ?> alert-dismissible fade show">

                <?php echo $_SESSION['flash_message']; ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>

            <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>

        <?php endif; ?>

        <!-- PAYMENT FORM -->

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <h5 class="fw-bold mb-3 text-black">Submit Payment</h5>

                <?php if ($active_fee): ?>

                    <form method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="pta_fee_id" value="<?php echo $active_fee['id']; ?>">

                        <div class="mb-3">
                            <label>Reference Number</label>
                            <input type="text" name="reference_number" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Payment Method</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="gcash">GCash</option>
                                <option value="cash">Cash</option>
                                <option value="bank">Bank Transfer</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Amount</label>
                            <input type="number" step="0.01" name="amount_paid" value="<?php echo $active_fee['amount']; ?>"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Proof of Payment</label>
                            <input type="file" name="proof_image" class="form-control" required>
                        </div>

                        <button type="submit" name="submit_payment" class="btn btn-primary">
                            Submit Payment
                        </button>

                    </form>

                <?php else: ?>

                    <div class="alert alert-warning">
                        No active PTA fee available.
                    </div>

                <?php endif; ?>

            </div>

        </div>

        <!-- PAYMENT HISTORY -->

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <h5 class="fw-bold mb-3 text-black">Payment History</h5>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>Semester</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($history) > 0): ?>

                                <?php while ($row = mysqli_fetch_assoc($history)): ?>

                                    <tr>

                                        <td>
                                            <?php echo $row['semester_name']; ?>
                                        </td>

                                        <td>₱
                                            <?php echo number_format($row['amount_paid'], 2); ?>
                                        </td>
                                        <td>
                                            <?php echo ucfirst($row['payment_method']); ?>
                                        </td>

                                        <td>
                                            <?php
                                            $badge = 'secondary';
                                            if ($row['status'] == 'approved')
                                                $badge = 'success';
                                            elseif ($row['status'] == 'pending')
                                                $badge = 'warning';
                                            elseif ($row['status'] == 'rejected')
                                                $badge = 'danger';
                                            ?>
                                            <span class="badge bg-<?php echo $badge; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No payment history yet
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../../includes/footer.php'; ?>
