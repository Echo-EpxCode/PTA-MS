<?php

include '../../config/setup.php';
include '../../config/auth.php';

include '../../includes/header.php';
include '../../includes/admin_sidebar.php';

// =====================================================
// FILTERS
// =====================================================

$school_year_filter = $_GET['school_year'] ?? '';
$semester_filter = $_GET['semester'] ?? '';
$status_filter = $_GET['status'] ?? '';

// =====================================================
// FETCH FILTER DROPDOWNS
// =====================================================

$school_years_query = "
    SELECT *
    FROM school_years
    ORDER BY school_year DESC
";

$school_years_result = mysqli_query($conn, $school_years_query);

$semesters_query = "
    SELECT *
    FROM semesters
    ORDER BY id ASC
";

$semesters_result = mysqli_query($conn, $semesters_query);

// =====================================================
// SUMMARY COUNTS
// =====================================================

// TOTAL APPROVED STUDENTS

$total_students_query = "
    SELECT COUNT(*) AS total_students
    FROM users
    WHERE status = 'active'
";

$total_students_result = mysqli_query($conn, $total_students_query);

$total_students =
    mysqli_fetch_assoc($total_students_result)['total_students'] ?? 0;

// TOTAL APPROVED PAYMENTS

$total_paid_query = "
    SELECT COUNT(*) AS total_paid
    FROM payments
    WHERE status = 'approved'
";

$total_paid_result = mysqli_query($conn, $total_paid_query);

$total_paid =
    mysqli_fetch_assoc($total_paid_result)['total_paid'] ?? 0;

// PENDING PAYMENTS

$pending_query = "
    SELECT COUNT(*) AS pending_payments
    FROM payments
    WHERE status = 'pending'
";

$pending_result = mysqli_query($conn, $pending_query);

$pending_payments =
    mysqli_fetch_assoc($pending_result)['pending_payments'] ?? 0;

// TOTAL COLLECTIONS

$total_collection_query = "
    SELECT SUM(amount_paid) AS total_collection
    FROM payments
    WHERE status = 'approved'
";

$total_collection_result = mysqli_query($conn, $total_collection_query);

$total_collection =
    mysqli_fetch_assoc($total_collection_result)['total_collection'] ?? 0;

// =====================================================
// MAIN REPORT QUERY
// =====================================================

$query = "
SELECT
    payments.id,

    users.student_id,
    users.first_name,
    users.last_name,
    users.course,
    users.year_level,

    school_years.school_year,
    semesters.semester_name,

    payments.amount_paid,
    payments.payment_method,
    payments.reference_number,
    payments.status,
    payments.created_at

FROM payments

INNER JOIN users
ON payments.user_id = users.id

INNER JOIN pta_fees
ON payments.pta_fee_id = pta_fees.id

INNER JOIN school_years
ON pta_fees.school_year_id = school_years.id

INNER JOIN semesters
ON pta_fees.semester_id = semesters.id

WHERE 1=1
";

// FILTERS

if (!empty($school_year_filter)) {

    $query .= "
        AND school_years.id = '" .
        mysqli_real_escape_string($conn, $school_year_filter) . "'
    ";
}

if (!empty($semester_filter)) {

    $query .= "
        AND semesters.id = '" .
        mysqli_real_escape_string($conn, $semester_filter) . "'
    ";
}

if (!empty($status_filter)) {

    $query .= "
        AND payments.status = '" .
        mysqli_real_escape_string($conn, $status_filter) . "'
    ";
}

$query .= "
    ORDER BY payments.created_at DESC
";

$result = mysqli_query($conn, $query);

?>

