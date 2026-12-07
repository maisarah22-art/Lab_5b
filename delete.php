<?php
session_start();

    if (!isset($_SESSION['matrix'])) {
        header("Location: login.php");
        exit();
    }
    $conn = mysqli_connect("localhost", "root", "", "Lab_5b");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $matrix = $_GET['matrix'] ?? '';

    if (isset($_POST['confirm_delete'])) {

        $matrix = $_POST['matrix'];

        $sql = "DELETE FROM users WHERE matrix = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $matrix);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: display.php");
            exit();
        } else {
            $error = "Error deleting user: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete User</title>
</head>
<body>

    <h2>Delete User</h2>

    <p>Are you sure you want to delete this user?</p>

    <?php if (isset($error)) { ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form method="POST" action="">
        <input type="hidden" name="matrix"
               value="<?php echo htmlspecialchars($matrix); ?>">

        <input type="submit" name="confirm_delete" value="Delete">

        <a href="display.php">Cancel</a>
    </form>

</body>
</html>