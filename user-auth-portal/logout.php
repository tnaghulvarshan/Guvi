<?php include 'includes/header.php'; ?>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5 text-center">
    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
        <span class="visually-hidden">Loading...</span>
    </div>
    <h4 class="mt-3 text-muted">Logging out...</h4>
</div>

<?php include 'includes/footer.php'; ?>
<script>
$(document).ready(function() {
    Auth.logout();
});
</script>
