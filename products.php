<?php
include "config.php";

$stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>قائمة المنتجات</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f7f7f7;
        }

        .product-card img {
            height: 180px;
            object-fit: cover;
        }
    </style>

</head>

<body>

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">قائمة المنتجات</h2>

            <a href="add_product.php" class="btn btn-primary">
                + إضافة منتج جديد
            </a>
        </div>

        <div class="row g-4">

            <?php foreach ($products as $prod): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card product-card shadow-sm">

                        <?php if (!empty($prod["image"])): ?>
                            <img src="uploads/<?= $prod['image'] ?>" class="card-img-top">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/300?text=No+Image" class="card-img-top">
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title"><?= $prod["name"] ?></h5>
                            <p class="card-text">
                                السعر: <b><?= $prod["price"] ?> دج</b><br>
                                الكمية: <b><?= $prod["quantity"] ?></b>
                            </p>

                            <div class="d-flex justify-content-between">
                                <a href="edit_product.php?id=<?= $prod['id'] ?>"
                                    class="btn btn-warning btn-sm">تعديل</a>

                                <a href="delete_product.php?id=<?= $prod['id'] ?>"
                                    onclick="return confirm('هل تريد الحذف؟')"
                                    class="btn btn-danger btn-sm">حذف</a>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>

        </div>

    </div>

</body>

</html>