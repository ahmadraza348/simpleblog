<?php
$pageTitle = "Add Blog Category";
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
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);

    // check if already category exists else store user
    $sql = "SELECT slug FROM categories WHERE slug = '{$slug}'";
    $result = mysqli_query($conn, $sql) or die("Something went wrong");
    if (mysqli_num_rows($result) > 0) {
        echo "<script>
                  Swal.fire({
                      icon: 'error',
                      title: 'Oops...',
                      text: 'Category name Already Exists',
                  });
              </script>";
    } else {

        $sql_data = "INSERT INTO categories(name, slug) VALUES('$name', '$slug')";
        if (mysqli_query($conn, $sql_data)) {
            echo "<script>
                          Swal.fire({
                              icon: 'success',
                              title: 'Well Done!',
                              text: 'Category added successfully.',
                          }).then(() => {
                              window.location.href = '{$hostname}/admin/blog-category.php';
                          });
                      </script>";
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
                            <form class="form-valide" action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="val-username"> Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="val-username" name="name" placeholder="Entertainment" value="<?php if (isset($_POST['submit'])) {
                                                                                                                                                        echo $name;
                                                                                                                                                    } ?>">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="val-username"> Slug <span class="text-danger">*</span>
                                    </label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="val-username" name="slug" placeholder="entertainment" value="<?php if (isset($_POST['submit'])) {
                                                                                                                                                        echo $slug;
                                                                                                                                                    } ?>">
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