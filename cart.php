<?php
session_start();
require "database.php"; ?>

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
    <title>Shopping cart</title>
</head>
<div
    class="top-bar bg-light shadow-sm py-2 px-4 d-flex justify-content-between align-items-center border-bottom position-sticky top-0 z-3">
    <div class="logo fw-bold custom-orange-dark d-flex align-items-center fs-5">
        <i class="bi bi-fill me-2 fs-4"></i> SIX SPORTS
    </div>

    <div class="user-actions d-flex align-items-center">
        <?php if (isset($_SESSION['username'])): ?>
            <div class="d-flex align-items-center me-3">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['username']); ?>&background=random"
                    alt="User Avatar" class="rounded-circle shadow-sm me-2" width="36" height="36">
            </div>
            <a href="logout.php" class="btn btn-sm btn-danger shadow-sm">Log out</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-sm custom-btn me-2">Login</a>
            <a href="register.php" class="btn btn-sm custom-btn">Register</a>
        <?php endif; ?>
    </div>
</div>

<body>
    <div class="container mt-5">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <h1 class="text-center mb-4">Shopping Cart</h1>
        <?php if (isset($_SESSION['username'])): ?>
            <p class="text-center">Welcome and check your cart, <strong><?php echo $_SESSION['username']; ?></strong>!</p>
        <?php else: ?>
            <p class="text-center">Please <a href="login.php">login</a> to view your cart.</p>
        <?php endif; ?>
        <?php
        if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?php
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-12">
                <?php
                // Fetch cart items for the logged-in user
                $user_id = $_SESSION['id'] ?? null;
                if ($user_id) {
                    $query = "SELECT cart.*, shoes.name as product_name, shoes.price 
                              FROM cart 
                              JOIN shoes ON cart.product_id = shoes.id 
                              WHERE cart.user_id = ?";
                    $stmt = mysqli_prepare($conn, $query);
                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);

                    if (mysqli_num_rows($result) > 0): ?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                                        <td><?php echo number_format($row['price'], 0, ',', '.'); ?> VND</td>
                                        <td><?php echo number_format($row['price'] * $row['quantity'], 0, ',', '.'); ?> VND
                                        </td>
                                        <td>
                                            <form action="remove.php" method="POST">
                                                <input type="hidden" name="cart_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total Amount:</strong></td>
                                    <td>
                                        <?php
                                        $total = 0;
                                        mysqli_data_seek($result, 0);
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $total += $row['price'] * $row['quantity'];
                                        }
                                        echo number_format($total, 0, ',', '.') . ' VND';
                                        ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                            data-bs-target="#orderModal">
                                            Place Order
                                        </button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>

                        <!-- Order Modal -->
                        <div class="modal fade" id="orderModal" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Order Confirmation</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="process_order.php" method="POST">
                                            <div class="mb-3">
                                                <label for="address" class="form-label">Delivery Address</label>
                                                <textarea class="form-control" id="address" name="address" required></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label for="phone" class="form-label">Phone Number</label>
                                                <input type="tel" class="form-control" id="phone" name="phone" required>
                                            </div>
                                            <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
                                            <button type="submit" class="btn btn-success">Confirm Order</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-primary mt-3" onclick="window.location.href='index.php'">Continue
                            Shopping</button>
                    <?php else: ?>
                        <p class="text-center">Your cart is empty. Come back homepage to buy something interesting!</p>
                        <div class=" text-center mt-4">
                            <a href="index.php" class="btn btn-primary">Go to Shop</a>

                        </div>
                    <?php endif;
                } else {
                    echo "<p class='text-center'>Please log in to view your cart.</p>";
                }
                mysqli_stmt_close($stmt);
                ?>
            </div>
        </div>
    </div>
</body>

</html>
<?php
if (isset($_GET["product_id"])) {
    $product_id = $_GET["product_id"];
    $user_id = $_SESSION['id'] ?? null;
    if (isset($product_id) && $user_id != null) {

        $string_query = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
        $stmt = mysqli_prepare($conn, $string_query);
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $quantity = $row['quantity'] + 1;
            $update_query = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
            $update_stmt = mysqli_prepare($conn, $update_query);
            $update_stmt->bind_param("iii", $quantity, $user_id, $product_id);
            $update_stmt->execute();
        } else {
            $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)";
            $insert_stmt = mysqli_prepare($conn, $insert_query);
            $insert_stmt->bind_param("ii", $user_id, $product_id);
            $insert_stmt->execute();
        }
        $_SESSION['message'] = "Product added to cart successfully.";
        mysqli_stmt_close(statement: $stmt);
        exit;

    } else {
        header("Location: index.php");
        exit;
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cart_id'])) {
    $cart_id = $_POST['cart_id'];
    $user_id = $_SESSION['id'] ?? null;

    if ($user_id) {
        // delete item from cart
        $query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $cart_id, $user_id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message'] = "Item removed successfully";
        } else {
            $_SESSION['error'] = "Error removing item";
        }
    }
}


