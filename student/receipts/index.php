<?php

include '../../config/setup.php';
include '../../config/auth.php';

include '../../includes/header.php';
include '../../includes/student_sidebar.php';

// =====================================================
// AUTH CHECK
// =====================================================

if (!isset($_SESSION['user_id'])) {
    redirect('../../auth/login.php');
}

$user_id = $_SESSION['user_id'];

// =====================================================
// FETCH APPROVED PAYMENTS ONLY (RECEIPTS)
// =====================================================

$query = "
    SELECT
        payments.id,
        payments.amount_paid,
        payments.reference_number,
        payments.payment_method,
        payments.created_at,

        pta_fees.description,

        semesters.semester_name,
        school_years.school_year

    FROM payments

    INNER JOIN pta_fees
        ON payments.pta_fee_id = pta_fees.id

    INNER JOIN semesters
        ON pta_fees.semester_id = semesters.id

    INNER JOIN school_years
        ON pta_fees.school_year_id = school_years.id

    WHERE payments.user_id = ?
    AND payments.status = 'approved'

    ORDER BY payments.created_at DESC
";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<div class="main-content text-dark">

    <?php include '../../includes/navbar.php'; ?>

    <div class="container-fluid mt-4">

        <!-- HEADER -->
        <div class="mb-4">

            <h2 class="fw-bold text-dark">Receipts</h2>

            <p class="text-dark">
                Download and view your official PTA payment receipts
            </p>

        </div>

        <!-- RECEIPTS TABLE -->
        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr class="text-dark">

                                <th>Reference No</th>
                                <th>Semester</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Date Approved</th>
                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($result) > 0): ?>

                                <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                    <tr class="text-dark">

                                        <td>
                                            <?php echo htmlspecialchars($row['reference_number']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['semester_name']); ?>
                                            <br>
                                            <small class="text-muted">
                                                <?php echo htmlspecialchars($row['school_year']); ?>
                                            </small>
                                        </td>

                                        <td class="fw-semibold">
                                            ₱
                                            <?php echo number_format($row['amount_paid'], 2); ?>
                                        </td>

                                        <td>
                                            <?php echo ucfirst($row['payment_method']); ?>
                                        </td>

                                        <td>
                                            <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                        </td>

                                        <td>

                                            <a href="view_receipt.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-dark">

                                                View Receipt

                                            </a>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="6" class="text-center text-muted py-4">

                                        No approved receipts available yet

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
