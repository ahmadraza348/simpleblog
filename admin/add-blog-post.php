<?php
$pageTitle = "Add Blog Post";
session_start();
include('../config.php');
include('layouts/header.php');
$errors = []; // Initialize an empty array for error messages


//only loggedin user can access this page
if (!isset($_SESSION['USER_ID'])) {
    header("Location: login.php");
    die();
}
if (!isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: login.php");
    die();
} else {
    //check which user is logged in
    $session_email = $_SESSION['SESSION_EMAIL'];
    $authorQuery = "SELECT id FROM users WHERE email = '$session_email'";
    $authorResult = mysqli_query($conn, $authorQuery);
    $authorRow = mysqli_fetch_assoc($authorResult);
    $user_id = $authorRow['id'];
}

if (isset($_POST['submit'])) {
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $meta_title = mysqli_real_escape_string($conn, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($conn, $_POST['meta_description']);
    $meta_tags = mysqli_real_escape_string($conn, $_POST['meta_tags']);

    if (empty($meta_title)) {
        $errors[] = "Meta Title is required";
    }
    if (empty($meta_description)) {
        $errors[] = "Meta Description is required";
    }
    if (empty($meta_tags)) {
        $errors[] = "Meta Tags are required";
    }
    if (empty($_FILES['featured_image']['name'])) {
        $errors[] = "Featured Image is required";
    }
    if (empty($category_id)) {
        $errors[] = "Category is required";
    }
    if (empty($description)) {
        $errors[] = "Post Content is required";
    }
    if (empty($errors)) {

        // Handle featured image upload
        $target_dir = "../uploads/";

        // Check if a file is uploaded
        if (isset($_FILES['featured_image'])) {
            $file_name = $_FILES['featured_image']['name'];
            $file_tmp = $_FILES['featured_image']['tmp_name'];
            $unique_filename = uniqid() . '_' . $file_name;
            $target_path = $target_dir . $unique_filename;

            // Insert the blog post data into the database
            if (move_uploaded_file($file_tmp, $target_path)) {
                $blog_data = "INSERT INTO posts (meta_title, meta_description, meta_tags, featured_image, category_id, description, user_id) VALUES ('$meta_title', '$meta_description', '$meta_tags', '$unique_filename', '$category_id', '$description', '$user_id')";

                if (mysqli_query($conn, $blog_data)) {
                    echo "<script>
                          Swal.fire({
                              icon: 'success',
                              title: 'Well Done!',
                              text: 'Post added successfully.',
                          }).then(() => {
                              window.location.href = '{$hostname}/admin/posts.php';
                          });
                      </script>";
                } else {
                    echo "<script>
                          Swal.fire({
                              icon: 'error',
                              title: 'Stop!',
                              text: 'Something went wrong',
                          }).then(() => {
                              window.location.href = '{$hostname}/admin/add-blog-post.php';
                          });
                      </script>";
                }
            } else {
                echo "Error uploading the featured image.";
            }
        } else {
            echo "No featured image uploaded.";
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

                        <?php if (!empty($errors)) : ?>
                            <div class="alert alert-danger">
                                <ul>
                                    <?php foreach ($errors as $error) : ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="form-validation">
                            <form class="form-valide" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-form-label" for="val-username">Meta Title <span class="text-danger">*</span></label>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control" id="val-username" name="meta_title" value="<?php if (isset($_POST['submit'])) {
                                                                                                                                echo $_POST['meta_title'];
                                                                                                                            } ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-2 col-form-label" for="val-username">Meta Description <span class="text-danger">*</span></label>
                                    <div class="col-lg-8">
                                        <textarea class="form-control" id="val-username" name="meta_description"><?php if (isset($_POST['submit'])) {
                                                                                                                        echo $_POST['meta_description'];
                                                                                                                    } ?></textarea>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-2 col-form-label" for="val-username">Meta Tags <span class="text-danger">*</span></label>
                                    <div class="col-lg-8">
                                        <input type="text" name="meta_tags" class="form-control" value="<?php if (isset($_POST['submit'])) {
                                                                                                            echo $_POST['meta_tags'];
                                                                                                        } ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-2 col-form-label" for="val-username">Featured Image <span class="text-danger">*</span></label>
                                    <div class="input-group col-lg-8">
                                        <div class="custom-file">
                                            <input type="file" class="form-control" id="featured_image" name="featured_image">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-2 col-form-label" for="val-skill">Select Category <span class="text-danger">*</span></label>
                                    <?php
                                    $cat = 'SELECT * FROM categories WHERE status = "1"';
                                    $result =  mysqli_query($conn, $cat) or die("Query Failed");
                                    ?>
                                    <div class="col-lg-8">
                                        <select class="form-control" id="val-skill" name="category_id">
                                            <option value="">Please select</option>
                                            <?php
                                            while ($row = mysqli_fetch_assoc($result)) {
                                            ?>
                                                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label" for="val-username">Post Content <span class="text-danger">*</span></label>
                                    <div class="col-lg-12">
                                        <textarea name="description" class="summernote form-control" cols="30" rows="10"><?php if (isset($_POST['submit'])) {
                                                                                                                                echo $_POST['description'];
                                                                                                                            } ?></textarea>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <div class="col-lg-2"></div>
                                    <div class="col-lg-8">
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



<?php
include('layouts/footer.php')
?>