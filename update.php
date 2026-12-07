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

    // Get the original matric number
    $old_matrix = $_GET['matrix'] ?? $_POST['old_matrix'] ?? '';

    // Update user information when the form is submitted
    if (isset($_POST['update'])) {

        $matrix = $_POST['matrix'];
        $name = $_POST['name'];
        $role = $_POST['role'];

        $sql = "UPDATE users
                SET matrix = ?, name = ?, role = ?
                WHERE matrix = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $matrix,
            $name,
            $role,
            $old_matrix
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: display.php");
            exit();
        } else {
            $error = "Error updating user: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }

    // Retrieve the existing user's information
    $sql = "SELECT * FROM users WHERE matrix = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $old_matrix);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if (!$user) {
        die("User not found.");
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

    <h2>Update User</h2>

    <?php if (isset($error)) { ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form method="POST" action="">

        <input type="hidden" name="old_matrix"
               value="<?php echo htmlspecialchars($old_matrix); ?>">

        <p>
            Matric:
            <input type="text" name="matrix"
                   value="<?php echo htmlspecialchars($user['matrix']); ?>"
                   maxlength="10" required>
        </p>

        <p>
            Name:
            <input type="text" name="name"
                   value="<?php echo htmlspecialchars($user['name']); ?>"
                   maxlength="100" required>
        </p>

        <p>
            Access Level:
            <select name="role" required>
                <option value="lecturer"
                    <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>
                    lecturer
                </option>

                <option value="student"
                    <?php if ($user['role'] == 'student') echo 'selected'; ?>>
                    student
                </option>
            </select>
        </p>

        <input type="submit" name="update" value="Update">

        <a href="display.php">Cancel</a>

    </form>

</body>
</html>