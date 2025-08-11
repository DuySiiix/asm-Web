<?php
session_start();
require "database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cart_id'])) {
    $cart_id = $_POST['cart_id'];
    $user_id = $_SESSION['id'] ?? null;

    if ($user_id) {
        $query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $cart_id, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message'] = "Item removed successfully";
        } else {
            $_SESSION['error'] = "Error removing item";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
}

header("Location: cart.php");
exit;