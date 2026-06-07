const Auth = {
    setToken: function(token) {
        localStorage.setItem('auth_token', token);
    },
    getToken: function() {
        return localStorage.getItem('auth_token');
    },
    isLoggedIn: function() {
        return !!this.getToken();
    },
    logout: function(requireConfirmation = false) {
        if (requireConfirmation && !confirm('Are you sure you want to log out?')) {
            return;
        }
        const token = this.getToken();
        if (token) {
            $.ajax({
                url: 'api/logout_api.php',
                type: 'POST',
                headers: { 'Authorization': 'Bearer ' + token },
                success: function() {
                    localStorage.removeItem('auth_token');
                    window.location.href = 'login.php';
                },
                error: function() {
                    localStorage.removeItem('auth_token');
                    window.location.href = 'login.php';
                }
            });
        } else {
            window.location.href = 'login.php';
        }
    },
    requireAuth: function() {
        if (!this.isLoggedIn()) {
            window.location.href = 'login.php';
        }
    },
    requireGuest: function() {
        if (this.isLoggedIn()) {
            window.location.href = 'profile.php';
        }
    }
};

$(document).ready(function() {
    let navLinks = '';
    if (Auth.isLoggedIn()) {
        navLinks = `
            <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="#" onclick="Auth.logout(true)">Logout</a></li>
        `;
    } else {
        navLinks = `
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
        `;
    }
    $('#nav-links').html(navLinks);
});
