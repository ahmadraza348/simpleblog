<?php
session_start();
if (isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: index.php");
    die();
}

$msg = "";
$pageTitle = "Reset Password";

include('layouts/header.php');

include '../config.php';

if (isset($_GET['reset'])) {
    if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE code='{$_GET['reset']}'")) > 0) {
        if (isset($_POST['submit'])) {
            $password = mysqli_real_escape_string($conn, md5($_POST['password']));
            $confirm_password = mysqli_real_escape_string($conn, md5($_POST['confirm-password']));

            if ($password === $confirm_password) {
                $query = mysqli_query($conn, "UPDATE users SET password='{$password}', code='' WHERE code='{$_GET['reset']}'");

                if ($query) {
                    echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Well Done',
                        text: 'Password Reset Successfully',
                    }).then(() => {
                        window.location.href = 'login.php';
                    });
                </script>";
                }
            } else {
                echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Stop',
                    text: 'Password and Confirm Password do not match.',
                })
            </script>";
            }
        }
    } else {
        echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Stop',
            text: 'Reset Link do not match.',
        })
    </script>";
    }
} else {
    header("Location: forgot-password.php");
}

?>


<div class="login-form-bg h-100 mt-5">
    <div class="container h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-6">
                <div class="form-input-content">
                    <div class="card login-form mb-0">
                        <div class="card-body pt-5">
                            <a class="text-center">
                                <h2>Reset Password</h2>
                            </a>
                            <?php echo $msg; ?>
                            <form class="mt-5 mb-5 login-input" action="<?php $_SERVER['PHP_SELF'] ?>" method="post">

                                <div class="form-group">
                                    <input type="password" class="password form-control" name="password" placeholder="Enter Your Password" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" class="confirm-password form-control" name="confirm-password" placeholder="Enter Your Confirm Password" required>
                                </div>
                                <button name="submit" name="submit" class="btn login-form__btn submit w-100" type="submit">Change</button>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include('layouts/footer.php') ?>