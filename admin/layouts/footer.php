<?php
// Get the current URL
$currentUrl = $_SERVER['REQUEST_URI'];

// Check if the URL contains "login" or "register"
$isLoginPage = strpos($currentUrl, 'login') !== false;
$isRegisterPage = strpos($currentUrl, 'register') !== false;
$isresetPassword = strpos($currentUrl, 'password') !== false;
?>
<?php
if (!$isLoginPage && !$isRegisterPage && !$isresetPassword) {
?>
    <div class="footer">
        <div class="copyright">
            <p>Copyright &copy; Designed & Developed by <a href="https://themeforest.net/user/quixlab">Quixlab</a> 2018</p>
        </div>
    </div>
    </div>
<?php
}
?>


<script>
    function showLogoutConfirmation() {
        Swal.fire({
            title: "Logout Confirmation",
            text: "Are you sure you want to log out?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, logout",
        }).then((result) => {
            if (result.isConfirmed) {
                // If the user confirms the logout, redirect to the logout page
                window.location.href = "logout.php";
            }
        });
    }
</script>


<?php include('layouts/script.php') ?>