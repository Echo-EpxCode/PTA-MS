<?php

include '../config/setup.php';
include '../config/auth.php';

include '../includes/header.php';
include '../includes/admin_sidebar.php';

// =====================================================
// TOTAL ACTIVE STUDENTS
// =====================================================

$total_students_query = "
    SELECT COUNT(*) AS total_students
    FROM users
    WHERE status = 'active'
";

$total_students_result =
    mysqli_query($conn, $total_students_query);

$total_students =
    mysqli_fetch_assoc($total_students_result)['total_students'] ?? 0;

// =====================================================
// TOTAL PENDING PAYMENTS
// =====================================================

$pending_payments_query = "
    SELECT COUNT(*) AS pending_payments
    FROM payments
    WHERE status = 'pending'
";

$pending_payments_result =
    mysqli_query($conn, $pending_payments_query);

$pending_payments =
    mysqli_fetch_assoc($pending_payments_result)['pending_payments'] ?? 0;

// =====================================================
// TOTAL APPROVED PAYMENTS
// =====================================================

$approved_payments_query = "
    SELECT COUNT(*) AS approved_payments
    FROM payments
    WHERE status = 'approved'
";

$approved_payments_result =
    mysqli_query($conn, $approved_payments_query);

$approved_payments =
    mysqli_fetch_assoc($approved_payments_result)['approved_payments'] ?? 0;

// =====================================================
// TOTAL COLLECTIONS
// =====================================================

$total_collection_query = "
    SELECT SUM(amount_paid) AS total_collection
    FROM payments
    WHERE status = 'approved'
";

$total_collection_result =
    mysqli_query($conn, $total_collection_query);

$total_collection =
    mysqli_fetch_assoc($total_collection_result)['total_collection'] ?? 0;

// =====================================================
// RECENT PAYMENTS
// =====================================================

$recent_payments_query = "
SELECT
    payments.id,
    payments.amount_paid,
    payments.status,
    payments.created_at,

    users.student_id,
    users.first_name,
    users.last_name,

    semesters.semester_name

FROM payments

INNER JOIN users
ON payments.user_id = users.id

INNER JOIN pta_fees
ON payments.pta_fee_id = pta_fees.id

INNER JOIN semesters
ON pta_fees.semester_id = semesters.id

ORDER BY payments.created_at DESC

LIMIT 5
";

$recent_payments_result =
    mysqli_query($conn, $recent_payments_query);

// =====================================================
// RECENT STUDENTS
// =====================================================

$recent_students_query = "
    SELECT
        id,
        student_id,
        first_name,
        last_name,
        course,
        status,
        created_at
    FROM users
    ORDER BY created_at DESC
    LIMIT 5
";

$recent_students_result =
    mysqli_query($conn, $recent_students_query);

?>

