<?php
    session_start();

    // Check whether the user has logged in
    if (!isset($_SESSION['matrix'])) {
        header("Location: login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Display Users</title>
</head>
<body>

    <h2>User Information</h2>

    <?php
        // Connect to database
        $conn = mysqli_connect("localhost", "root", "", "Lab_5b");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Retrieve user information
        $sql = "SELECT matrix AS matric, name, role AS level FROM users";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            die("Query failed: " . mysqli_error($conn));
        }
    ?>

    <table border="1" cellpadding="8">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo htmlspecialchars($row['matric']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['level']); ?></td>

            <td>
                <a href="update.php?matrix=<?php echo urlencode($row['matric']); ?>">Update</a>
                |
                <a href="delete.php?matrix=<?php echo urlencode($row['matric']); ?>">Delete</a>
            </td>
        </tr>

        <?php } ?>

    </table>

    <?php
        mysqli_close($conn);
    ?>

</body>
</html>