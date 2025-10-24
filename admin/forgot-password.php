<?php
session_start();
if (isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: index.php");
    die();
}
$pageTitle = "Forget Password";


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require '../vendor/autoload.php';
include('layouts/header.php');

include '../config.php';
$msg = "";

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $code = mysqli_real_escape_string($conn, md5(rand()));

    if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE email='{$email}'")) > 0) {
        $query = mysqli_query($conn, "UPDATE users SET code='{$code}' WHERE email='{$email}'");

        if ($query) {
            echo "<div style='display: none;'>";
            //Create an instance; passing `true` enables exceptions
            $mail = new PHPMailer(true);

            try {
                //Server settings
                $mail->SMTPDebug = SMTP::DEBUG_SERVER;
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'briskbase007@gmail.com';
                $mail->Password   = 'fmhjqftlwzvjjoib';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = 465;

                //Recipients
                $mail->setFrom('briskbase007@gmail.com');
                $mail->addAddress($email);

                //Content
                $mail->isHTML(true);
                $mail->Subject = 'no reply';
                $mail->Body    = 'Here is the verification link <b><a href="http://localhost/blogweb/admin/change-password.php?reset=' . $code . '">http://localhost/blogweb/admin/change-password.php?reset=' . $code . '</a></b>';

                $mail->send();
                echo 'Message has been sent';
            } catch (Exception $e) {
                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
            echo "
            </div>
            <script>
            Swal.fire({
                icon: 'info',
                title: 'OK',
                text: 'We have sent a verification link on your email address.',
            })
        </script>";
        }
    } else {
        echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Stop',
            text: 'This email address not found',
        })
    </script>";
    }
}

?>


<div class="login-form-bg h-100 mt-5">
    <div class="container h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-6">
                <div class="form-input-content">
                    <div class="card login-form mb-0">
                        <div class="card-body pt-4">


                            <a class="text-center" href="index.html">
                                <h2>Reset Password</h2>
                            </a>
                            <form class="mt-5 mb-5 login-input" method="post" action="<?php $_SERVER['PHP_SELF'] ?>">

                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" placeholder="Email">
                                </div>

                                <button class="btn login-form__btn submit w-100 " name="submit">Send Password Reset Link</button>
                            </form>
                            <p class="mt-5 login-form__footer">Remember? <a href="login.php" class="text-primary">Login</a> now</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('layouts/footer.php') ?>