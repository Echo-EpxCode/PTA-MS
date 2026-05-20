<?php
include '../../config/setup.php';
include '../../config/auth.php';
require_once __DIR__ . '/../../config/session.php';

require_once '../../includes/header.php';
require_once '../../includes/admin_sidebar.php';

// =====================================================
// FETCH PAYMENTS
// =====================================================
$query = "
SELECT
    p.*,
    u.student_id,
    u.first_name,
    u.last_name,
    f.amount AS fee_amount
FROM payments p
LEFT JOIN users u ON u.id = p.user_id
LEFT JOIN pta_fees f ON f.id = p.pta_fee_id
ORDER BY p.id DESC
";

$result = mysqli_query($conn, $query);
?>

<div class="main-content">

    <?php include '../../includes/navbar.php'; ?>

    <div class="container-fluid mt-4">

        <!-- HEADER -->
        <div class="dashboard-header">
            <div>
                <h2>Payment Verification</h2>
                <p>Approve or reject student payments</p>
            </div>
        </div>
        <?php
        if (isset($_SESSION['flash_message'])):
            ?>

            <div class="alert alert-<?php echo $_SESSION['flash_type']; ?> alert-dismissible fade show text-dark">

                <?php echo $_SESSION['flash_message']; ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>

            <?php
            unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        endif;
        ?>

        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table align-middle table-bordered">

                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Reference</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Proof</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result && mysqli_num_rows($result) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <?php
                            $fullname = $row['first_name'] . ' ' . $row['last_name'];
                            ?>

                            <tr>
                                <td>
                                    <?= $row['id']; ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($fullname); ?>
                                    </strong><br>
                                    <small>
                                        <?= htmlspecialchars($row['student_id']); ?>
                                    </small>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['reference_number']); ?>
                                </td>

                                <td>₱
                                    <?= number_format($row['amount_paid'], 2); ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?=
                                        $row['status'] === 'approved' ? 'success' :
                                        ($row['status'] === 'rejected' ? 'danger' : 'warning');
                                    ?>">
                                        <?= $row['status']; ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if (!empty($row['proof_image'])): ?>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#proofModal<?= $row['id']; ?>">
                                            View
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted">No file</span>
                                    <?php endif; ?>
                                </td>

                                <td class="d-flex gap-2">

                                    <!-- APPROVE -->
                                    <?php if ($row['status'] === 'pending'): ?>

                                        <a href="process.php?approve=<?= $row['id']; ?>" class="btn btn-sm btn-outline-success">
                                            Approve
                                        </a>

                                        <!-- REJECT MODAL BUTTON -->
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#rejectModal<?= $row['id']; ?>">
                                            Reject
                                        </button>

                                    <?php else: ?>

                                        <span class="text-muted">Completed</span>

                                    <?php endif; ?>

                                </td>
                            </tr>

                            <!-- =====================================================
                                PROOF MODAL
                            ===================================================== -->
                            <div class="modal fade" id="proofModal<?= $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title">Payment Proof</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body text-center">

                                            <img src="../../assets/uploads/payments/<?= htmlspecialchars($row['proof_image']); ?>"
                                                class="img-fluid rounded">

                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- =====================================================
                                REJECT MODAL
                            ===================================================== -->
                            <div class="modal fade" id="rejectModal<?= $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <form method="POST" action="process.php">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Reject Payment</h5>
                                                <button class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <input type="hidden" name="id" value="<?= $row['id']; ?>">

                                                <div class="mb-3">
                                                    <label>Reason</label>
                                                    <textarea name="reason" class="form-control" required></textarea>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button class="btn btn-danger" name="reject_payment">
                                                    Reject
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No payments found
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <?php include '../../includes/footer.php'; ?>

</div>
