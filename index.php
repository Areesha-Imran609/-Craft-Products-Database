<?php
include 'db.php';

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Craft House | Handmade Products</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Craft House</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#products">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#footer">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<header class="hero text-center">
    <div class="container">
        <h1>Welcome to Craft House</h1>
        <p>Discover beautiful handmade creations</p>
    </div>
</header>

<!-- Product Section -->
<section class="container my-5" id="products">

    <div class="text-center mb-4">
        <h2>Our Products</h2>
        <p class="text-muted">Explore our handmade collection</p>
    </div>

    <div class="row g-4">

        <?php if ($result && mysqli_num_rows($result) > 0) { ?>

            <?php while ($product = mysqli_fetch_assoc($result)) { ?>

                <div class="col-12 col-sm-6 col-lg-4">

                    <div class="card product-card h-100">

                        <div class="product-placeholder">

                            <?php if (!empty($product['image_url'])) { ?>

                                <img
                                    src="<?php echo htmlspecialchars($product['image_url']); ?>"
                                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                                    style="width:100%; height:190px; object-fit:cover;"
                                    onerror="this.style.display='none';"
                                >

                            <?php } else { ?>

                                Product Image

                            <?php } ?>

                        </div>

                        <div class="card-body text-center">

                            <h5 class="card-title">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </h5>

                            <p class="card-text text-muted">
                                <?php echo htmlspecialchars($product['description']); ?>
                            </p>

                            <p class="fw-bold">
                                Rs. <?php echo number_format((float)$product['price'], 2); ?>
                            </p>

                            <a href="#" class="btn btn-dark">
                                View Product
                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12 text-center">
                <p>No products available.</p>
            </div>

        <?php } ?>

    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4" id="footer">
    <div class="container">
        <h5>Craft House</h5>
        <p class="mb-0">Handmade with creativity and care.</p>
        <small>© 2026 Craft House. All Rights Reserved.</small>
    </div>
</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
