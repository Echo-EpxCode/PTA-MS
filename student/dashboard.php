<?php

include '../config/setup.php';
include '../config/auth.php';

include '../includes/header.php';
include '../includes/student_sidebar.php';

// =====================================================
// CHECK STUDENT SESSION
// =====================================================

if (!isset($_SESSION['user_id'])) {

    redirect('../auth/login.php');
}

// =====================================================
// FETCH STUDENT DATA
// =====================================================

$user_id = $_SESSION['user_id'];

$query = "
    SELECT *
    FROM users
    WHERE id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $user_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$student = mysqli_fetch_assoc($result);

// =====================================================
// FETCH ACTIVE PTA FEES
// =====================================================

$fee_query = "
    SELECT
        pta_fees.amount,
        pta_fees.description,
        semesters.semester_name,
        school_years.school_year
    FROM pta_fees

    INNER JOIN semesters
    ON pta_fees.semester_id = semesters.id

    INNER JOIN school_years
    ON pta_fees.school_year_id = school_years.id

    WHERE pta_fees.status = 'active'

    ORDER BY pta_fees.id DESC

    LIMIT 1
";

$fee_result =
    mysqli_query($conn, $fee_query);

$current_fee =
    mysqli_fetch_assoc($fee_result);

// =====================================================
// FETCH PAYMENT HISTORY
// =====================================================

$payment_query = "
    SELECT
        payments.*,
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

    ORDER BY payments.created_at DESC
";

$payment_stmt =
    mysqli_prepare($conn, $payment_query);

mysqli_stmt_bind_param(
    $payment_stmt,
    "i",
    $user_id
);

mysqli_stmt_execute($payment_stmt);

$payments =
    mysqli_stmt_get_result($payment_stmt);

?>

<div class="main-content text-dark">

    <?php include '../includes/navbar.php'; ?>

    <div class="container-fluid mt-4">

        <!-- PAGE HEADER -->

        <div class="mb-4">

            <h2 class="fw-bold text-dark">
                Student Dashboard
            </h2>

            <p class="text-dark">
                Welcome back,
                <?php echo htmlspecialchars($student['first_name']); ?>
            </p>

        </div>

        <!-- SUMMARY CARDS -->

        <div class="row g-4 mb-4">

            <!-- STUDENT INFO -->

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <h5 class="fw-bold text-dark mb-4">
                            Student Information
                        </h5>

                        <p class="mb-2 text-dark">
                            <strong>Student ID:</strong>
                            <?php echo htmlspecialchars($student['student_id']); ?>
                        </p>

                        <p class="mb-2 text-dark">
                            <strong>Course:</strong>
                            <?php echo htmlspecialchars($student['course']); ?>
                        </p>

                        <p class="mb-2 text-dark">
                            <strong>Year Level:</strong>
                            <?php echo htmlspecialchars($student['year_level']); ?>
                        </p>

                        <p class="mb-0 text-dark">
                            <strong>Status:</strong>

                            <span class="badge bg-success">
                                <?php echo ucfirst($student['status']); ?>
                            </span>
                        </p>

                    </div>

                </div>

            </div>

            <!-- CURRENT PTA FEE -->

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <h5 class="fw-bold text-dark mb-4">
                            Current PTA Fee
                        </h5>

                        <?php if ($current_fee): ?>

                            <h2 class="fw-bold text-dark">

                                ₱
                                <?php
                                echo number_format(
                                    $current_fee['amount'],
                                    2
                                );
                                ?>

                            </h2>

                            <p class="mb-1 text-dark">
                                <?php
                                echo htmlspecialchars(
                                    $current_fee['semester_name']
                                );
                                ?>
                            </p>

                            <p class="mb-1 text-dark">
                                <?php
                                echo htmlspecialchars(
                                    $current_fee['school_year']
                                );
                                ?>
                            </p>

                            <small class="text-muted">
                                <?php
                                echo htmlspecialchars(
                                    $current_fee['description']
                                );
                                ?>
                            </small>

                        <?php else: ?>

                            <p class="text-muted mb-0">
                                No active PTA fee available.
                            </p>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <!-- TOTAL PAYMENTS -->

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <h5 class="fw-bold text-dark mb-4">
                            Payment Records
                        </h5>

                        <h2 class="fw-bold text-dark">

                            <?php
                            echo mysqli_num_rows($payments);
                            ?>

                        </h2>

                        <p class="text-muted mb-0">
                            Total submitted payments
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- PAYMENT HISTORY -->

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 py-3">

                <h5 class="fw-bold text-dark mb-0">
                    Payment History
                </h5>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead>

                            <tr>

                                <th class="text-dark">
                                    Semester
                                </th>

                                <th class="text-dark">
                                    School Year
                                </th>

                                <th class="text-dark">
                                    Amount
                                </th>

                                <th class="text-dark">
                                    Payment Method
                                </th>

                                <th class="text-dark">
                                    Status
                                </th>

                                <th class="text-dark">
                                    Date
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if (mysqli_num_rows($payments) > 0): ?>

                                <?php while ($payment = mysqli_fetch_assoc($payments)): ?>

                                    <tr>

                                        <td class="text-dark">

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['semester_name']
                                            );
                                            ?>

                                        </td>

                                        <td class="text-dark">

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['school_year']
                                            );
                                            ?>

                                        </td>

                                        <td class="fw-semibold text-dark">

                                            ₱
                                            <?php
                                            echo number_format(
                                                $payment['amount_paid'],
                                                2
                                            );
                                            ?>

                                        </td>

                                        <td class="text-dark">

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['payment_method']
                                            );
                                            ?>

                                        </td>

                                        <td>

                                            <?php

                                            $badge = 'secondary';

                                            if ($payment['status'] == 'approved') {
                                                $badge = 'success';
                                            } elseif ($payment['status'] == 'pending') {
                                                $badge = 'warning';
                                            } elseif ($payment['status'] == 'rejected') {
                                                $badge = 'danger';
                                            }

                                            ?>

                                            <span class="badge bg-<?php echo $badge; ?>">

                                                <?php
                                                echo ucfirst($payment['status']);
                                                ?>

                                            </span>

                                        </td>

                                        <td class="text-dark">

                                            <?php
                                            echo date(
                                                'M d, Y',
                                                strtotime($payment['created_at'])
                                            );
                                            ?>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="6" class="text-center text-muted py-4">

                                        No payment history found.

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

<?php include '../includes/footer.php'; ?>
