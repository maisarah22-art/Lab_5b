<?php
    session_start();

    $error = "";

    // Check whether the login form was submitted
    if (isset($_POST['login'])) {

        // Connect to the database
        $conn = mysqli_connect("localhost", "root", "", "Lab_5b");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Get the matric number and password
        $matrix = $_POST['matrix'];
        $password = $_POST['password'];

        // Find the user using their matric number
        $sql = "SELECT * FROM users WHERE matrix = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $matrix);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        // Check whether the user exists and password is correct
        if ($row = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $row['password'])) {

                // Authentication successful
                $_SESSION['matrix'] = $row['matrix'];
                header("Location: display.php");
                exit();

            } else {
                $error = "Invalid username or password, try login again.";
            }

        } else {
            $error = "Invalid username or password, try login again.";
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
</head>
<body>

    <h2>Login</h2>

    <?php
        if ($error != "") {
            echo "<p>" . htmlspecialchars($error) . "</p>";
        }
    ?>

    <form method="POST" action="">

        <p>
            Matric:
            <input type="text" name="matrix" required>
        </p>

        <p>
            Password:
            <input type="password" name="password" required>
        </p>

        <input type="submit" name="login" value="Login">

    </form>

    <p>
    <a href="register.php">Register</a> here if you have not.
</p>

</body>
</html>