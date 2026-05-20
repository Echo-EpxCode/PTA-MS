<?php
if (!isset($base_url)) {
    $base_url = "/PTA-MS";
}

$current_page = basename($_SERVER['PHP_SELF']);
$full_path = $_SERVER['PHP_SELF'];
?>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">

    <h4 class="text-white text-center py-3 border-bottom">
        PTA Admin
    </h4>

    <ul class="nav flex-column">

        <!-- DASHBOARD -->
        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/admin/dashboard.php"
                class="nav-link text-white <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

        <!-- STUDENTS -->
        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/admin/students/index.php"
                class="nav-link text-white <?= (strpos($full_path, '/students/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i>
                Students
            </a>
        </li>

        <!-- PTA FEES -->
        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/admin/fees/index.php"
                class="nav-link text-white <?= (strpos($full_path, '/fees/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-wallet2 me-2"></i>
                PTA Fees
            </a>
        </li>

        <!-- PAYMENTS -->
        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/admin/payments/index.php"
                class="nav-link text-white <?= (strpos($full_path, '/payments/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-cash-stack me-2"></i>
                Payments
            </a>
        </li>

        <!-- RECEIPTS -->
        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/admin/receipts/index.php"
                class="nav-link text-white <?= (strpos($full_path, '/receipts/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-receipt me-2"></i>
                Receipts
            </a>
        </li>

        <!-- REPORTS -->
        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/admin/reports/index.php"
                class="nav-link text-white <?= (strpos($full_path, '/reports/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>
                Reports
            </a>
        </li>


        <li class="nav-item">
            <hr class="sidebar-divider">
        </li>

        <!-- LOGOUT -->
        <li class="nav-item mt-2">
            <a href="<?= $base_url ?>/auth/logout.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
