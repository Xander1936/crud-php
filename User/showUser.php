<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <main>
        <div class="link_container">
            <a href="../User/addUser.php" class="link">Add User</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include_once "../connect_ddb.php"; // Ensure this file is correctly pathed
                    // Users List
                    $sql = "SELECT * FROM users";
                    $result = mysqli_query($conn, $sql);
                    // Check if there are results and display them
                    if ($result && mysqli_num_rows($result) > 0) {
                        // Show the users
                        while ($row = mysqli_fetch_assoc($result)) {                           
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <!-- Edit and Delete links with user_id as a parameter -->
                    <td class="image"><a href="modifyUser.php?id=<?php echo $row['user_id']; ?>"><img src="../images/write.png" alt="Edit"></a></td>
                    <td class="image"><a href="deleteUser.php?id=<?php echo $row['user_id']; ?>"><img src="../images/remove.png" alt="Delete"></a></td>
                </tr>
                <?php
                        }
                    } else {
                        echo "<tr><td colspan='4' class='message'>No users found.</td></tr>";
                    }
                ?>
            </tbody>
        </table>
    </main>
</body>
</html>