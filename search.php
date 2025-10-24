<?php
include('header.php');

$pageTitle = "Search Results";
include('config.php');

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $searchQuery = $_GET['q'];

    // Query to fetch posts that match the search query
    $sql = "SELECT * FROM posts WHERE status = '1' AND (meta_title LIKE '%$searchQuery%' OR meta_description LIKE '%$searchQuery%')";
    $result = mysqli_query($conn, $sql) or die("Query Failed");

    echo '<div class="container">';
    echo '<section class="posts-list">';
    echo '<div class="row">';

    if (mysqli_num_rows($result) > 0) {
        echo '<div class="col-sm-12 my-5">';
        echo '<h2 class="posts-entry-title">Your Search Results</h2>';
        echo '</div>';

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
    } else {
        echo "<h1 class'text-center my-3'>No result found</h1>";
    }

    echo '</div>'; // Close the row
    echo '</section>';
    echo '</div>'; // Close the container
}

include('footer.php');
