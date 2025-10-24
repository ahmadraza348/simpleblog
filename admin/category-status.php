<?php
session_start();
if (!isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: login.php");
    die();
}
if (!isset($_SESSION['USER_ID'])) {
    header("Location: login.php");
    die();
}

include('../config.php');

if (isset($_GET['id']) && isset($_GET['status'])) {
    $cat_id = $_GET['id'];
    $newStatus = $_GET['status'];

    $updateSql = "UPDATE categories SET status = $newStatus WHERE id = $cat_id";
    $updateResult = mysqli_query($conn, $updateSql);

    if ($updateResult) {
        echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Well Done!',
            text: 'Status Changed successfully.',
        })
    </script>";
        header("Location: blog-category.php");
    } else {
        echo "Error updating status: " . mysqli_error($conn);
    }
}
