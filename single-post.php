<?php include('header.php') ?>
<?php include('config.php'); ?>
<?php
if (isset($_GET['id'])) {
    $post_id = $_GET['id'];

    $sql = "SELECT * FROM posts WHERE status='1'AND id = $post_id ";
    $result =  mysqli_query($conn, $sql) or die("Query Failed");
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $featuredImage = "uploads/" . $row['featured_image'];

            // Convert the created_at timestamp to a DateTime object
            $createdAt = new DateTime($row['created_at']);
            // Get the current date and time
            $now = new DateTime();
            // Calculate the difference between the current date and the created_at date
            $interval = $createdAt->diff($now);
            // Format and display the date difference as "X days ago"
            $timeAgo = $interval->format('%a days ago');
?>

            <div class="site-cover site-cover-sm same-height overlay single-page" style="background-image: url('<?php echo $featuredImage; ?>');">
                <div class="container">
                    <div class="row same-height justify-content-center">
                        <div class="col-md-6">
                            <div class="post-entry text-center">
                                <h1 class="mb-4"><?php echo $row['meta_title']; ?></h1>
                                <div class="post-meta align-items-center text-center">
                                    <figure class="author-figure mb-0 me-3 d-inline-block">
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


                                    </figure>
                                    <span class="d-inline-block mt-1">By

                                        <?php
                                        $userId = $row['user_id'];
                                        $userQuery = "SELECT name FROM users WHERE id = $userId";
                                        $userResult = mysqli_query($conn, $userQuery);
                                        $userRow = mysqli_fetch_assoc($userResult);
                                        $userName = $userRow['name'];
                                        ?>

                                        <?php echo $userName ?>

                                    </span>
                                    <span>&nbsp;-&nbsp; <?php echo $timeAgo; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<?php
        }
    }
}
?>


<section class="section">
    <div class="container">

        <div class="row blog-entries element-animate">

            <div class="col-md-12 col-lg-8 main-content">

                <?php
                $post_id = $_GET["id"];
                $sql = "SELECT * FROM posts WHERE id = {$post_id}";
                $result =  mysqli_query($conn, $sql) or die("Query Failed");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                        <div class="post-content-body">
                            <p>
                                <?php echo htmlspecialchars_decode($row['description']); ?>
                            </p>
                        </div>




                        <div class="pt-5">
                            <p>Category: <a href="#">
                                    <?php
                                    $catId = $row['category_id'];
                                    $catQuery = "SELECT name FROM categories WHERE id = $catId";
                                    $catResult = mysqli_query($conn, $catQuery);
                                    $catRow = mysqli_fetch_assoc($catResult);
                                    $catName = $catRow['name'];
                                    ?>

                                    <?php echo $catName ?>

                                </a></p>
                        </div>

                <?php
                    }
                }
                ?>
                <div class="pt-5 comment-wrap">
                    <h3 class="mb-5 heading">6 Comments</h3>
                    <ul class="comment-list">
                        <li class="comment">
                            <div class="vcard">
                                <img src="front_theme/images/person_1.jpg" alt="Image placeholder">
                            </div>
                            <div class="comment-body">
                                <h3>Jean Doe</h3>
                                <div class="meta">January 9, 2018 at 2:21pm</div>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur quidem laborum necessitatibus, ipsam impedit vitae autem, eum officia, fugiat saepe enim sapiente iste iure! Quam voluptas earum impedit necessitatibus, nihil?</p>
                                <p><a href="#" class="reply rounded">Reply</a></p>
                            </div>
                        </li>


                    </ul>
                    <!-- END comment-list -->

                    <div class="comment-form-wrap pt-5">
                        <h3 class="mb-5">Leave a comment</h3>
                        <form action="#" class="p-5 bg-light">
                            <div class="form-group">
                                <label for="name">Name *</label>
                                <input type="text" class="form-control" id="name">
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" class="form-control" id="email">
                            </div>
                            <div class="form-group">
                                <label for="website">Website</label>
                                <input type="url" class="form-control" id="website">
                            </div>

                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea name="" id="message" cols="30" rows="10" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <input type="submit" value="Post Comment" class="btn btn-primary">
                            </div>

                        </form>
                    </div>
                </div>

            </div>

            <!-- END main-content -->

            <div class="col-md-12 col-lg-4 sidebar">
                <div class="sidebar-box search-form-wrap">
                    <form action="#" class="sidebar-search-form">
                        <span class="bi-search"></span>
                        <input type="text" class="form-control" id="s" placeholder="Type a keyword and hit enter">
                    </form>
                </div>
                <!-- END sidebar-box -->
                <!-- <div class="sidebar-box">
                    <div class="bio text-center">
                        <img src="front_theme/images/person_2.jpg" alt="Image Placeholder" class="img-fluid mb-3">
                        <div class="bio-body">
                            <h2>Hannah Anderson</h2>
                            <p class="mb-4">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Exercitationem facilis sunt repellendus excepturi beatae porro debitis voluptate nulla quo veniam fuga sit molestias minus.</p>
                            <p><a href="#" class="btn btn-primary btn-sm rounded px-2 py-2">Read my bio</a></p>
                            <p class="social">
                                <a href="#" class="p-2"><span class="fa fa-facebook"></span></a>
                                <a href="#" class="p-2"><span class="fa fa-twitter"></span></a>
                                <a href="#" class="p-2"><span class="fa fa-instagram"></span></a>
                                <a href="#" class="p-2"><span class="fa fa-youtube-play"></span></a>
                            </p>
                        </div>
                    </div>
                </div> -->
                <!-- END sidebar-box -->
                <div class="sidebar-box">
                    <h3 class="heading">Popular Posts</h3>
                    <div class="post-entry-sidebar">
                        <ul>
                            <li>
                                <a href="">
                                    <img src="front_theme/images/img_1_sq.jpg" alt="Image placeholder" class="me-4 rounded">
                                    <div class="text">
                                        <h4>There’s a Cool New Way for Men to Wear Socks and Sandals</h4>
                                        <div class="post-meta">
                                            <span class="mr-2">March 15, 2018 </span>
                                        </div>
                                    </div>
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>
                <!-- END sidebar-box -->

                <div class="sidebar-box">
                    <h3 class="heading">Categories</h3>
                    <ul class="categories">
                        <li><a href="#">Food <span>(12)</span></a></li>

                    </ul>
                </div>
                <!-- END sidebar-box -->

                <div class="sidebar-box">
                    <h3 class="heading">Tags</h3>
                    <ul class="tags">
                        <li><a href="#">Travel</a></li>

                    </ul>
                </div>
            </div>
            <!-- END sidebar -->

        </div>
    </div>
</section>


<!-- Start posts-entry -->
<section class="section posts-entry posts-entry-sm bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-uppercase text-black">More Blog Posts</div>
        </div>
        <div class="row">

            <div class="col-md-6 col-lg-3">
                <div class="blog-entry">
                    <a href="single.html" class="img-link">
                        <img src="front_theme/images/img_1_horizontal.jpg" alt="Image" class="img-fluid">
                    </a>
                    <span class="date">Apr. 14th, 2022</span>
                    <h2><a href="single.html">Thought you loved Python? Wait until you meet Rust</a></h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                    <p><a href="#" class="read-more">Continue Reading</a></p>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- End posts-entry -->
<?php include('footer.php') ?>