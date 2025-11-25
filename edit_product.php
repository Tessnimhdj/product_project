<?php

include "config.php";

// Vérifie si l'ID du produit est fourni dans l'URL
if (!isset($_GET['id'])) {
    die("No product ID provided!");
}

$id = $_GET['id'];

/*
1**
 On utilise un "prepared statement" avec ? pour protéger la base de données
Cela évite les attaques SQL Injection, car les valeurs ne sont jamais insérées
 directement dans le texte SQL.
Le ? représente une valeur qui sera ajoutée plus tard de manière sécurisée .

2** 
IMPORTANT : Ne jamais écrire directement la variable dans la requête comme :
"SELECT * FROM products WHERE id = $id"
 C'est dangereux, car un utilisateur peut modifier l'URL et injecter du SQL
 Exemple de risque : id=1 OR 1=1 → renvoie toute la base !
 Donc on utilise toujours un paramètre ? pour plus de sécurité.
*/

$stmt = $conn->prepare("SELECT * FROM products WHERE id= ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifie si le produit existe
if (!$product) {
    die("Product not found!");
}

// Si le formulaire est soumis via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupération des champs du formulaire avec un nettoyage simple
    $name = trim($_POST["name"]);          // Supprime les espaces en début et fin
    $price = floatval($_POST["price"]);    // Convertit en nombre à virgule flottante
    $quantity = intval($_POST["quantity"]); // Convertit en entier
    $description = trim($_POST["description"]); // Nettoyage du texte

    $image = $product["image"]; // On garde par défaut l'image existante

    // Vérification si l'utilisateur a téléchargé une nouvelle image
    if (!empty($_FILES["image"]["name"])) {

        // 1. Vérification des erreurs de téléchargement
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            die("Erreur lors du téléchargement du fichier.");
        }

        // 2. Vérification de la taille du fichier (limite : 2MB)
        if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            die("Fichier trop volumineux (max 2MB).");
        }

        // 3. Vérification de l'extension / type du fichier
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif']; // Extensions autorisées
        if (!in_array($ext, $allowed)) {
            die("Type de fichier non autorisé. Seuls jpg, png, gif sont permis.");
        }

        // 4. Génération d'un nom de fichier sûr et unique
        $newImage = uniqid('img_', true) . '.' . $ext;

        // 5. Déplacement du fichier vers le dossier final
        $dest = __DIR__ . "/uploads/" . $newImage;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
            die("Échec lors de la sauvegarde du fichier.");
        }

        // 6. Suppression de l'ancienne image (si elle existe)
        if (!empty($product['image']) && file_exists(__DIR__ . '/uploads/' . $product['image'])) {
            unlink(__DIR__ . '/uploads/' . $product['image']);
        }

        // 7. Mise à jour du nom de l'image finale
        $image = $newImage;
    }

    // Mise à jour des données dans la base de données
    $update = $conn->prepare("UPDATE products
                              SET name = ?, price = ?, quantity = ?, description = ?, image = ? 
                              WHERE id = ?");
    $update->execute([$name, $price, $quantity, $description, $image, $id]);

    // Redirection vers la page produits après mise à jour
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>تعديل المنتج</title>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .preview-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .form-label {
            font-weight: 500;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="card p-4">
            <h2 class="mb-4 text-center">تعديل المنتج: <?= htmlspecialchars($product['name']) ?></h2>
            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" class="form-control" required
                        value="<?= htmlspecialchars($product['name']) ?>" placeholder="أدخل اسم المنتج">
                </div>

                <div class="mb-3">
                    <label class="form-label">السعر</label>
                    <input type="number" step="0.01" name="price" class="form-control" required
                        value="<?= htmlspecialchars($product['price']) ?>" placeholder="أدخل سعر المنتج">
                </div>

                <div class="mb-3">
                    <label class="form-label">الكمية</label>
                    <input type="number" name="quantity" class="form-control" required
                        value="<?= htmlspecialchars($product['quantity']) ?>" placeholder="أدخل الكمية">
                </div>

                <div class="mb-3">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control" placeholder="أدخل وصف المنتج"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">الصورة الحالية</label><br>
                    <?php if (!empty($product["image"])): ?>
                        <img src="uploads/<?= $product['image'] ?>" class="preview-img mb-2">
                    <?php else: ?>
                        <p>لا توجد صورة</p>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">تغيير الصورة</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="d-flex justify-content-between">
                    <button class="btn btn-success">حفظ التعديلات</button>
                    <a href="products.php" class="btn btn-secondary">رجوع</a>
                </div>

            </form>
        </div>
    </div>
</body>

</html>