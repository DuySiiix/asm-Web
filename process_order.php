<?php
session_start();
require "database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['id'] ?? null;
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $total_amount = $_POST['total_amount'];
    
    if ($user_id) {
        // Save data to database
        $order_query = "INSERT INTO orders (user_id, address, phone, total_amount) 
                       VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $order_query);
        mysqli_stmt_bind_param($stmt, "issd", $user_id, $address, $phone, $total_amount);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Đặt hàng thành công!";
            header("Location: cart.php");
            exit;
        } else {
            $_SESSION['error'] = "Lỗi khi đặt hàng: " . mysqli_error($conn);
            header("Location: cart.php");
            exit;
        }
    }
}

header("Location: cart.php");
exit;