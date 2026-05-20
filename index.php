<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PTA Payment Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #E0F2F1;
            --secondary: #80CBC4;
            --text: #263339;
            --accent: #408d86;
            --bg: #26A69A;
        }

        body {
            background: linear-gradient(135deg, var(--bg), var(--accent));
            min-height: 100vh;
            color: white;
        }

        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
        }

        .glass {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .btn-custom {
            background: var(--primary);
            color: var(--text);
            font-weight: 600;
            border-radius: 12px;
            padding: 12px 25px;
        }

        .btn-custom:hover {
            background: var(--secondary);
        }

        .feature-card {
            background: rgba(255,255,255,0.15);
            border-radius: 16px;
            padding: 20px;
            height: 100%;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark px-4">
    <span class="navbar-brand fw-bold">
        PTA System
    </span>

    <div>
        <a href="auth/login.php" class="btn btn-light btn-sm me-2">Login</a>
        <a href="auth/register.php" class="btn btn-outline-light btn-sm">Register</a>
    </div>
</nav>

<!-- HERO SECTION -->
<div class="container hero">

    <div class="row w-100 align-items-center">

        <!-- LEFT -->
        <div class="col-lg-6 mb-4">

            <h1 class="fw-bold display-5">
                PTA Payment Management System
            </h1>

            <p class="mt-3 opacity-75">
                A centralized system for managing student PTA fees, payments, approvals, and receipts.
                Built for efficient and transparent school transactions.
            </p>

            <div class="mt-4">
                <a href="auth/login.php" class="btn btn-custom me-2">
                    <i class="bi bi-box-arrow-in-right"></i> Get Started
                </a>

                <a href="auth/register.php" class="btn btn-outline-light">
                    Create Account
                </a>
            </div>

        </div>

        <!-- RIGHT -->
        <div class="col-lg-6">

            <div class="glass">

                <h4 class="mb-4">System Features</h4>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="feature-card">
                            <i class="bi bi-person-check fs-3"></i>
                            <h6 class="mt-2">Student Management</h6>
                            <small>Approve and manage student accounts</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card">
                            <i class="bi bi-cash-coin fs-3"></i>
                            <h6 class="mt-2">Payment Tracking</h6>
                            <small>Monitor PTA fee payments easily</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card">
                            <i class="bi bi-receipt fs-3"></i>
                            <h6 class="mt-2">Receipts</h6>
                            <small>Auto-generated payment receipts</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card">
                            <i class="bi bi-shield-check fs-3"></i>
                            <h6 class="mt-2">Secure System</h6>
                            <small>Session-based authentication</small>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- FOOTER -->
<footer class="text-center py-4">
    <small>© <?php echo date('Y'); ?> PTA System - All Rights Reserved</small>
</footer>

</body>
</html>
