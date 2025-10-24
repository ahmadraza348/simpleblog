<?php


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

session_start();
if (isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: index.php");
    die();
}


$pageTitle = "Register";
include('layouts/header.php');
require '../vendor/autoload.php';
include('../config.php');

$msg = "";

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, md5($_POST['password']));
    $confirm_password = mysqli_real_escape_string($conn, md5($_POST['confirm-password']));
    $code = mysqli_real_escape_string($conn, md5(rand()));

    if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE email='{$email}'")) > 0) {
        $msg = "<div class='alert alert-danger'>{$email} - This email address has been already exists.</div>";
    } else {
        if ($password === $confirm_password) {
            $sql = "INSERT INTO users (name, email, password, code) VALUES ('{$name}', '{$email}', '{$password}', '{$code}')";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                echo "<div style='display: none;'>";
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
                    $mail->Body    = 'Here is the verification link <b><a href="http://localhost/blogweb/admin/login.php?verification=' . $code . '">http://localhost/blogweb/admin/login.php?verification=' . $code . '</a></b>';

                    $mail->send();
                    echo 'Message has been sent';
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
                echo "</div>";
                // $msg = "<div class='alert alert-info'>We've send a verification link on your email address.</div>";
                echo "<script>
                Swal.fire({
                    icon: 'info',
                    title: 'Stop',
                    text: 'We have send a verification link on your email address.',
                })
            </script>";
            } else {
                $msg = "<div class='alert alert-danger'>Something wrong went.</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger'>Password and Confirm Password does not match</div>";
        }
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
                                <h2>Register</h2>
                            </a>
                            <form class="mt-5 mb-5 login-input" method="post" action="<?php $_SERVER['PHP_SELF'] ?>">
                                <?php echo $msg; ?>

                                <div class="form-group">
                                    <input type="text" name="name" class="form-control" placeholder="Full Name" value="<?php if (isset($_POST['submit'])) {
                                                                                                                            echo $name;
                                                                                                                        } ?>">
                                </div>


                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" placeholder="Email" value="
                                    <?php if (isset($_POST['submit'])) {
                                        echo $email;
                                    } ?>">
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control" placeholder="Password">
                                </div>
                                <div class="form-group">
                                    <input type="password" name="confirm-password" class="form-control" placeholder="Confirm Password">
                                </div>
                                <button class="btn login-form__btn submit w-100 " name="submit">Register</button>
                            </form>
                            <p class="mt-5 login-form__footer">Already have an account? <a href="login.php" class="text-primary">Login</a> now</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('layouts/footer.php') ?>