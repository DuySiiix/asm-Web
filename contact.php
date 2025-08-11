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
    <title>Contact Us </title>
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
        <h1 class="text-center mb-4">Where to Find Us</h1>
        <div class="card">
            <div class="card-body">
                <div class="form-container text-style bold mb-4">
                    <Address>6 Trinh Van Bo, Ha Noi, VietNam</Address>
                    Main company address goes here.
                    <p>    </p>
                    <p>For inquiries, please email us at <a href="mailto:inquiries@example.com">inquiries@example.com</a></p>
                    <p>For support, please email us at <a href="mailto:support@example.com">support@example.com</a></p>
                    <p>For feedback, please email us at <a href="mailto:feedback@example.com">feedback@example.com</a>
                    </p>
                    <a href="index.php" class="btn btn-primary mt-3">Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>