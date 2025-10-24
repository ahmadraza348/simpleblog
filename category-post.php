<?php
include('header.php');

$pageTitle = "All Posts";
include('config.php');

// Check if the 'category' parameter is set in the URL
if (isset($_GET['category'])) {
    $categorySlug = $_GET['category'];

    // Retrieve the category ID based on the provided slug
    $categoryQuery = "SELECT id FROM categories WHERE slug = '$categorySlug' AND status = '1'";
    $categoryResult = mysqli_query($conn, $categoryQuery);

    if (mysqli_num_rows($categoryResult) > 0) {
        $categoryRow = mysqli_fetch_assoc($categoryResult);
        $categoryId = $categoryRow['id'];



        // Retrieve the category name based on the category ID
        $categoryNameQuery = "SELECT name FROM categories WHERE id = $categoryId";
        $categoryNameResult = mysqli_query($conn, $categoryNameQuery);

        if (mysqli_num_rows($categoryNameResult) > 0) {
            $categoryNameRow = mysqli_fetch_assoc($categoryNameResult);
            $categoryName = $categoryNameRow['name'];

            echo '<section class="section">';
            echo '<div class="container">';
            echo '<div class="row mb-4">';
            echo '<div class="col-sm-6">';
            echo '<h2 class="posts-entry-title">' . $categoryName . '</h2>';
            echo '</div>';
            echo '</div>';
            echo '<div class="row">';


            // Query to fetch posts related to the selected category
            $sql = "SELECT * FROM posts WHERE status = '1' AND category_id = $categoryId";
            $result = mysqli_query($conn, $sql) or die("Query Failed");

            while ($row = mysqli_fetch_assoc($result)) {

                $featuredImage = "uploads/" . $row['featured_image']; // Assuming the path to the featured image is correct
                $userId = $row['user_id'];

                // Query to fetch user information
                $userQuery = "SELECT name, image FROM users WHERE id = $userId";
                $userResult = mysqli_query($conn, $userQuery);
                $userRow = mysqli_fetch_assoc($userResult);
                $userName = $userRow['name'];
                $userImage = $userRow['image'];

                $createdAt = strtotime($row['created_at']);
                $humanReadableTime = date("F j, Y", $createdAt);

                echo '<div class="col-lg-4 mb-4">';
                echo '<div class="post-entry-alt">';
                echo '<a href="single-post.php?id=' . $row["id"] . '" class="img-link"><img src="' . $featuredImage . '" alt="Image" class="img-fluid"></a>';
                echo '<div class="excerpt">';
                echo '<h2><a href="single-post.php?id=' . $row["id"] . '">' . $row['meta_title'] . '</a></h2>';
                echo '<div class="post-meta align-items-center text-left clearfix">';
                echo '<figure class="author-figure mb-0 me-3 float-start">';

                // Define the base URL where your "uploads" folder is accessible
                $baseURL = '/blogweb/uploads/'; // Adjust this based on your URL structure

                if (!empty($userImage) && file_exists($_SERVER['DOCUMENT_ROOT'] . $baseURL . $userImage)) {
                    echo '<img src="' . $baseURL . $userImage . '" alt="User Image">';
                } else {
                    echo '<img src="/blogweb/front_theme/images/person_1.jpg" alt="Image" class="img-fluid">';
                }

                echo '</figure>';
                echo '<span class="d-inline-block mt-1">By <a href="#">' . $userName . '</a></span>';
                echo '<span>&nbsp;-&nbsp;' . $humanReadableTime . '</span>';
                echo '</div>';
                echo '<p>' . implode(' ', array_slice(explode(' ', $row['meta_description']), 0, 15)) . '...</p>';
                echo '<p><a href="single-post.php?id=' . $row["id"] . '" class="read-more">Continue Reading</a></p>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            } // End of the while loop

            echo '</div>'; 
            echo '</div>'; 
            echo '</section>'; 
        } else {
            echo "No posts found in this category.";
        }
    } else {
        echo "Category not found.";
    }
} else {
    echo "Category parameter not provided.";
}

include('footer.php');