<div class="main-content">

    <?php include '../../includes/navbar.php'; ?>

    <div class="container-fluid mt-4">

        <!-- PAGE HEADER -->

        <!-- HEADER -->
        <div class="dashboard-header">
            <div>
                <h2>Reports</h2>
                <p>Financial and payment collection reports</p>
            </div>
        </div>

        <!-- SUMMARY CARDS -->

        <div class="row g-4 mb-4">

            <!-- TOTAL STUDENTS -->

            <div class="col-lg-3 col-md-6">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <p class="text-muted mb-2">
                                    Total Students
                                </p>

                                <h3 class="fw-bold">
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

            <!-- TOTAL PAID -->

            <div class="col-lg-3 col-md-6">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <p class="text-muted mb-2">
                                    Paid Students
                                </p>

                                <h3 class="fw-bold">
                                    <?php echo $total_paid; ?>
                                </h3>

                            </div>

                            <div class="fs-1 text-success">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- PENDING -->

            <div class="col-lg-3 col-md-6">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <p class="text-muted mb-2">
                                    Pending Payments
                                </p>

                                <h3 class="fw-bold">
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

            <!-- COLLECTION -->

            <div class="col-lg-3 col-md-6">

                <div class="card shadow-sm border-0 h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <p class="text-muted mb-2">
                                    Total Collections
                                </p>

                                <h3 class="fw-bold">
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

        <!-- FILTER SECTION -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body">

                <form method="GET">

                    <div class="row g-3">

                        <!-- SCHOOL YEAR -->

                        <div class="col-lg-3">

                            <select name="school_year" class="form-select">

                                <option value="">
                                    All School Years
                                </option>

                                <?php while ($school_year = mysqli_fetch_assoc($school_years_result)): ?>

                                    <option value="<?php echo $school_year['id']; ?>"
                                        <?php echo ($school_year_filter == $school_year['id']) ? 'selected' : ''; ?>>

                                        <?php echo htmlspecialchars($school_year['school_year']); ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>

                        <!-- SEMESTER -->

                        <div class="col-lg-3">

                            <select name="semester" class="form-select">

                                <option value="">
                                    All Semesters
                                </option>

                                <?php while ($semester = mysqli_fetch_assoc($semesters_result)): ?>

                                    <option value="<?php echo $semester['id']; ?>"
                                        <?php echo ($semester_filter == $semester['id']) ? 'selected' : ''; ?>>

                                        <?php echo htmlspecialchars($semester['semester_name']); ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>

                        <!-- STATUS -->

                        <div class="col-lg-3">

                            <select name="status" class="form-select">

                                <option value="">
                                    All Status
                                </option>

                                <option value="approved"
                                    <?php echo ($status_filter == 'approved') ? 'selected' : ''; ?>>

                                    Approved

                                </option>

                                <option value="pending"
                                    <?php echo ($status_filter == 'pending') ? 'selected' : ''; ?>>

                                    Pending

                                </option>

                                <option value="rejected"
                                    <?php echo ($status_filter == 'rejected') ? 'selected' : ''; ?>>

                                    Rejected

                                </option>

                            </select>

                        </div>

                        <!-- BUTTON -->

                        <div class="col-lg-3">

                            <button type="submit" class="btn btn-dark w-100">

                                <i class="bi bi-funnel-fill me-2"></i>
                                Filter Reports

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <!-- REPORT TABLE -->

        <div class="card shadow-sm border-0">

            <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle table-bordered">

                <thead class="table-dark text-center">

                            <tr>

                                <th>Student</th>
                                <th>Course</th>
                                <th>School Year</th>
                                <th>Semester</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date Paid</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if ($result && mysqli_num_rows($result) > 0): ?>

                                <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                    <tr>

                                        <!-- STUDENT -->

                                        <td>

                                            <div class="fw-semibold">

                                                <?php
                                                echo htmlspecialchars(
                                                    $row['first_name'] . ' ' .
                                                    $row['last_name']
                                                );
                                                ?>

                                            </div>

                                            <small class="text-muted">

                                                <?php
                                                echo htmlspecialchars($row['student_id']);
                                                ?>

                                            </small>

                                        </td>

                                        <!-- COURSE -->

                                        <td>

                                            <div>

                                                <?php
                                                echo htmlspecialchars($row['course']);
                                                ?>

                                            </div>

                                            <small class="text-muted">

                                                <?php
                                                echo htmlspecialchars($row['year_level']);
                                                ?>

                                            </small>

                                        </td>

                                        <!-- SCHOOL YEAR -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars($row['school_year']);
                                            ?>

                                        </td>

                                        <!-- SEMESTER -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars($row['semester_name']);
                                            ?>

                                        </td>

                                        <!-- AMOUNT -->

                                        <td class="fw-semibold">

                                            ₱<?php
                                            echo number_format(
                                                $row['amount_paid'],
                                                2
                                            );
                                            ?>

                                        </td>

                                        <!-- STATUS -->

                                        <td>

                                            <?php

                                            $badge = 'secondary';

                                            if ($row['status'] == 'approved') {
                                                $badge = 'success';
                                            } elseif ($row['status'] == 'pending') {
                                                $badge = 'warning';
                                            } elseif ($row['status'] == 'rejected') {
                                                $badge = 'danger';
                                            }

                                            ?>

                                            <span class="badge bg-<?php echo $badge; ?>">

                                                <?php
                                                echo ucfirst($row['status']);
                                                ?>

                                            </span>

                                        </td>

                                        <!-- DATE -->

                                        <td>

                                            <?php
                                            echo date(
                                                'M d, Y',
                                                strtotime($row['created_at'])
                                            );
                                            ?>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="7" class="text-center py-5 text-muted">

                                        No reports found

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
