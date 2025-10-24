<?php
$pageTitle = "Update User";
session_start();
if (!isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: login.php");
    die();
}
if (!isset($_SESSION['USER_ID'])) {
    header("Location: login.php");
    die();
}

include "../config.php";
include('layouts/header.php');

if (isset($_POST['submit'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Handle image upload
    $targetDirectory = "../uploads/"; // Specify the directory where you want to save uploaded images
    $targetFile = $targetDirectory . basename($_FILES["user_image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    if (isset($_POST["submit"])) {
        $check = getimagesize($_FILES["user_image"]["tmp_name"]);
        if ($check !== false) {
            // File is an image
            $uploadOk = 1;
        } else {
            echo "File is not an image.";
            $uploadOk = 0;
        }
    }

    // Check file size
    if ($_FILES["user_image"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if (
        $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif"
    ) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["user_image"]["tmp_name"], $targetFile)) {
            // Image uploaded successfully, update the image path in the database
            $imagePath = $targetFile;
            $sql = "UPDATE users SET name = '$name', email = '$email', password = '$password', role = '$role', image = '$imagePath' WHERE id = {$id}";
            $result = mysqli_query($conn, $sql) or die("Something went wrong");

            if ($result) {
                echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'User details updated successfully.',
                }).then(() => {
                    window.location.href = '{$hostname}/admin/users.php';
                });
                </script>";
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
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

                            <?php
                            $user_id = $_GET["id"];
                            $sql = "SELECT * FROM users WHERE id = {$user_id}";
                            $result =  mysqli_query($conn, $sql) or die("Query Failed");
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>

                                    <form class="form-valide" action="<?php $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-username">Full Name <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control d-none" id="val-username" name="id" value="<?php echo $row['id'] ?>">

                                                <input type="text" class="form-control" id="val-username" name="name" value="<?php echo $row['name'] ?>">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-image">Existing Image <span class="text-danger">*</span></label>
                                            <div class="col-lg-6">
                                                <?php
                                                $imagePath = $row['image'];
                                                $imageHeight = "100px";
                                                if (!empty($imagePath) && file_exists($imagePath)) {
                                                    echo '<img src="' . $imagePath . '" alt="User Image" style="height: ' . $imageHeight . ';">';
                                                } else {
                                                    echo 'Image not found';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-image">Update Image</label>
                                            <div class="col-lg-6">
                                                <input type="file" class="form-control-file" id="val-image" name="user_image">
                                            </div>
                                        </div>


                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-email">Email <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="email" class="form-control" id="val-email" name="email" value="<?php echo $row['email'] ?>">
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
                                            <label class="col-lg-4 col-form-label" for="val-skill">Role <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <select class="form-control" id="val-skill" name="role">
                                                    <option value="">Please select</option>
                                                    <?php
                                                    if ($row['role'] == 1) {
                                                        echo ' <option value="0"> User</option>
                                <option value="1"selected>Admin</option>';
                                                    } else {
                                                        echo ' <option value="0"selected>User</option>
                                <option value="1">Admin</option>';
                                                    }
                                                    ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-8 ml-auto">
                                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </div>
                                    </form>

                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('layouts/footer.php') ?>