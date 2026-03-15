<?php 
    $user_id = $_GET['id']; // Get the user ID from the URL parameter
    if(isset($_POST['send'])) {
        if (isset($_POST['username']) && 
            isset($_POST['email']) && 
            $_POST['username'] !== "" && 
            $_POST['email'] !== "") {

            include_once "../connect_ddb.php"; // Ensure this path is correct
            extract($_POST); // Extract the POST variables

            $sql = "UPDATE users SET user_name='$username', email='$email' WHERE user_id=$user_id"; // Update the user with the new values

            if(mysqli_query($conn, $sql)) {
                header("location: showUser.php?message=User+updated+successfully");
                exit(); // Ensure no further code is executed after redirection
            } else {
                header("location: modifyUser.php?id=$user_id&message=Modify+ Failed");
                exit(); // Ensure no further code is executed after redirection
            }
        } else {
            header("location: modifyUser.php?id=$user_id&message=Please+fill+in+all+fields");
            exit(); // Ensure no further code is executed after redirection
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php
        include_once "../connect_ddb.php"; // Ensure this file is correctly pathed
        
        // Users List
        $sql = "SELECT * FROM users where user_id = $user_id"; // Get the user ID from the URL parameter
        $result = mysqli_query($conn, $sql);
        // Output data of each row
        while($row = mysqli_fetch_assoc($result)) {
        ?>
    
        <form action="" method="post">
            <h1>Edit user</h1>
            <input type="text" name="username" value="<?php echo $row['user_name']; ?>" id="" placeholder="Username">
            <input type="email" name="email" value="<?php echo $row['email']; ?>" id="" placeholder="Email">
            <input type="submit" name="send" id="" value="update">
            <a class="link back" href="showUser.php">Cancel</a> 
        </form>
        
        <?php 
        }
        ?>
</body>
</html>