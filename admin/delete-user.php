<?php
session_start();
if (!isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: login.php");
    die();
}

include('../config.php');
include "layouts/header.php";
$userid = $_GET['id'];
$sql = "DELETE FROM users WHERE id = $userid";




if (mysqli_query($conn, $sql)) {
    if ($userid == $_SESSION['USER_ID']) {
        unset($_SESSION['USER_ID']);
        unset($_SESSION['SESSION_EMAIL']);
        echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Deleted!',
            text: 'The user has been deleted.',
        }).then(() => {
            window.location.href = '{$hostname}/admin/login.php';
        });
        </script>";
    } else {
        echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Deleted!',
        text: 'The user has been deleted.',
    }).then(() => {
        window.location.href = '{$hostname}/admin/users.php';
    });
    </script>";
    }
} else {
    // Deletion failed, show SweetAlert error message
    echo "<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Can\'t Delete User',
    });
    </script>";
}

mysqli_close($conn);
