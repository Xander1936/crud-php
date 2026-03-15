<?php 
    $user_id = $_GET['id']; // Get the user ID from the URL parameter
    include_once "../connect_ddb.php"; // Ensure this file is correctly pathed
    // Delete the user from the database
    $sql = "DELETE FROM users WHERE user_id = $user_id";
    // Execute the query and check if it was successful
    if (mysqli_query($conn, $sql)) {
        // Redirect to the user list page after successful deletion
        header("location: showUser.php?message=User+deleted+successfully");
        exit(); // Ensure no further code is executed after redirection
    } else {
        header("location: showUser.php?message=Error+deleting+user");
        exit(); // Ensure no further code is executed after redirection
    }

?>