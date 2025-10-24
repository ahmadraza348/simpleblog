<?php
$pageTitle = "Login";
session_start();
if (isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: index.php");
    die();
}


include('layouts/header.php');
include('../config.php');
$msg = "";


if (isset($_GET['verification'])) {
    if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE code='{$_GET['verification']}'")) > 0) {
        $query = mysqli_query($conn, "UPDATE users SET code='' WHERE code='{$_GET['verification']}'");
        if ($query) {
            $msg = "<div class='alert alert-success'>Account verification has been successfully completed.</div>";
        }
    } else {
        header("Location: login.php");
    }
}


if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, md5($_POST['password']));

    $sql = "SELECT * FROM users WHERE email='{$email}' AND password='{$password}'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (empty($row['code'])) {
            if ($row['status'] == 1) {
                $_SESSION['SESSION_EMAIL'] = $email;
                $_SESSION['USER_ID'] = $row['id']; // Store user ID in session
                header("Location: index.php");
                exit();
            } else {
                $msg = "<div class='alert alert-danger'>Your account is not active.</div>";
            }
        } else {
            $msg = "<div class='alert alert-info'>First verify your account and try again.</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger'>Email or password do not match.</div>";
    }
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
                                <h2>Login</h2>
                            </a>
                            <?php echo $msg; ?>
                            <form class="mt-5 mb-5 login-input" action="<?php $_SERVER['PHP_SELF'] ?>" method="post">

                                <div class="form-group">
                                    <input type="email" class="form-control" name="email" placeholder="Email">
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control" placeholder="Password">
                                </div>
                                <button name="submit" name="submit" class="btn login-form__btn submit w-100" type="submit">Login</button>

                            </form>
                            <p class="mt-5 login-form__footer">Forgot Password? <a href="forgot-password.php" class="text-primary">Reset</a> now</p>

                            <p class=" login-form__footer">Don't have an account? <a href="register.php" class="text-primary">Register</a> now</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include('layouts/footer.php') ?>