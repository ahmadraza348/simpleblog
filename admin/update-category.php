<?php
$pageTitle = "Update category";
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
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);


    $sql = "UPDATE categories SET name = '$name', slug = '$slug' WHERE id = $id";
    $result = mysqli_query($conn, $sql) or die("Something went wrong");

    if ($result) {
        echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Category  updated successfully.',
        }).then(() => {
            window.location.href = '{$hostname}/admin/blog-category.php';
        });
    </script>";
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
                            $cat_id = $_GET["id"];
                            $sql = "SELECT * FROM categories WHERE id = {$cat_id}";
                            $result =  mysqli_query($conn, $sql) or die("Query Failed");
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>

                                    <form class="form-valide" action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-username"> Name <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control d-none" id="val-username" name="id" value="<?php echo $row['id'] ?>">

                                                <input type="text" class="form-control" id="val-username" name="name" value="<?php echo $row['name'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="val-username"> Slug <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">

                                                <input type="text" class="form-control" id="val-username" name="slug" value="<?php echo $row['slug'] ?>">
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