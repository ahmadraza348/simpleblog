<?php
$pageTitle = "Dashboard";
session_start();
if (!isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: login.php");
    die();
}
if (!isset($_SESSION['USER_ID'])) {
    header("Location: login.php");
    die();
}

include('layouts/header.php');
include('../config.php');

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, md5($_POST['password']));
    $confirm_password = mysqli_real_escape_string($conn, md5($_POST['confirm-password']));
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Check if an image was uploaded and if there are no file upload errors
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image']['name'];
        $image_temp = $_FILES['image']['tmp_name'];

        // Specify the target directory
        $target_dir = "../uploads/";

        // Generate a unique name for the uploaded file to avoid overwriting
        $image_path = $target_dir . uniqid() . '_' . $image;

        // Upload the image to the specified directory and get its path
        if (move_uploaded_file($image_temp, $image_path)) {
            // Insert user data into the database, including the image path
            $sql_data = "INSERT INTO users (name, email, password, role, image) VALUES ('$name', '$email', '$password', '$role', '$image_path')";
            if (mysqli_query($conn, $sql_data)) {
                echo "<script>
                          Swal.fire({
                              icon: 'success',
                              title: 'Well Done!',
                              text: 'User added successfully.',
                          }).then(() => {
                              window.location.href = '{$hostname}/admin/users.php';
                          });
                      </script>";
            } else {
                echo "Error inserting data into the database: " . mysqli_error($conn);
            }
        } else {
            echo "Error uploading the image.";
        }
    } else {
        echo "No image uploaded or there was an error during the upload process.";
    }
}
?>


<div class="content-body">

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="form-validation">
                            <form class="form-valide" action="<?php $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="val-username">Full Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="val-username" name="name" placeholder="John Doe" value="<?php if (isset($_POST['submit'])) {
                                                                                                                                                echo $name;
                                                                                                                                            } ?>">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="val-image">Profile Image</label>
                                    <div class="col-lg-6">
                                        <input type="file" class="form-control" id="val-image" name="image">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="val-email">Email <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="email" class="form-control" id="val-email" name="email" placeholder="example@gmail.com" value="
                                    <?php if (isset($_POST['submit'])) {
                                        echo $email;
                                    } ?>">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="val-password">Password <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="password" class="form-control" id="val-password" name="password">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="val-confirm-password">Confirm Password <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="password" class="form-control" id="val-confirm-password" name="confirm-password">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="val-skill">Role <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <select class="form-control" id="val-skill" name="role">
                                            <option value="">Please select</option>
                                            <option value="0">User</option>
                                            <option value="1">Admin</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-8 ml-auto">
                                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('layouts/footer.php') ?>