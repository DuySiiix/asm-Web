<?php
session_start();
require "database.php";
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
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div
        class="top-bar bg-light shadow-sm py-2 px-4 d-flex justify-content-between 
        align-items-center border-bottom position-sticky top-0 z-3">
        <div class="logo fw-bold custom-orange-dark d-flex align-items-center fs-5">
            <i class="bi bi-fill me-2 fs-4"></i> SIX SPORTS
        </div>
        <div class="user-actions d-flex align-items-center">
            <?php if (isset($_SESSION['username'])): ?>
                <div class="d-flex align-items-center me-3">
                    <span class="fw-semibold text-dark">Hello, <strong><?php echo $_SESSION['username']; ?></strong></span>
                </div>
                <a href="logout.php" class="btn btn-sm btn-danger shadow-sm">Log out</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-sm custom-btn me-2">Login</a>
                <a href="register.php" class="btn btn-sm custom-btn">Register</a>
            <?php endif; ?>
        </div>
    </div>
    <nav class="mt-4 mb-4"></nav>
        <ul class="nav justify-content-center nav-pills custom-nav-bar">
            <li class="nav-item">
                <a class="nav-link" href="cart.php">Shopping Cart</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profile.php">Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="contact.php">Contact</a>
            </li>
        </ul>
    </nav>

    <p class="text-center"> </p>
    <div class="slideshow">
        <img src="IMG/shoses background3.png" class="slide active">
        <div class="dots"></div>
    </div>
    <div class="box-container mt-5">
        <h1 class="text-center mb-4">Welcome to SIX SPORTS</h1>
        <p class="text-center">Your one-stop shop for all sports gear and apparel.</p>
    </div>
    <h1>Best SHOES you can find in my shop!!!</h1>
    <div class="product-container">
        <?php
        $sql = "SELECT * FROM shoes";
        $result = $conn->query($sql);
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                ?>
                <div class="product-card">
                    <img src="IMG/<?php echo htmlspecialchars($row['img']); ?>"
                        alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><strong>Brand:</strong> <?php echo htmlspecialchars($row['brand']); ?></p>
                    <p><strong>Price:</strong> <?php echo number_format($row['price'], 0, ',', '.'); ?> VND</p>
                    <form method="get" action="cart.php">
                        <?php
                        $quantity = 0;
                        $string_query_get_quantity = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
                        $stmt_get_quantity = mysqli_prepare($conn, $string_query_get_quantity);
                        $stmt_get_quantity->bind_param("ii",$_SESSION['id'], $row['id']);
                        $stmt_get_quantity->execute();
                        $result_get_quantity = $stmt_get_quantity->get_result();
                        if ($result_get_quantity->num_rows > 0) {
                            $cart_item = $result_get_quantity->fetch_assoc();
                            $quantity = $cart_item['quantity'];
                        } else {
                            $quantity = 0;
                        }
                        ?>
                        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                        <button type="submit" class="btn btn-success">
                            <span class="badge bg-secondary"><?php echo $quantity; ?></span>
                            Add to cart
                        </button>
                    </form>
                </div>
                <?php
            endwhile;
        else:
            echo "<p>No products found.</p>";
        endif;
        $conn->close();
        ?>
    </div>
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-info">
            <p>&copy; 2025 Sneaker Shoes Shop. All Rights Reserved.</p>
        </div>
        <div class="footer-links">
            <ul>
                <li><a href="profile.php">Introduce</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Customer Support</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>
        <div class="footer-social">
            <a href="#" target="_blank" class="facebook">Facebook</a>
            <a href="#" target="_blank" class="instagram">Instagram</a>
            <a href="#" target="_blank" class="twitter">Twitter</a>
        </div>
    </footer>
</body>

</html>