<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .home-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            text-align: center;
            background-color: #ffffff;
        }

        h1 {
            margin-bottom: 30px;
            font-weight: 600;
            color: #333;
        }

        .btn-custom {
            padding: 12px 25px;
            font-size: 18px;
        }
    </style>
</head>

<body>

    <div class="container home-container">
        <div class="card">
            <h1>مرحباً بك</h1>
            <a href="products.php" class="btn btn-primary btn-custom">عرض جميع المنتجات</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>