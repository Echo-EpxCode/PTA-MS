<?php

$current_page =
    basename($_SERVER['PHP_SELF']);

$base_url = "/PTA-MS";

?>

<!-- =====================================================
SIDEBAR
===================================================== -->

<div class="sidebar" id="sidebar">

    <!-- LOGO / TITLE -->

    <div class="text-center py-4 border-bottom">

        <h4 class="text-white fw-bold mb-1">
            PTA Student
        </h4>

        <small class="text-light">

            Payment Portal

        </small>

    </div>

    <!-- NAVIGATION -->

    <ul class="nav flex-column py-3">

        <!-- DASHBOARD -->

        <li class="nav-item mb-2">

            <a href="<?php echo $base_url; ?>/student/dashboard.php"
                class="nav-link text-white <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">

                <i class="bi bi-speedometer2 me-2"></i>

                Dashboard

            </a>

        </li>

        <!-- PAYMENTS -->

        <li class="nav-item mb-2">

            <a href="<?php echo $base_url; ?>/student/payments/index.php"
                class="nav-link text-white <?php echo ($current_page == 'index.php' && strpos($_SERVER['PHP_SELF'], '/payments/') !== false) ? 'active' : ''; ?>">

                <i class="bi bi-wallet2 me-2"></i>

                Payments

            </a>

        </li>

        <!-- RECEIPTS -->

        <li class="nav-item mb-2">

            <a href="<?php echo $base_url; ?>/student/receipts/index.php"
                class="nav-link text-white <?php echo ($current_page == 'index.php' && strpos($_SERVER['PHP_SELF'], '/receipts/') !== false) ? 'active' : ''; ?>">

                <i class="bi bi-receipt me-2"></i>

                Receipts

            </a>

        </li>



        <!-- DIVIDER -->

        <li class="nav-item my-2">

            <hr class="sidebar-divider">

        </li>

        <!-- LOGOUT -->

        <li class="nav-item">

            <a href="<?php echo $base_url; ?>/auth/logout.php" class="nav-link text-danger">

                <i class="bi bi-box-arrow-right me-2"></i>

                Logout

            </a>

        </li>

    </ul>

</div>

<!-- =====================================================
SIDEBAR OVERLAY
===================================================== -->

<div class="sidebar-overlay" id="sidebarOverlay"></div>
