<?php include 'reg_process.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Modern Bootstrap UI</title>

    <!-- Bootstrap 5 CSS -->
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
            background: linear-gradient(135deg, var(--bg) 0%, var(--accent) 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: var(--text);
            font-weight: 700;
        }

        p {
            color: var(--text);
            opacity: 0.9;
        }

        button {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--text);
            border: none;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 25px rgba(224, 242, 241, 0.3);
        }

        .register-container {
            min-height: 100vh;
            padding: 2rem 1rem;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding-top: 4rem;
        }

        .register-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow:
                0 20px 40px rgba(38, 166, 154, 0.15),
                0 0 0 1px var(--glass-border);
            max-width: 850px;
            width: 100%;
            padding: 3rem;
            position: relative;
            border: 1px solid var(--glass-border);
            max-height: none;
        }

        .register-card>.row {
            margin: 0;
        }

        .hero-section {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(38, 166, 154, 0.15);
        }

        .hero-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            box-shadow: 0 8px 25px rgba(224, 242, 241, 0.4);
        }

        .hero-icon i {
            font-size: 2.2rem;
            color: var(--text);
        }

        .hero-title {
            font-size: 2.1rem;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            font-size: 1.05rem;
            color: var(--text);
            opacity: 0.85;
            max-width: 450px;
            margin: 0 auto;
        }

        .section {
            margin-bottom: 2.75rem;
        }

        .section:last-child {
            margin-bottom: 2.5rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            margin-bottom: 1.75rem;
            padding-bottom: 0.875rem;
        }

        .section-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 6px 20px rgba(224, 242, 241, 0.3);
        }

        .section-icon i {
            font-size: 1.2rem;
            color: var(--text);
        }

        .section-title {
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0;
            color: var(--text);
        }

        .section-subtitle {
            font-size: 0.92rem;
            opacity: 0.8;
            margin: 0;
            color: var(--text);
        }

        .modern-input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-floating {
            margin-bottom: 0;
        }

        .form-control,
        .form-select {
            background: #fff !important;
            border: 2px solid #e8f4f3 !important;
            border-radius: 14px;
            padding: 1.1rem 1.1rem 0.6rem !important;
            height: auto !important;
            color: var(--text) !important;
            font-size: 0.97rem;
            font-weight: 500;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary) !important;
            box-shadow:
                0 0 0 0.25rem rgba(224, 242, 241, 0.25),
                0 8px 25px rgba(224, 242, 241, 0.2) !important;
            transform: translateY(-1px);
        }

        .form-floating>label {
            color: #6b7280 !important;
            padding-left: 1.1rem;
            font-size: 0.93rem;
            font-weight: 500;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: var(--accent) !important;
            font-weight: 600;
        }

        .btn-primary-modern {
            border-radius: 50px;
            padding: 1.2rem 2.75rem;
            font-size: 1.08rem;
            font-weight: 700;
            box-shadow: 0 12px 35px rgba(224, 242, 241, 0.4);
            position: relative;
            overflow: hidden;
            width: 100%;
            margin-top: 1rem;
        }

        .btn-primary-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s;
        }

        .btn-primary-modern:hover::before {
            left: 100%;
        }

        .btn-primary-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 40px rgba(224, 242, 241, 0.5);
        }

        .file-upload-modern {
            border: 2px dashed #b7e5e0;
            border-radius: 18px;
            padding: 3rem 2.5rem;
            text-align: center;
            background: linear-gradient(135deg, #f8fcfb 0%, #f0f9f8 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            margin: 1.25rem 0;
            position: relative;
        }

        .file-upload-modern:hover,
        .file-upload-modern.dragover {
            border-color: var(--primary);
            background: linear-gradient(135deg, var(--primary) 0%, #f0f9f8 100%);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(224, 242, 241, 0.3);
        }

        .upload-icon {
            font-size: 3.2rem;
            color: var(--accent);
            margin-bottom: 1.25rem;
            display: block;
        }

        .upload-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--text);
        }

        .upload-subtitle {
            font-size: 0.95rem;
            color: #6b7280;
            margin-bottom: 0.25rem;
        }

        .upload-details {
            font-size: 0.88rem;
            color: #9ca3af;
        }

        .action-section {
            margin-top: 2.5rem;
            padding-top: 2.5rem;
            border-top: 1px solid rgba(38, 166, 154, 0.15);
            text-align: center;
        }

        .footer-text {
            margin-top: 2rem;
            padding-top: 1.75rem;
            border-top: 1px solid rgba(38, 166, 154, 0.1);
            text-align: center;
        }

        .link-modern {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
            position: relative;
            padding-bottom: 0.25rem;
        }

        .link-modern::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .link-modern:hover::after {
            width: 100%;
        }

        @media (max-width: 768px) {
            .register-card {
                margin: 0.5rem;
                padding: 2.25rem 1.75rem;
                border-radius: 20px;
            }

            .hero-title {
                font-size: 1.85rem;
            }

            .register-container {
                padding-top: 2rem;
            }
        }
    </style>
</head>

<?php
include_once __DIR__ . '/../config/setup.php';

