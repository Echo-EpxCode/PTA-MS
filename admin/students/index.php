<?php

include '../../config/setup.php';
include '../../config/auth.php';
include '../../includes/header.php';
include '../../includes/admin_sidebar.php';

// =====================================================
// FETCH ONLY PENDING STUDENTS
// =====================================================

$query = "SELECT * FROM users WHERE status = 'pending' ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$students = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $students[] = $row;
    }
}
?>


<div class="main-content">

    <?php include '../../includes/navbar.php'; ?>


    <div class="container-fluid mt-4">

        <!-- HEADER -->
        <div class="dashboard-header">
            <div>
                <h2>Student Management</h2>
                <p>Approve, reject, and manage student accounts</p>
            </div>
        </div>

        <?php display_flash(); ?>
        <div class="card border-0 shadow-sm mt-4">

            <div class="card-header bg-white border-0">

                <h2 class="fw-bold text-dark">
                    Pending Students
                </h2>

            </div>
            <div class="card-body">
                <!-- TABLE -->
                <div class="table-responsive">

                    <table class="table align-middle table-bordered">

                        <thead class="table-dark text-center">
                            <tr>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Course</th>
                                <th>Year</th>
                                <th>Status</th>
                                <th>School ID</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($students)): ?>
                                <?php foreach ($students as $s): ?>

                                    <?php
                                    $full_name = trim(
                                        $s['first_name'] . ' ' .
                                        $s['middle_name'] . ' ' .
                                        $s['last_name']
                                    );
                                    ?>

                                    <tr>

                                        <td><?= htmlspecialchars($s['student_id']); ?></td>

                                        <td><?= htmlspecialchars($full_name); ?></td>

                                        <td><?= htmlspecialchars($s['course']); ?></td>

                                        <td><?= htmlspecialchars($s['year_level']); ?></td>

                                        <td>
                                            <span class="badge bg-secondary">
                                                <?= htmlspecialchars($s['status']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php if (!empty($s['school_id_image'])): ?>
                                                <button class="btn btn-sm btn-outline-dark" data-bs-toggle="modal"
                                                    data-bs-target="#idModal"
                                                    data-image="<?= htmlspecialchars($s['school_id_image']); ?>">
                                                    View
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted">No image</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>

                                            <!-- APPROVE -->
                                            <a href="action.php?approve=1&id=<?= $s['id']; ?>" class="btn btn-sm btn-success">
                                                Approve
                                            </a>

                                            <!-- REJECT (DELETE) -->
                                            <a href="action.php?reject=1&id=<?= $s['id']; ?>" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Reject and delete this student?');">
                                                Reject
                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>
                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No students found
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>
            </div>
        </div>

        <!-- =====================================================
APPROVED STUDENTS TABLE
===================================================== -->

        <?php

        $approved_query = "
    SELECT *
    FROM users
    WHERE status = 'active'
    ORDER BY id DESC
";

        $approved_result = mysqli_query($conn, $approved_query);

        ?>

        <div class="card border-0 shadow-sm mt-4">

            <div class="card-header bg-white border-0">

                <h2 class="fw-bold text-dark">
                    Approved Students
                </h2>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table align-middle table-bordered">

                        <thead class="table-dark text-center">

                            <tr>

                                <th>ID</th>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Course</th>
                                <th>Year Level</th>
                                <th>Department</th>
                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if ($approved_result && mysqli_num_rows($approved_result) > 0): ?>

                                <?php while ($student = mysqli_fetch_assoc($approved_result)): ?>

                                    <tr>

                                        <!-- ID -->

                                        <td class="fw-semibold text-dark">

                                            <?php echo $student['id']; ?>

                                        </td>

                                        <!-- STUDENT ID -->

                                        <td class="text-dark">

                                            <?php echo htmlspecialchars($student['student_id']); ?>

                                        </td>

                                        <!-- FULL NAME -->

                                        <td class="text-dark">

                                            <?php
                                            echo htmlspecialchars(
                                                $student['first_name'] . ' ' .
                                                $student['middle_name'] . ' ' .
                                                $student['last_name']
                                            );
                                            ?>

                                        </td>

                                        <!-- COURSE -->

                                        <td class="text-dark">

                                            <?php echo htmlspecialchars($student['course']); ?>

                                        </td>

                                        <!-- YEAR -->

                                        <td class="text-dark">

                                            <?php echo htmlspecialchars($student['year_level']); ?>

                                        </td>

                                        <!-- DEPARTMENT -->

                                        <td class="text-dark">

                                            <?php echo htmlspecialchars($student['department']); ?>

                                        </td>

                                        <!-- ACTION -->

                                        <td>

                                            <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#studentModal<?php echo $student['id']; ?>">

                                                View Details

                                            </button>

                                        </td>

                                    </tr>

                                    <!-- =====================================================
                                    STUDENT MODAL
                                    ===================================================== -->

                                    <div class="modal fade" id="studentModal<?php echo $student['id']; ?>" tabindex="-1">

                                        <div class="modal-dialog modal-lg modal-dialog-centered">

                                            <div class="modal-content border-0">

                                                <!-- HEADER -->

                                                <div class="modal-header border-0">

                                                    <h5 class="modal-title fw-bold text-dark">

                                                        Student Information

                                                    </h5>

                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>

                                                </div>

                                                <!-- BODY -->

                                                <div class="modal-body">

                                                    <!-- IMAGE -->

                                                    <div class="text-center mb-4">

                                                        <?php if (!empty($student['school_id_image'])): ?>

                                                            <img src="../../assets/uploads/school_ids/<?php echo htmlspecialchars($student['school_id_image']); ?>"
                                                                class="img-fluid rounded shadow-sm"
                                                                style="max-height: 350px; object-fit: cover;">

                                                        <?php else: ?>

                                                            <div class="alert alert-secondary">

                                                                No ID Image Uploaded

                                                            </div>

                                                        <?php endif; ?>

                                                    </div>

                                                    <!-- INFORMATION -->

                                                    <div class="row g-3">

                                                        <div class="col-md-6">

                                                            <div class="border rounded p-3 h-100">

                                                                <small class="text-secondary d-block">
                                                                    Student ID
                                                                </small>

                                                                <div class="fw-semibold text-dark">
                                                                    <?php echo htmlspecialchars($student['student_id']); ?>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">

                                                            <div class="border rounded p-3 h-100">

                                                                <small class="text-secondary d-block">
                                                                    Username
                                                                </small>

                                                                <div class="fw-semibold text-dark">
                                                                    <?php echo htmlspecialchars($student['username']); ?>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">

                                                            <div class="border rounded p-3 h-100">

                                                                <small class="text-secondary d-block">
                                                                    Full Name
                                                                </small>

                                                                <div class="fw-semibold text-dark">

                                                                    <?php
                                                                    echo htmlspecialchars(
                                                                        $student['first_name'] . ' ' .
                                                                        $student['middle_name'] . ' ' .
                                                                        $student['last_name']
                                                                    );
                                                                    ?>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">

                                                            <div class="border rounded p-3 h-100">

                                                                <small class="text-secondary d-block">
                                                                    Sex
                                                                </small>

                                                                <div class="fw-semibold text-dark">
                                                                    <?php echo htmlspecialchars($student['sex']); ?>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">

                                                            <div class="border rounded p-3 h-100">

                                                                <small class="text-secondary d-block">
                                                                    Contact Number
                                                                </small>

                                                                <div class="fw-semibold text-dark">
                                                                    <?php echo htmlspecialchars($student['contact_number']); ?>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-md-6">

                                                            <div class="border rounded p-3 h-100">

                                                                <small class="text-secondary d-block">
                                                                    Address
                                                                </small>

                                                                <div class="fw-semibold text-dark">
                                                                    <?php echo htmlspecialchars($student['address']); ?>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <div class="border rounded p-3 h-100">

                                                                <small class="text-secondary d-block">
                                                                    Course
                                                                </small>

                                                                <div class="fw-semibold text-dark">
                                                                    <?php echo htmlspecialchars($student['course']); ?>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <div class="border rounded p-3 h-100">

                                                                <small class="text-secondary d-block">
                                                                    Year Level
                                                                </small>

                                                                <div class="fw-semibold text-dark">
                                                                    <?php echo htmlspecialchars($student['year_level']); ?>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <div class="border rounded p-3 h-100">

                                                                <small class="text-secondary d-block">
                                                                    Department
                                                                </small>

                                                                <div class="fw-semibold text-dark">
                                                                    <?php echo htmlspecialchars($student['department']); ?>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="col-12">

                                                            <div class="border rounded p-3">

                                                                <small class="text-secondary d-block">
                                                                    Registered At
                                                                </small>

                                                                <div class="fw-semibold text-dark">

                                                                    <?php
                                                                    echo date(
                                                                        "F d, Y h:i A",
                                                                        strtotime($student['created_at'])
                                                                    );
                                                                    ?>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="7" class="text-center py-4 text-dark">

                                        No approved students found

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- MODAL -->
    <div class="modal fade" id="idModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">School ID</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid" style="max-height: 400px;">
                </div>

            </div>
        </div>
    </div>



    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const modal = document.getElementById('idModal');
            const image = document.getElementById('modalImage');

            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const img = button.getAttribute('data-image');
                image.src = "<?= $base_url ?>/assets/uploads/school_ids/" + img;
            });
        });
    </script>

    <?php include '../../includes/footer.php'; ?>
