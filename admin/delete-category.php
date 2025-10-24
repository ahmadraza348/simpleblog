<?php
session_start();
if (!isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: login.php");
    die();
}

include "layouts/header.php";
include('../config.php');

$cat_id = $_GET['id'];
$sql = "DELETE FROM categories WHERE id = {$cat_id}";

if (mysqli_query($conn, $sql)) {
    // Deletion successful, use JavaScript to redirect
    echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Deleted!',
        text: 'The Category has been deleted.',
    }).then(() => {
        window.location.href = '{$hostname}/admin/blog-category.php';
    });
    </script>";
} else {
    // Deletion failed, show SweetAlert error message
    echo "<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Can\'t Delete Category',
    }).then(() => {
        window.location.href = '{$hostname}/admin/blog-category.php';
    });
    </script>";
}

mysqli_close($conn);
