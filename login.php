<?php
session_start();
include "database.php";
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_input = trim($_POST['username']);
    $password = trim($_POST['password']);
    // Check input validity
    if (empty($username_input) || empty($password)) {
        $error = "❌ Please fill in both fields.";
    } else {
        $query = "SELECT id, username, password FROM sixsports WHERE username = ?";
        $stmt = mysqli_prepare($conn, $query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $username_input);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                switch (mysqli_stmt_num_rows($stmt)) {
                    case 1:
                        mysqli_stmt_bind_result($stmt, $userid, $username, $hashed_password);
                        mysqli_stmt_fetch($stmt);

                        if (password_verify($password, $hashed_password)) {
                            $_SESSION['id'] = $userid;
                            $_SESSION['username'] = $username;
                            header("Location: index.php");
                            exit();
                        } else {
                            $error = "❌ Incorrect password.";
                        }
                        break;
                    default:
                        $error = "❌ No account found with this username.";
                        break;
                }
            } else {
                $error = "❌ Query error: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "❌ Failed to prepare statement.";
        }
    }
}

mysqli_close($conn);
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

    <title>Login</title>
</head>
<?php if (!empty($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<body>
    <div class="form-container mt-5">
        <h1 class="text-center">Login</h1>
        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        <p class="mt-3">Don't have an account? <a href="register.php">Register</a></p>

    </div>
</body>

</html>