<div class="main-content text-dark">

    <?php include '../includes/navbar.php'; ?>

    <div class="container-fluid mt-4">


        <!-- HEADER -->
        <div class="dashboard-header">
            <div>
                <h2>Dashboard</h2>
                <p>PTA Payment Management System Overview</p>
            </div>
        </div>

        <!-- SUMMARY CARDS -->

        <div class="row g-4 mb-4">

            <!-- TOTAL STUDENTS -->

            <div class="col-lg-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <p class="text-dark mb-2">
                                    Total Students
                                </p>

                                <h3 class="fw-bolder text-black mb-0 display-6">
                                    <?php echo $total_students; ?>
                                </h3>

                            </div>

                            <div class="fs-1 text-primary">

                                <i class="bi bi-people-fill"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- PENDING PAYMENTS -->

            <div class="col-lg-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <p class="text-dark mb-2">
                                    Pending Payments
                                </p>

                                <h3 class="fw-bolder text-black mb-0 display-6">
                                    <?php echo $pending_payments; ?>
                                </h3>

                            </div>

                            <div class="fs-1 text-warning">

                                <i class="bi bi-clock-history"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- APPROVED PAYMENTS -->

            <div class="col-lg-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <p class="text-dark mb-2">
                                    Approved Payments
                                </p>

                                <h3 class="fw-bolder text-black mb-0 display-6">
                                    <?php echo $approved_payments; ?>
                                </h3>

                            </div>

                            <div class="fs-1 text-success">

                                <i class="bi bi-check-circle-fill"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- COLLECTIONS -->

            <div class="col-lg-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <p class="text-dark mb-2">
                                    Total Collections
                                </p>

                                <h3 class="fw-bolder text-black mb-0 display-6">
                                    ₱<?php echo number_format($total_collection, 2); ?>
                                </h3>

                            </div>

                            <div class="fs-1 text-dark">

                                <i class="bi bi-cash-stack"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- TABLES -->

        <div class="row g-4">

            <!-- RECENT PAYMENTS -->

            <div class="col-lg-7">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white border-0 py-3">

                        <h5 class="fw-bolder text-black mb-0 display-6">
                            Recent Payments
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">


                            <table class="table align-middle table-bordered">

                                <thead class="table-dark text-center">

                                    <tr>

                                        <th>Student</th>
                                        <th>Semester</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php if ($recent_payments_result && mysqli_num_rows($recent_payments_result) > 0): ?>

                                        <?php while ($payment = mysqli_fetch_assoc($recent_payments_result)): ?>

                                            <tr>

                                                <!-- STUDENT -->

                                                <td>

                                                    <div class="fw-semibold">

                                                        <?php
                                                        echo htmlspecialchars(
                                                            $payment['first_name'] . ' ' .
                                                            $payment['last_name']
                                                        );
                                                        ?>

                                                    </div>

                                                    <small class="text-dark">

                                                        <?php
                                                        echo htmlspecialchars($payment['student_id']);
                                                        ?>

                                                    </small>

                                                </td>

                                                <!-- SEMESTER -->

                                                <td>

                                                    <?php
                                                    echo htmlspecialchars($payment['semester_name']);
                                                    ?>

                                                </td>

                                                <!-- AMOUNT -->

                                                <td class="fw-semibold">

                                                    ₱<?php
                                                    echo number_format(
                                                        $payment['amount_paid'],
                                                        2
                                                    );
                                                    ?>

                                                </td>

                                                <!-- STATUS -->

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

                                                <!-- DATE -->

                                                <td>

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

                                            <td colspan="5" class="text-center py-4 text-dark">

                                                No payment records found

                                            </td>

                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RECENT STUDENTS -->

            <div class="col-lg-5">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white border-0 py-3">

                        <h5 class="fw-bolder text-black mb-0 display-6">
                            Recent Students
                        </h5>

                    </div>

                    <div class="card-body">

                        <?php if ($recent_students_result && mysqli_num_rows($recent_students_result) > 0): ?>

                            <?php while ($student = mysqli_fetch_assoc($recent_students_result)): ?>

                                <div class="d-flex justify-content-between align-items-center py-3 border-bottom">

                                    <div>

                                        <div class="fw-semibold">

                                            <?php
                                            echo htmlspecialchars(
                                                $student['first_name'] . ' ' .
                                                $student['last_name']
                                            );
                                            ?>

                                        </div>

                                        <small class="text-dark">

                                            <?php
                                            echo htmlspecialchars($student['student_id']);
                                            ?>

                                            •

                                            <?php
                                            echo htmlspecialchars($student['course']);
                                            ?>

                                        </small>

                                    </div>

                                    <div>

                                        <?php

                                        $badge = 'secondary';

                                        if ($student['status'] == 'active') {
                                            $badge = 'success';
                                        } elseif ($student['status'] == 'pending') {
                                            $badge = 'warning';
                                        } elseif ($student['status'] == 'rejected') {
                                            $badge = 'danger';
                                        }

                                        ?>

                                        <span class="badge bg-<?php echo $badge; ?>">

                                            <?php
                                            echo ucfirst($student['status']);
                                            ?>

                                        </span>

                                    </div>

                                </div>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <div class="text-center py-4 text-dark">

                                No students found

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>
