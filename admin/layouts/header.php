<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <!-- theme meta -->
    <meta name="theme-name" content="quixlab" />

    <title><?php echo isset($pageTitle) ? $pageTitle : "My Blog"; ?></title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="admin_theme/images/favicon.png">
    <!-- Pignose Calender -->
    <link href="admin_theme/plugins/pg-calendar/css/pignose.calendar.min.css" rel="stylesheet">
    <!-- Chartist -->
    <link rel="stylesheet" href="admin_theme/plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css">
    <link rel="stylesheet" href="admin_theme/plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css">
    <!-- Custom Stylesheet -->
    <link href="admin_theme/css/style.css" rel="stylesheet">
    <!-- sweet alert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
    <link href="admin_theme/plugins/summernote/dist/summernote.css" rel="stylesheet">

</head>

<body>
    <!-- 
    <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div> -->

    <div id="main-wrapper">

        <?php
        // Get the current URL
        $currentUrl = $_SERVER['REQUEST_URI'];

        // Check if the URL contains "login" or "register"
        $isLoginPage = strpos($currentUrl, 'login') !== false;
        $isRegisterPage = strpos($currentUrl, 'register') !== false;
        $isresetpassword = strpos($currentUrl, 'password') !== false;

        // Include navbar and sidebar only if it's not the login or register page
        if (!$isLoginPage && !$isRegisterPage && !$isresetpassword) {
            include('layouts/navbar.php');
            include('layouts/sidebar.php');
        }
        ?>