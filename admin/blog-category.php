<?php
$pageTitle = "All Categories";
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
?>

<div class="content-body">
    <div class="container-fluid mt-3">
        <div class="col-lg-12">
            <div class="card gradient-1">
                <div class="card-body">
                    <h2 class="text-center text-white">Blog Categories</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="active-member">
                            <div class="d-flex justify-content-between">
                                <a href="index.php" style="float:right" class="btn btn-primary mb-3"> &#8592; Back</a>
                                <a href="add-blog-category.php" style="float:right" class="btn btn-info mb-3">Add Category</a>
                            </div>
                            <div class="table-responsive">
                                <?php
                                $sql = "SELECT * FROM categories ORDER BY id DESC";
                                $result = mysqli_query($conn, $sql) or die("Query Failed");
                                if (mysqli_num_rows($result) > 0) {
                                ?>
                                    <table class="table table-xs mb-0">
                                        <thead>
                                            <tr>
                                                <th>S.No.</th>
                                                <th>Name</th>
                                                <th>Posts</th>
                                                <th>Status</th>
                                                <th>Created at</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $serial = 1;
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $category_id = $row['id'];
                                                $query = "SELECT COUNT(*) AS post_count FROM posts WHERE category_id = $category_id";
                                                $postResult = mysqli_query($conn, $query);
                                                $post_count = 0; // Initialize post_count to 0

                                                if ($postResult) {
                                                    $postRow = mysqli_fetch_assoc($postResult);
                                                    $post_count = $postRow['post_count'];
                                                }
                                            ?>
                                                <tr>
                                                    <td><?php echo $serial ?></td>
                                                    <td><?php echo $row['name'] ?></td>
                                                    <td><?php echo $post_count; ?></td>
                                                    <td>
                                                        <?php
                                                        $newStatus = $row['status'] == 1 ? 0 : 1;
                                                        echo '<a href="category-status.php?id=' . $row['id'] . '&status=' . $newStatus . '" class="btn ' . ($row['status'] == 1 ? 'btn-info' : 'btn-success') . ' btn-sm">' . ($row['status'] == 1 ? 'Active' : 'Pending') . '</a>';
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $createdAt = strtotime($row['created_at']);
                                                        $humanReadableTime = date("F j, Y, g:i a", $createdAt);
                                                        echo $humanReadableTime;
                                                        ?>
                                                    </td>
                                                    <td class='edit'><a href='update-category.php?id=<?php echo $row["id"] ?>'><i class='fa fa-edit'></i></a></td>
                                                    <td class='delete'><a href='delete-category.php?id=<?php echo $row["id"] ?>' class="delete-link"><i class='fa fa-trash-o'></i></a></td>
                                                </tr>
                                            <?php
                                                $serial++;
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                <?php
                                } else {
                                    echo "No categories found.";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- #/ container -->
</div>

<?php include('layouts/footer.php') ?>