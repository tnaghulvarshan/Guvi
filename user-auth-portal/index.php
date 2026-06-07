<?php include 'includes/header.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h1 class="display-4 fw-bold text-dark mb-4">Welcome to AuthPortal</h1>
            <p class="lead text-muted">A complete internship-level PHP authentication project.</p>
            <hr class="my-4">
            <p class="text-secondary">Features robust security, dual databases (MySQL & MongoDB), and Redis for session management.</p>
            <div id="home-action-buttons" class="mt-4">
                <!-- Dynamically populated via JS -->
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
$(document).ready(function() {
    if (Auth.isLoggedIn()) {
        $('#home-action-buttons').html('<a class="btn btn-primary btn-lg px-4" href="profile.php">Go to Profile</a>');
    } else {
        $('#home-action-buttons').html(
            '<a class="btn btn-primary btn-lg px-4 me-3 shadow-sm" href="login.php">Login</a>' +
            '<a class="btn btn-outline-secondary btn-lg px-4 shadow-sm" href="register.php">Register</a>'
        );
    }
});
</script>