require_once __DIR__ . '/reg_process.php';
?>

<body>
    <div class="register-container">
        <div class="register-card">
            <!-- Hero Section -->
            <div class="hero-section">
                <div class="hero-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h1 class="hero-title">Create Account</h1>
                <p class="hero-subtitle">Complete your student registration form</p>
            </div>

            <?php display_flash(); ?>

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

            <form method="POST" enctype="multipart/form-data">

                <!-- ACCOUNT INFORMATION -->

                <section class="section">

                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>

                        <div>
                            <h4 class="section-title">
                                Account Information
                            </h4>

                            <p class="section-subtitle">
                                Set up your login credentials
                            </p>
                        </div>
                    </div>

                    <div class="row g-4">

                        <!-- STUDENT ID -->

                        <div class="col-lg-6 col-md-6">

                            <div class="modern-input-group">

                                <div class="form-floating">

                                    <input type="text" class="form-control" id="studentId" name="student_id"
                                        placeholder="2023001" value="<?php echo htmlspecialchars($student_id); ?>"
                                        required>

                                    <label for="studentId">
                                        Student ID *
                                    </label>

                                </div>

                            </div>

                        </div>

                        <!-- USERNAME -->

                        <div class="col-lg-6 col-md-6">

                            <div class="modern-input-group">

                                <div class="form-floating">

                                    <input type="text" class="form-control" id="username" name="username"
                                        placeholder="username" value="<?php echo htmlspecialchars($username); ?>"
                                        required>

                                    <label for="username">
                                        Username *
                                    </label>

                                </div>

                            </div>

                        </div>

                        <!-- PASSWORD -->

                        <div class="col-12">

                            <div class="modern-input-group">

                                <div class="form-floating">

                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Password" required>

                                    <label for="password">
                                        Password *
                                    </label>

                                </div>

                            </div>

                        </div>

                        <!-- CONFIRM PASSWORD -->

                        <div class="col-12">

                            <div class="modern-input-group">

                                <div class="form-floating">

                                    <input type="password" class="form-control" id="confirmPassword"
                                        name="confirm_password" placeholder="Confirm Password" required>

                                    <label for="confirmPassword">
                                        Confirm Password *
                                    </label>

                                </div>

                            </div>

                        </div>

                    </div>

                </section>

                <!-- Personal Information -->
                <section class="section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <div>
                            <h4 class="section-title">Personal Information</h4>
                            <p class="section-subtitle">Basic personal details</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-4 col-md-4">
                            <div class="modern-input-group">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="firstName" placeholder="First Name"
                                        name="first_name" value="<?php echo htmlspecialchars($first_name ?? ''); ?>"
                                        required>
                                    <label for="firstName">First Name *</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="modern-input-group">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="middleName" placeholder="Middle Name"
                                        name="middle_name" value="<?php echo htmlspecialchars($middle_name ?? ''); ?>"
                                        required>
                                    <label for="middleName">Middle Name</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="modern-input-group">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="lastName" placeholder="Last Name"
                                        name="last_name" value="<?php echo htmlspecialchars($last_name ?? ''); ?>"
                                        required>
                                    <label for="lastName">Last Name *</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="modern-input-group">
                                <div class="form-floating">
                                    <select class="form-select" id="sex" name="sex" required>
                                        <option value="Male" <?php echo (($sex ?? '') === 'Male') ? 'selected' : ''; ?>>
                                            Male
                                        </option>
                                        <option value="Female" <?php echo (($sex ?? '') === 'Female') ? 'selected' : ''; ?>>
                                            Female
                                        </option>
                                    </select>
                                    <label for="sex">Sex *</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Contact Information -->
                <section class="section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div>
                            <h4 class="section-title">Contact Information</h4>
                            <p class="section-subtitle">Communication details</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-6 col-md-6">
                            <div class="modern-input-group">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="contactNumber" placeholder="09123456789"
                                        name="contact_number"
                                        value="<?php echo htmlspecialchars($contact_number ?? ''); ?>" required>
                                    <label for="contactNumber">Contact Number *</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="modern-input-group">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="address" placeholder="Complete Address"
                                        name="address" value="<?php echo htmlspecialchars($address ?? ''); ?>" required>
                                    <label for="address">Full Address *</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Academic Information -->
                <section class="section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <div>
                            <h4 class="section-title">Academic Information</h4>
                            <p class="section-subtitle">Your program details</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-4 col-md-4">
                            <div class="modern-input-group">
                                <div class="form-floating">
                                    <select class="form-select" id="course" name="course" required>
                                        <option value="">Select Course</option>
                                        <option value="BS Information Technology">BS Information Technology</option>
                                        <option value="BS Computer Science">BS Computer Science</option>
                                        <option value="BS Civil Engineering">BS Civil Engineering</option>
                                        <option value="BS Mechanical Engineering">BS Mechanical Engineering</option>
                                        <option value="BS Business Administration">BS Business Administration</option>
                                    </select>
                                    <label for="course">Course *</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="modern-input-group">
                                <div class="form-floating">
                                    <select class="form-select" id="yearLevel" name="year_level" required>
                                        <option value="">Select Year</option>
                                        <option value="1st Year">1st Year</option>
                                        <option value="2nd Year">2nd Year</option>
                                        <option value="3rd Year">3rd Year</option>
                                        <option value="4th Year">4th Year</option>
                                    </select>
                                    <label for="yearLevel">Year Level *</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="modern-input-group">
                                <div class="form-floating">
                                    <select class="form-select" id="department" name="department" required>
                                        <option value="">Select Department</option>
                                        <option value="cict">CICT</option>
                                        <option value="coe">College of Engineering</option>
                                        <option value="cba">College of Business</option>
                                        <option value="cas">College of Arts & Sciences</option>
                                    </select>
                                    <label for="department">Department *</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Verification -->
                <section class="section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi-shield-fill-check"></i>
                        </div>
                        <div>
                            <h4 class="section-title">Verification</h4>
                            <p class="section-subtitle">Upload School ID (Required)</p>
                        </div>
                    </div>

                    <div class="file-upload-modern" onclick="document.getElementById('schoolId').click()">
                        <i class="bi bi-cloud-upload upload-icon"></i>
                        <h5 class="upload-title">Drop School ID here</h5>
                        <p class="upload-subtitle">or click to browse files</p>
                        <p class="upload-details">PNG, JPG, PDF • Maximum 5MB</p>
                        <input type="file" id="schoolId" name="school_id_image" class="d-none" accept=".jpg,.jpeg,.png"
                            required>
                    </div>
                </section>

                <!-- Single Action Button -->
                <div class="action-section">
                    <button type="submit" class="btn btn-primary-modern" id="submitBtn">
                        <i class="bi bi-check-lg me-2"></i>
                        Complete Registration
                    </button>
                </div>

                <!-- Footer -->
                <div class="footer-text">
                    <p>Already have an account? <a href="index.php" class="link-modern">Sign in here</a></p>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // =========================================
        // DISABLE SUBMIT BUTTON
        // =========================================

        document.querySelector('form')
            .addEventListener('submit', function () {

                document.getElementById('submitBtn')
                    .disabled = true;
            });

        // =========================================
        // FILE UPLOAD HANDLER
        // =========================================

        const fileUploadArea =
            document.querySelector('.file-upload-modern');

        const fileInput =
            document.getElementById('schoolId');

        fileInput.addEventListener(
            'change',
            handleFileSelect
        );

        // Prevent Default Browser Behavior

        ['dragenter', 'dragover', 'dragleave', 'drop']
            .forEach(eventName => {

                fileUploadArea.addEventListener(
                    eventName,
                    preventDefaults,
                    false
                );
            });

        function preventDefaults(e) {

            e.preventDefault();

            e.stopPropagation();
        }

        // Drag Active State

        ['dragenter', 'dragover']
            .forEach(eventName => {

                fileUploadArea.addEventListener(
                    eventName,
                    () => fileUploadArea.classList.add('dragover'),
                    false
                );
            });

        // Remove Drag State

        ['dragleave', 'drop']
            .forEach(eventName => {

                fileUploadArea.addEventListener(
                    eventName,
                    () => fileUploadArea.classList.remove('dragover'),
                    false
                );
            });

        // Handle Drop

        fileUploadArea.addEventListener(
            'drop',
            handleDrop,
            false
        );

        function handleDrop(e) {

            const files = e.dataTransfer.files;

            fileInput.files = files;

            handleFileSelect({
                target: {
                    files
                }
            });
        }

        // =========================================
        // FILE VALIDATION + PREVIEW
        // =========================================

        function handleFileSelect(e) {

            const file = e.target.files[0];

            if (!file) {
                return;
            }

            // Max 5MB

            if (file.size > 5 * 1024 * 1024) {

                alert('File size must be less than 5MB');

                fileInput.value = '';

                return;
            }

            const uploadTitle =
                fileUploadArea.querySelector('.upload-title');

            const uploadSubtitle =
                fileUploadArea.querySelector('.upload-subtitle');

            const uploadDetails =
                fileUploadArea.querySelector('.upload-details');

            uploadTitle.innerHTML =
                '✅ School ID Uploaded';

            uploadSubtitle.innerHTML =
                file.name;

            uploadDetails.innerHTML =
                'Click to change file';
        }

        // =========================================
        // INPUT ANIMATIONS
        // =========================================

        document.querySelectorAll(
            '.form-control, .form-select'
        ).forEach((input, index) => {

            input.addEventListener('focus', function () {

                this.closest('.modern-input-group')
                    .style.transform = 'translateY(-2px)';
            });

            input.addEventListener('blur', function () {

                this.closest('.modern-input-group')
                    .style.transform = 'translateY(0)';
            });

            // Entrance Animation

            setTimeout(() => {

                input.style.opacity = '0';

                input.style.transform = 'translateY(20px)';

                input.style.transition =
                    `all 0.6s cubic-bezier(0.4, 0, 0.2, 1) ${index * 0.05}s`;

                input.style.opacity = '1';

                input.style.transform = 'translateY(0)';

            }, 200);
        });
    </script>

</body>

</html>
