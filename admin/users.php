<?php
$pageTitle = "All Users";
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

        <div class="col-lg-12 ">
            <div class="card gradient-1">
                <div class="card-body">
                    <h2 class="text-center text-white">System Users</h2>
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
                                <a href="add-users.php" style="float:right" class="btn btn-info mb-3">Add User</a>
                            </div>
                            <div class="table-responsive">
                                <?php
                                $sql = "SELECT * FROM users ORDER BY id DESC";
                                $result =  mysqli_query($conn, $sql) or die("Query Failed");
                                if (mysqli_num_rows($result) > 0) {
                                ?>
                                    <table class="table table-xs mb-0">
                                        <thead>
                                            <tr>
                                                <th>S.No.</th>
                                                <th>User</th>
                                                <th>Full Name</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Status</th>
                                                <th>Created at</th>
                                                <th>Action</th>

                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                            $serial = 1;
                                            while ($row = mysqli_fetch_assoc($result)) {
                                            ?>

                                                <tr>
                                                    <td><?php echo $serial ?></td>
                                                    <td>
                                                        <?php
                                                        $imagePath = $row['image'];
                                                        $imageHeight = "50px";
                                                        $imagewidth = "50px";
                                                        $b_radius = "100px";
                                                        if (!empty($imagePath) && file_exists($imagePath)) {
                                                            echo '<img src="' . $imagePath . '" alt="User Image" style="height: ' . $imageHeight . ';width: ' . $imagewidth . ';border-radius: ' . $b_radius . ';">';
                                                        } else {
                                                            echo 'Image not found';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $row['name'] ?></td>
                                                    <td><?php echo $row['email'] ?></td>
                                                    <td> <?php
                                                            if ($row['role'] == 1) {
                                                                echo 'Admin';
                                                            } else {
                                                                echo 'User';
                                                            }
                                                            ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $newStatus = $row['status'] == 1 ? 0 : 1;
                                                        echo '<a href="toggle-status.php?id=' . $row['id'] . '&status=' . $newStatus . '" class="btn ' . ($row['status'] == 1 ? 'btn-info' : 'btn-success') . ' btn-sm">' . ($row['status'] == 1 ? 'Active' : 'Pneding') . '</a>';
                                                        ?>
                                                    </td>


                                                    <td>
                                                        <?php
                                                        $createdAt = strtotime($row['created_at']);
                                                        $humanReadableTime = date("F j, Y, g:i a", $createdAt);
                                                        echo $humanReadableTime;
                                                        ?>
                                                    </td>
                                                    <td class='edit'><a href='update-user.php?id=<?php echo $row["id"] ?>'><i class='fa fa-edit'></i></a></td>
                                                    <td class='delete'><a href='delete-user.php?id=<?php echo $row["id"] ?>' class="delete-link"><i class='fa fa-trash-o'></i></a></td>


                                                </tr>
                                                <?php
                                                $serial++
                                                ?>
                                        </tbody>
                                    <?php } ?>
                                    </table>
                                <?php } ?>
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