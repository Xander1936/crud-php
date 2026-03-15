<?php
    if (isset($_POST['send'])) {
        if (isset($_POST['username']) && 
            isset($_POST['email']) && 
            $_POST['username'] !== "" && 
            $_POST['email'] !== "") {

            include_once "../connect_ddb.php"; // Ensure this path is correct

            // Use prepared statements for security
            $stmt = $conn->prepare("INSERT INTO users (user_name, email) VALUES (?, ?)");
            $stmt->bind_param("ss", $_POST['username'], $_POST['email']); // Bind the parameters

            if ($stmt->execute()) {
                header("Location: showUser.php?message=User+added+successfully");
                exit(); // Ensure no further code is executed after redirection
            } else {
                header("Location: addUser.php?message=Error+adding+user");
                exit(); // Ensure no further code is executed after redirection
            }

            $stmt->close(); // Close the prepared statement
        } else {
            header("Location: addUser.php?message=Please+fill+in+all+fields");
            exit(); // Ensure no further code is executed after redirection
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link rel="stylesheet" href="../css/style.css"> <!-- Ensure this path is correct -->
</head>
<body>
    <form action="" method="post">
        <h1>Add a User</h1>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="submit" name="send" value="Add">
        <a class="link back" href="showUser.php">Cancel</a>
    </form>
    <?php 
        // Display success or error message
        if (isset($_GET['message'])) {
            echo "<p class='message'>" . htmlspecialchars($_GET['message']) . "</p>";
        }
    ?>
</body>
</html>