<?php
$productId = isset($_GET['id']) ? intval($_GET['id']) : 1;
$apiUrl = "https://dummyjson.com/products/{$productId}";
$response = @file_get_contents($apiUrl);
$product = $response ? json_decode($response, true) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? htmlspecialchars($product['title']) : 'Product Detail'; ?> - Makeup vs Glow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff0f5; }
        .detail-img { max-height: 400px; object-fit: contain; background: #fff; border-radius: 15px; padding: 20px; }
        .btn-pink { background-color: #ff69b4; color: white; border-radius: 25px; }
        .btn-pink:hover { background-color: #ff1493; color: white; }
    </style>
</head>
<body>
    <div class="container my-5">
        <a href="index.php" class="btn btn-outline-dark mb-4">&larr; Back to Products</a>
        <div class="row bg-white p-4 rounded-4 shadow-sm">
            <?php if ($product): ?>
                <div class="col-md-6 text-center">
                    <img src="<?php echo htmlspecialchars($product['thumbnail']); ?>" class="img-fluid detail-img shadow-sm" alt="">
                </div>
                <div class="col-md-6 d-flex flex-column justify-content-center">
                    <h2 class="fw-bold text-dark"><?php echo htmlspecialchars($product['title']); ?></h2>
                    <h4 class="text-danger fw-bold my-3">$<?php echo htmlspecialchars($product['price']); ?></h4>
                    <p class="text-muted"><?php echo htmlspecialchars($product['description']); ?></p>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
                    <p><strong>Rating:</strong> ⭐ <?php echo htmlspecialchars($product['rating']); ?> / 5</p>
                    <div class="mt-4">
                        <a href="#" class="btn btn-pink px-4 py-2">Add to Cart</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="col-12 text-center text-danger">Product details not found.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>