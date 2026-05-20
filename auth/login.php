<?php

include '../config/setup.php';
include '../config/session.php';

// =====================================================
// INITIALIZE VARIABLES
// =====================================================

$username = '';
$errors = [];

// =====================================================
// LOGIN PROCESS
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // SANITIZE INPUTS

    $username =
        trim($_POST['username'] ?? '');

    $password =
        trim($_POST['password'] ?? '');

    // VALIDATION

    if (empty($username)) {
        $errors[] = "Username is required.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    // =====================================================
    // CHECK USER
    // =====================================================

    if (empty($errors)) {

        $query = "
            SELECT *
            FROM users
            WHERE username = ?
            LIMIT 1
        ";

        $stmt =
            mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $username
        );

        mysqli_stmt_execute($stmt);

        $result =
            mysqli_stmt_get_result($stmt);

        // USER EXISTS

        if ($result && mysqli_num_rows($result) > 0) {

            $user =
                mysqli_fetch_assoc($result);

            // VERIFY PASSWORD

            if (
                password_verify(
                    $password,
                    $user['password_hash']
                )
            ) {

                // =====================================================
                // CHECK STATUS
                // =====================================================

                // PENDING

                if ($user['status'] === 'pending') {

                    $errors[] =
                        "Your account is still waiting for admin approval.";
                }

                // INACTIVE / DISABLED
                elseif ($user['status'] === 'inactive') {

                    $errors[] =
                        "Your account has been disabled.";
                }

                // ACTIVE LOGIN
                elseif ($user['status'] === 'active') {

                    // REGENERATE SESSION

                    session_regenerate_id(true);

                    // STORE SESSION

                    $_SESSION['user_id'] =
                        $user['id'];

                    $_SESSION['student_id'] =
                        $user['student_id'];

                    $_SESSION['username'] =
                        $user['username'];

                    $_SESSION['full_name'] =
                        $user['first_name'] . ' ' .
                        $user['last_name'];

                    $_SESSION['user_role'] =
                        'student';

                    // SUCCESS MESSAGE

                    set_flash(
                        "success",
                        "Welcome back " .
                        $user['first_name'] . "!"
                    );

                    // REDIRECT

                    header(
                        "Location: ../student/dashboard.php"
                    );

                    exit;
                }

                // UNKNOWN STATUS
                else {

                    $errors[] =
                        "Invalid account status.";
                }
            }

            // WRONG PASSWORD
            else {

                $errors[] =
                    "Invalid username or password.";
            }
        }

        // USER NOT FOUND
        else {

            $errors[] =
                "Invalid username or password.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Student Login
    </title>

    <!-- Bootstrap -->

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
        }

        body {
            background:
                linear-gradient(135deg,
                    var(--bg),
                    var(--accent));

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;

            background: var(--glass-bg);

            border-radius: 25px;

            padding: 40px;

            border: none;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .logo {
            width: 110px;
            height: 110px;
            object-fit: contain;
        }

        .form-control {
            border-radius: 14px;
            padding: 14px 16px 14px 45px;
            border: 2px solid #e9ecef;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: none;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 10;
        }

        .btn-login {
            background:
                linear-gradient(135deg,
                    var(--primary),
                    var(--secondary));

            border: none;

            color: var(--text);

            padding: 14px;

            border-radius: 14px;

            font-weight: 600;

            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
        }
    </style>

</head>

<body>

    <div class="login-card">

        <!-- LOGO -->

        <div class="text-center mb-4">

            <img src="../assets/images/pta-logo.png" class="logo mb-3" alt="PTA Logo">

            <h3 class="fw-bold text-dark">
                PTA Payment Management
            </h3>

            <p class="text-muted mb-0">
                Student Login Portal
            </p>

        </div>

        <!-- FLASH MESSAGE -->

        <?php display_flash(); ?>

        <!-- ERRORS -->

        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger alert-dismissible fade show">

                <ul class="mb-0">

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?php echo htmlspecialchars($error); ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>

        <?php endif; ?>

        <!-- FORM -->

        <form method="POST">

            <!-- USERNAME -->

            <div class="mb-3">

                <label class="form-label fw-semibold text-dark">
                    Username
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-person-fill"></i>

                    <input type="text" name="username" class="form-control" placeholder="Enter username"
                        value="<?php echo htmlspecialchars($username); ?>" required>

                </div>

            </div>

            <!-- PASSWORD -->

            <div class="mb-4">

                <label class="form-label fw-semibold text-dark">
                    Password
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-lock-fill"></i>

                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>

                </div>

            </div>

            <!-- BUTTON -->

            <button type="submit" class="btn btn-login w-100">

                <i class="bi bi-box-arrow-in-right me-2"></i>

                Sign In

            </button>

        </form>

        <!-- FOOTER -->

        <div class="text-center mt-4">

            <small class="text-muted">

                Don't have an account?

                <a href="register.php" class="text-decoration-none fw-semibold">

                    Register

                </a>

            </small>

        </div>

    </div>

    <?php if (isset($_SESSION['success_popup'])): ?>

        <script>

            alert("<?php echo $_SESSION['success_popup']; ?>");

        </script>

        <?php unset($_SESSION['success_popup']); ?>

    <?php endif; ?>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
