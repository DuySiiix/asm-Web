<?php
include "database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $check_query = "SELECT * FROM sixsports WHERE email = ?";
    $stmt = mysqli_prepare($conn, $check_query);

    if ($stmt) {    
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error_message = "Email already exists. Please use a different email.";
        } else {
            $insert_query = "INSERT INTO sixsports (username, email, password) VALUES (?, ?, ?)";
            $stmt_insert = mysqli_prepare($conn, $insert_query);

            if ($stmt_insert) {
                mysqli_stmt_bind_param($stmt_insert, "sss", $username, $email, $password);
                if (mysqli_stmt_execute($stmt_insert)) {
                    header("Location: login.php");
                    exit();
                } else {
                    $error_message = "Error adding user: " . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt_insert);
            } else {
                $error_message = "Error preparing registration query: " . mysqli_error($conn);
            }
        }
        mysqli_stmt_close($stmt);
    } else {
        $error_message = "Error checking email: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="stylelogin.css">

    <title>Register</title>
</head>
<?php if (!empty($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>
<?php if (!empty($error_message)): ?>
    <div class="error"><?= $error_message ?></div>
<?php endif; ?>
    <div class="form-container mt-5">
        <h1 class="text-center">Register</h1>
        <form action="register.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
        <p class="mt-3">Already have an account? <a href="login.php">Login</a></p>

    </div>
</body>

</html>