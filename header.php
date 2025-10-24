<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Untree.co">
    <link rel="shortcut icon" href="favicon.png">

    <meta name="description" content="" />
    <meta name="keywords" content="bootstrap, bootstrap5" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;600;700&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="front_theme/fonts/icomoon/style.css">
    <link rel="stylesheet" href="front_theme/fonts/flaticon/font/flaticon.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="front_theme/css/tiny-slider.css">
    <link rel="stylesheet" href="front_theme/css/aos.css">
    <link rel="stylesheet" href="front_theme/css/glightbox.min.css">
    <link rel="stylesheet" href="front_theme/css/style.css">

    <link rel="stylesheet" href="front_theme/css/flatpickr.min.css">


    <title>My Blog &mdash; Latest Technology News & Motivation </title>
</head>

<body>
    <?php
    include('config.php');
    ?>

    <div class="site-mobile-menu site-navbar-target">
        <div class="site-mobile-menu-header">
            <div class="site-mobile-menu-close">
                <span class="icofont-close js-menu-toggle"></span>
            </div>
        </div>
        <div class="site-mobile-menu-body"></div>
    </div>

    <nav class="site-nav">
        <div class="container">
            <div class="menu-bg-wrap">
                <div class="site-navigation">
                    <div class="row g-0 align-items-center">
                        <div class="col-2">
                            <a href="index.php" class="logo m-0 float-start">Blogy<span class="text-primary">.</span></a>
                        </div>
                        <div class="col-8 text-center">
                            <form action="#" class="search-form d-inline-block d-lg-none">
                                <input type="text" class="form-control" placeholder="Search...">
                                <span class="bi-search"></span>
                            </form>

                            <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu mx-auto">
                                <li class="active"><a href="index.php">Home</a></li>
                                <?php
                                $sql = "SELECT * FROM categories WHERE status = '1' ORDER BY id DESC LIMIT 8";
                                $result = mysqli_query($conn, $sql) or die("Query Failed");

                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<li><a href="category-post.php?category=' . $row['slug'] . '">' . $row['name'] . '</a></li>';
                                    }
                                }
                                ?>


                            </ul>
                        </div>
                        <div class="col-2 text-end">
                            <a href="#" class="burger ms-auto float-end site-menu-toggle js-menu-toggle d-inline-block d-lg-none light">
                                <span></span>
                            </a>
                            <form action="search.php" method="GET" class="search-form d-none d-lg-inline-block">
                                <input type="text" name="q" class="form-control" placeholder="Search..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                                <button type="submit" class="bi-search"></button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>