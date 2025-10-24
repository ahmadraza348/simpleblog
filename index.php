<?php include('header.php');

$pageTitle = "All Posts";
include('config.php');
?>



<section class="section bg-light">
    <div class="container">
        <div class="row align-items-stretch retro-layout">
            <div class="col-md-4">
                <a href="single.html" class="h-entry mb-30 v-height gradient">

                    <div class="featured-img" style="background-image: url('front_theme/images/img_2_horizontal.jpg');"></div>

                    <div class="text">
                        <span class="date">Apr. 14th, 2022</span>
                        <h2>AI can now kill those annoying cookie pop-ups</h2>
                    </div>
                </a>
                <a href="single.html" class="h-entry v-height gradient">

                    <div class="featured-img" style="background-image: url('front_theme/images/img_5_horizontal.jpg');"></div>

                    <div class="text">
                        <span class="date">Apr. 14th, 2022</span>
                        <h2>Don’t assume your user data in the cloud is safe</h2>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="single.html" class="h-entry img-5 h-100 gradient">

                    <div class="featured-img" style="background-image: url('front_theme/images/img_1_vertical.jpg');"></div>

                    <div class="text">
                        <span class="date">Apr. 14th, 2022</span>
                        <h2>Why is my internet so slow?</h2>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="single.html" class="h-entry mb-30 v-height gradient">

                    <div class="featured-img" style="background-image: url('front_theme/images/img_3_horizontal.jpg');"></div>

                    <div class="text">
                        <span class="date">Apr. 14th, 2022</span>
                        <h2>Startup vs corporate: What job suits you best?</h2>
                    </div>
                </a>
                <a href="single.html" class="h-entry v-height gradient">

                    <div class="featured-img" style="background-image: url('front_theme/images/img_4_horizontal.jpg');"></div>

                    <div class="text">
                        <span class="date">Apr. 14th, 2022</span>
                        <h2>Thought you loved Python? Wait until you meet Rust</h2>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="row mb-4">
            <div class="col-sm-6">
                <h2 class="posts-entry-title">Blogs</h2>
            </div>
        </div>

        <div class="row">
            <?php
            $sql = "SELECT * FROM posts WHERE status='1'";
            $result =  mysqli_query($conn, $sql) or die("Query Failed");
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $featuredImage = "uploads/" . $row['featured_image']; // Assuming the path to the featured image is correct

            ?>
                    <div class="col-lg-4 mb-4">
                        <div class="post-entry-alt">
                            <a href="single-post.php?id=<?php echo $row["id"] ?>" class="img-link"><img src="<?php echo $featuredImage; ?>" alt="Image" class="img-fluid"></a>
                            <div class="excerpt">
                                <h2><a href="single-post.php?id=<?php echo $row["id"] ?>"><?php echo $row['meta_title'] ?></a></h2>
                                <div class="post-meta align-items-center text-left clearfix">
                                    <figure class="author-figure mb-0 me-3 float-start">
                                        <?php
                                        $userId = $row['user_id'];
                                        $userQuery = "SELECT image FROM users WHERE id = $userId";
                                        $userResult = mysqli_query($conn, $userQuery);
                                        $userRow = mysqli_fetch_assoc($userResult);
                                        $imagePath = $userRow['image'];


                                        // Define the base URL where your "uploads" folder is accessible
                                        $baseURL = '/blogweb/uploads/'; // Adjust this based on your URL structure

                                        if (!empty($imagePath) && file_exists($_SERVER['DOCUMENT_ROOT'] . $baseURL . $imagePath)) {
                                            echo '<img src="' . $baseURL . $imagePath . '" alt="User Image" >';
                                        } else {
                                            echo '<img src="/blogweb/front_theme/images/person_1.jpg" alt="Image" class="img-fluid"> ';
                                        }
                                        ?>
                                    </figure>

                                    <span class="d-inline-block mt-1">By <a href="#">
                                            <?php
                                            $userId = $row['user_id'];
                                            $userQuery = "SELECT name FROM users WHERE id = $userId";
                                            $userResult = mysqli_query($conn, $userQuery);
                                            $userRow = mysqli_fetch_assoc($userResult);
                                            $userName = $userRow['name'];
                                            ?>

                                            <?php echo $userName ?>

                                        </a></span>
                                    <span>&nbsp;-&nbsp; <?php
                                                        $createdAt = strtotime($row['created_at']);
                                                        $humanReadableTime = date("F j, Y", $createdAt);
                                                        echo $humanReadableTime;
                                                        ?></span>
                                </div>
                                <p><?php echo implode(' ', array_slice(explode(' ', $row['meta_description']), 0, 15)); ?>...</p>
                                <div class="d-flex justify-content-between">
                                    <p><a href="single-post.php?id=<?php echo $row["id"] ?>" class="read-more">Continue Reading</a></p>
                                    <?php
                                    // Ass $row["category_id"] contains the ID of the category associated with the post.
                                    $categoryId = $row["category_id"];

                                    // Build the SQL query to retrieve the category name.
                                    $categoryQuery = "SELECT name FROM categories WHERE id = $categoryId";

                                    // Execute the query and fetch the category name.
                                    $categoryResult = mysqli_query($conn, $categoryQuery);

                                    if ($categoryResult) {
                                        $categoryRow = mysqli_fetch_assoc($categoryResult);
                                        $categoryName = $categoryRow['name'];

                                        // Display the category name.
                                        echo  $categoryName;
                                    } else {
                                        // Handle the case where the query fails.
                                        echo '';
                                    }
                                    ?>
                                </div>

                            </div>
                        </div>
                    </div>
            <?php
                }
            }
            ?>
        </div>


    </div>
</section>

<?php include('footer.php'); ?>