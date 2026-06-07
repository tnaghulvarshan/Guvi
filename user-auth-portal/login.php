<?php include 'includes/header.php'; ?>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow border-0 rounded-3">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 fw-bold">Sign In</h3>
                    <div id="login-alert" class="alert d-none"></div>
                    <form id="login-form">
                        <div class="mb-3">
                            <label for="email" class="form-label text-muted">Email address</label>
                            <input type="email" class="form-control form-control-lg" id="email" name="email" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label text-muted">Password</label>
                            <input type="password" class="form-control form-control-lg" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3" id="login-btn">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            Login
                        </button>
                        <p class="text-center text-muted mb-0">Don't have an account? <a href="register.php" class="text-decoration-none">Register here</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/validation.js"></script>
<script src="assets/js/login.js"></script>
