<?php
include '../../config/setup.php';
include '../../config/auth.php';
include '../../config/session.php';

require_once '../../includes/header.php';
require_once '../../includes/admin_sidebar.php';

// =====================================================
// FETCH RECEIPTS
// =====================================================
$query = "
SELECT
    r.*,
    p.reference_number,
    p.amount_paid,
    u.student_id,
    u.first_name,
    u.last_name
FROM receipts r
LEFT JOIN payments p ON p.id = r.payment_id
LEFT JOIN users u ON u.id = p.user_id
ORDER BY r.id DESC
";

$result = mysqli_query($conn, $query);
?>

<div class="main-content">

    <?php include '../../includes/navbar.php'; ?>

    <div class="container-fluid mt-4">

        <!-- HEADER -->
        <div class="dashboard-header">
            <div>
                <h2>Receipts</h2>
                <p>Official payment records issued by the system</p>
            </div>
        </div>

        <?php display_flash('success'); ?>
        <?php display_flash('error'); ?>

        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table align-middle table-bordered">

                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Receipt No.</th>
                        <th>Student</th>
                        <th>Reference</th>
                        <th>Amount</th>
                        <th>Date Issued</th>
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
                                        <?= htmlspecialchars($row['receipt_number']); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($fullname); ?><br>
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
                                    <?= date('M d, Y h:i A', strtotime($row['generated_at'])); ?>
                                </td>

                                <td class="d-flex gap-2">

                                    <!-- VIEW -->
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#receiptModal<?= $row['id']; ?>">
                                        View
                                    </button>

                                    <!-- DOWNLOAD PDF -->
                                    <a href="download.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-success">
                                        PDF
                                    </a>

                                </td>
                            </tr>

                            <!-- =====================================================
                                RECEIPT MODAL
                            ===================================================== -->
                            <div class="modal fade" id="receiptModal<?= $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title">Receipt Details</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="border p-3 rounded">

                                                <h5 class="mb-3 text-center">OFFICIAL RECEIPT</h5>

                                                <p><strong>Receipt No:</strong>
                                                    <?= htmlspecialchars($row['receipt_number']); ?>
                                                </p>
                                                <p><strong>Student:</strong>
                                                    <?= htmlspecialchars($fullname); ?>
                                                </p>
                                                <p><strong>Student ID:</strong>
                                                    <?= htmlspecialchars($row['student_id']); ?>
                                                </p>
                                                <p><strong>Reference:</strong>
                                                    <?= htmlspecialchars($row['reference_number']); ?>
                                                </p>
                                                <p><strong>Amount Paid:</strong> ₱
                                                    <?= number_format($row['amount_paid'], 2); ?>
                                                </p>
                                                <p><strong>Date:</strong>
                                                    <?= date('M d, Y h:i A', strtotime($row['generated_at'])); ?>
                                                </p>

                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No receipts found
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <?php include '../../includes/footer.php'; ?>

</div>
