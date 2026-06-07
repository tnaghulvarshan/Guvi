<?php include 'includes/header.php'; ?>
    <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 rounded-3 text-center">
                <div class="card-body p-4">
                    <img src="https://ui-avatars.com/api/?name=User&background=random&size=128" alt="Profile" class="rounded-circle mb-3" id="profile-avatar">
                    <h4 class="fw-bold mb-1" id="display-name">Loading...</h4>
                    <p class="text-muted mb-3" id="display-email">loading@example.com</p>
                    <button class="btn btn-outline-danger btn-sm w-100" onclick="window.location.href='logout.php'">Logout</button>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow border-0 rounded-3">
                <div class="card-body p-5">
                    <h4 class="mb-4 fw-bold">Profile Details</h4>
                    <div id="profile-alert" class="alert d-none"></div>
                    
                    <form id="profile-form">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="age" class="form-label text-muted">Age</label>
                                <input type="number" class="form-control" id="age" name="age" min="1" max="120">
                            </div>
                            <div class="col-md-6">
                                <label for="dob" class="form-label text-muted">Date of Birth</label>
                                <input type="date" class="form-control" id="dob" name="dob">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="contact" class="form-label text-muted">Contact Number</label>
                            <input type="text" class="form-control" id="contact" name="contact">
                        </div>
                        <div class="mb-4">
                            <label for="address" class="form-label text-muted">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary px-4" id="update-btn">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            Update Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/profile.js"></script>
