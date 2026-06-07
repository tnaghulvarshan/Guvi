<?php include 'includes/header.php'; ?>
    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 rounded-3">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 fw-bold">Create Account</h3>
                    <div id="register-alert" class="alert d-none"></div>
                    <form id="register-form">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label text-muted">First Name</label>
                                <input type="text" class="form-control form-control-lg" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label text-muted">Last Name</label>
                                <input type="text" class="form-control form-control-lg" id="last_name" name="last_name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label text-muted">Email address</label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label text-muted">Password</label>
                            <input type="password" class="form-control form-control-lg" id="password" name="password" required>
                            <div class="form-text">Must be at least 6 characters long.</div>
                        </div>
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label text-muted">Confirm Password</label>
                            <input type="password" class="form-control form-control-lg" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3" id="register-btn">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            Register
                        </button>
                        <p class="text-center text-muted mb-0">Already have an account? <a href="login.php" class="text-decoration-none">Login here</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/validation.js"></script>
<script src="assets/js/register.js"></script>
