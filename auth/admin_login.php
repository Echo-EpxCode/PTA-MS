<?php

include_once __DIR__ . '/../config/setup.php';

// =====================================================
// REDIRECT IF ALREADY LOGGED IN
// =====================================================

if (isset($_SESSION['admin_id'])) {

    redirect('../admin/dashboard.php');
}

// =====================================================
// INITIALIZE VARIABLES
// =====================================================

$username = '';
$errors = [];

// =====================================================
// HANDLE LOGIN
// =====================================================

if (is_post_request()) {

    $username = sanitize_input($_POST['username']);
    $password = trim($_POST['password']);

    // =====================================================
    // VALIDATION
    // =====================================================

    if (empty($username)) {

        $errors[] = "Username is required.";
    }

    if (empty($password)) {

        $errors[] = "Password is required.";
    }

    // =====================================================
    // CHECK ADMIN ACCOUNT
    // =====================================================

    if (empty($errors)) {

        $query = "
            SELECT *
            FROM admin
            WHERE username = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare(
            $conn,
            $query
        );

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $username
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($admin = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $admin['password_hash'])) {

                // REGENERATE SESSION

                session_regenerate_id(true);

                $_SESSION['admin_id'] =
                    $admin['id'];

                $_SESSION['admin_username'] =
                    $admin['username'];

                $_SESSION['admin_name'] =
                    $admin['first_name'] . ' ' .
                    $admin['last_name'];

                set_flash(
                    "success",
                    "Welcome back, Admin."
                );

                redirect('../admin/dashboard.php');
            } else {

                $errors[] = "Invalid username or password.";
            }
        } else {

            $errors[] = "Invalid username or password.";
        }

        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Admin Login
    </title>

    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #E0F2F1;
            --secondary: #80CBC4;
            --text: #263339;
            --accent: #408d86;
            --bg: #26A69A;
            --glass-bg: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(38, 166, 154, 0.2);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background:
                linear-gradient(135deg,
                    var(--bg) 0%,
                    var(--accent) 100%);

            font-family: Arial, sans-serif;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;

            background: var(--glass-bg);

            border-radius: 24px;

            padding: 40px 35px;

            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.15);

            border: 1px solid var(--glass-border);
        }

        .hero-section {
            text-align: center;
            margin-bottom: 35px;
        }

        .hero-icon {
            width: 90px;
            height: 90px;

            margin: 0 auto 20px;

            border-radius: 20px;

            background:
                linear-gradient(135deg,
                    var(--primary),
                    var(--secondary));

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-icon i {
            font-size: 40px;
            color: var(--text);
        }

        .hero-title {
            font-size: 30px;
            font-weight: bold;
            color: var(--text);
            margin-bottom: 5px;
        }

        .hero-subtitle {
            color: #555;
            margin-bottom: 0;
        }

        .section-title {
            font-size: 22px;
            font-weight: bold;
            color: var(--text);
            margin-bottom: 20px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon {
            position: absolute;
            top: 18px;
            left: 18px;
            z-index: 10;
            color: #666;
        }

        .form-control {
            height: 58px;

            border-radius: 14px;

            border: 2px solid #e4eceb;

            padding-left: 50px;

            font-size: 15px;
        }

        .form-control:focus {
            border-color: var(--secondary);

            box-shadow:
                0 0 0 0.2rem rgba(128, 203, 196, 0.25);
        }

        .btn-login {
            width: 100%;
            height: 55px;

            border: none;

            border-radius: 14px;

            background:
                linear-gradient(135deg,
                    var(--primary),
                    var(--secondary));

            color: var(--text);

            font-weight: bold;

            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
        }

        .footer-text a {
            text-decoration: none;
            color: var(--accent);
            font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="login-card">

        <!-- HERO -->

        <div class="hero-section">

            <div class="hero-icon">

                <i class="bi bi-shield-lock-fill"></i>

            </div>

            <h1 class="hero-title">
                Admin Login
            </h1>

            <p class="hero-subtitle">
                PTA Payment Management System
            </p>

        </div>

        <!-- FLASH MESSAGE -->

        <?php display_flash(); ?>

        <!-- ERROR MESSAGE -->

        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">

                <ul class="mb-0">

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?php echo htmlspecialchars($error); ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>

        <!-- LOGIN FORM -->

        <form method="POST">

            <h4 class="section-title">
                Sign In
            </h4>

            <!-- USERNAME -->

            <div class="input-group-custom">

                <i class="bi bi-person-fill input-icon"></i>

                <input type="text" name="username" class="form-control" placeholder="Enter Username"
                    value="<?php echo htmlspecialchars($username); ?>" required>

            </div>

            <!-- PASSWORD -->

            <div class="input-group-custom">

                <i class="bi bi-lock-fill input-icon"></i>

                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>

            </div>

            <!-- BUTTON -->

            <button type="submit" class="btn btn-login">

                <i class="bi bi-box-arrow-in-right me-2"></i>

                Login as Admin

            </button>

        </form>

        <!-- FOOTER -->

        <div class="footer-text">

            <p class="mb-0">

                Student Login?

                <a href="login.php">
                    Click Here
                </a>

            </p>

        </div>

    </div>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
