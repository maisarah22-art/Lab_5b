<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Registration</title>
</head>
<body>

    <h2>User Registration</h2>

    <?php
        // Connect to the database
        $conn = mysqli_connect("localhost", "root", "", "Lab_5b");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Check if the form is submitted
        if (isset($_POST['submit'])) {

            $matrix = $_POST['matrix'];
            $name = $_POST['name'];
            $password = $_POST['password'];
            $role = $_POST['role'];

            // Insert data into users table
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (matrix, name, password, role)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $matrix,
                $name,
                $hashedPassword,
                $role
            );

            if (mysqli_stmt_execute($stmt)) {
                echo "Registration successful!";
            } else {
                echo "Error: " . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_close($conn);
    ?>

    <form method="POST" action="">

        <p>
            Matric:
            <input type="text" name="matrix" maxlength="10" required>
        </p>

        <p>
            Name:
            <input type="text" name="name" maxlength="100" required>
        </p>

        <p>
            Password:
            <input type="password" name="password" required>
        </p>

        <p>
            Role:
            <select name="role" required>
                <option value="">Please select</option>
                <option value="Student">Student</option>
                <option value="Lecturer">Lecturer</option>
                <option value="Staff">Staff</option>
            </select>
        </p>

        <input type="submit" name="submit" value="Submit">

    </form>

</body>
</html>