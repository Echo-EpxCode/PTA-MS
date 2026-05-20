<?php
include '../../config/setup.php';
include '../../config/auth.php';
include '../../config/session.php';

require_once '../../includes/header.php';
require_once '../../includes/admin_sidebar.php';

// =====================================================
// FETCH SCHOOL YEARS
// =====================================================
$years = mysqli_query($conn, "SELECT * FROM school_years ORDER BY id DESC");

// =====================================================
// FETCH SEMESTERS
// =====================================================
$semesters = mysqli_query($conn, "SELECT * FROM semesters");

// =====================================================
// FETCH PTA FEES
// =====================================================
$query = "
SELECT
    pf.*,
    sy.school_year,
    s.semester_name
FROM pta_fees pf
LEFT JOIN school_years sy ON sy.id = pf.school_year_id
LEFT JOIN semesters s ON s.id = pf.semester_id
ORDER BY pf.id DESC
";

$fees = mysqli_query($conn, $query);
?>

<div class="main-content">

    <?php include '../../includes/navbar.php'; ?>

    <div class="container-fluid mt-4">

        <!-- HEADER -->
        <div class="dashboard-header">
            <div>
                <h2>PTA Fees Management</h2>
                <p>Create, update, and manage PTA fee settings</p>
            </div>

            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                + Add Fee
            </button>
        </div>

        <?php display_flash('success'); ?>
        <?php display_flash('error'); ?>

        <!-- =====================================================
            TABLE (NO BORDER, CLEAN UI)
        ===================================================== -->
        <div class="table-responsive">

         <table class="table align-middle table-bordered">

                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>School Year</th>
                        <th>Semester</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody class="text-center">

                    <?php if ($fees && mysqli_num_rows($fees) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($fees)): ?>

                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= htmlspecialchars($row['school_year']); ?></td>
                                <td><?= htmlspecialchars($row['semester_name']); ?></td>
                                <td>₱<?= number_format($row['amount'], 2); ?></td>

                                <td>
                                    <span class="badge bg-<?= $row['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                        <?= $row['status']; ?>
                                    </span>
                                </td>

                                <td class="d-flex gap-2 text-center justify-content-center">

                                    <!-- EDIT -->
                                    <button class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal<?= $row['id']; ?>">
                                        Edit
                                    </button>

                                    <!-- DELETE -->
                                    <a href="process.php?delete=<?= $row['id']; ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this fee?')">
                                        Delete
                                    </a>

                                </td>
                            </tr>

                            <!-- =====================================================
                                EDIT MODAL
                            ===================================================== -->
                            <div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form method="POST" action="process.php">

                                            <div class="modal-header">
                                                <h5 class="modal-title text-dark">Edit PTA Fee</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <input type="hidden" name="id" value="<?= $row['id']; ?>">

                                                <div class="mb-3">
                                                    <label>Amount</label>
                                                    <input type="number" step="0.01" name="amount"
                                                           class="form-control"
                                                           value="<?= $row['amount']; ?>" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="active" <?= $row['status'] === 'active' ? 'selected' : ''; ?>>
                                                            Active
                                                        </option>
                                                        <option value="inactive" <?= $row['status'] === 'inactive' ? 'selected' : ''; ?>>
                                                            Inactive
                                                        </option>
                                                    </select>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button class="btn btn-primary" name="update_fee">
                                                    Save Changes
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No PTA fees found
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>
    </div>

    <!-- =====================================================
        CREATE MODAL
    ===================================================== -->
    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <form method="POST" action="process.php">

                    <div class="modal-header">
                        <h5 class="modal-title text-dark">Add PTA Fee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label>School Year</label>
                            <select name="school_year_id" class="form-select" required>
                                <?php while ($y = mysqli_fetch_assoc($years)): ?>
                                    <option value="<?= $y['id']; ?>">
                                        <?= $y['school_year']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Semester</label>
                            <select name="semester_id" class="form-select" required>
                                <?php while ($s = mysqli_fetch_assoc($semesters)): ?>
                                    <option value="<?= $s['id']; ?>">
                                        <?= $s['semester_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Amount</label>
                            <input type="number" step="0.01" name="amount"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary" name="create_fee">
                            Save Fee
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</div>

<?php include '../../includes/footer.php'; ?>
