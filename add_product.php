<?php
include "config.php";
// On inclut le fichier de configuration pour se connecter à la base de données.
// $conn est disponible pour effectuer des requêtes PDO.


// Vérification si le formulaire a été soumis en POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1️⃣ Récupération et nettoyage des données du formulaire
    $name = trim($_POST["name"]);
    // trim() supprime les espaces au début et à la fin du nom
    $price = floatval($_POST["price"]);
    // floatval() convertit la valeur en nombre décimal (float) pour le prix
    $quantity = intval($_POST["quantity"]);
    // intval() convertit la valeur en entier pour la quantité
    $description = trim($_POST["description"]);
    // trim() nettoie le texte du champ description

    $image = null;
    // Variable pour stocker le nom de l'image, initialement vide si l'utilisateur ne téléverse pas d'image

    // 2️⃣ Vérification si l'utilisateur a téléchargé une image
    if (!empty($_FILES["image"]["name"])) {

        // 2.1 Vérification des erreurs lors du téléchargement
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            die("Erreur lors du téléchargement du fichier.");
            // Si une erreur survient, on arrête l'exécution
        }

        // 2.2 Vérification de la taille du fichier (limite 2MB)
        if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            die("Fichier trop volumineux (max 2MB).");
            // Si le fichier dépasse la limite, on arrête
        }

        // 2.3 Vérification du type de fichier / extension autorisée
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        // pathinfo() récupère l'extension du fichier, strtolower() met tout en minuscules
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        // Types autorisés
        if (!in_array($ext, $allowed)) {
            die("Type de fichier non autorisé. Seuls jpg, png, gif sont permis.");
            // Arrêt si l'extension n'est pas autorisée
        }

        // 2.4 Génération d'un nom unique pour éviter les conflits
        $newImage = uniqid('img_', true) . '.' . $ext;
        // uniqid() crée un identifiant unique, on concatène l'extension

        // 2.5 Déplacement du fichier temporaire vers le dossier final "uploads"
        $dest = __DIR__ . "/uploads/" . $newImage;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
            die("Échec lors de la sauvegarde du fichier.");
            // Si le déplacement échoue, on arrête
        }

        $image = $newImage;
        // On met à jour la variable image avec le nom final du fichier
    }

    // 3️⃣ Insertion du nouveau produit dans la base de données
    $insert = $conn->prepare("INSERT INTO products (name, price, quantity, description, image) 
                              VALUES (?, ?, ?, ?, ?)");
    // Utilisation d'une requête préparée pour sécuriser contre les injections SQL
    $insert->execute([$name, $price, $quantity, $description, $image]);
    // Exécution de la requête avec les valeurs récupérées du formulaire

    // 4️⃣ Redirection vers la page des produits après insertion
    header("Location: products.php");
    exit();
    // exit() pour arrêter l'exécution après la redirection
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إضافة منتج جديد</title>
    <!-- Inclusion de Bootstrap pour le design -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            /* خلفية فاتحة */
        }

        .card {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        .preview-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }
    </style>
</head>

<body>

    <div class="container mt-5">

        <h2 class="mb-4">إضافة منتج جديد</h2>

        <!-- Formulaire pour ajouter un produit -->
        <form method="post" enctype="multipart/form-data">
            <!-- method="post" pour envoyer les données en POST -->
            <!-- enctype="multipart/form-data" obligatoire pour l'upload d'image -->

            <div class="mb-3">
                <label class="form-label">اسم المنتج</label>
                <input type="text" name="name" class="form-control" required placeholder="أدخل اسم المنتج">
                <!-- Champ texte pour le nom du produit, obligatoire -->
            </div>

            <div class="mb-3">
                <label class="form-label">السعر</label>
                <input type="number" step="0.01" name="price" class="form-control" required placeholder="أدخل السعر">
                <!-- Champ numérique pour le prix, step=0.01 pour les décimales -->
            </div>

            <div class="mb-3">
                <label class="form-label">الكمية</label>
                <input type="number" name="quantity" class="form-control" required placeholder="أدخل الكمية">
                <!-- Champ numérique pour la quantité, entier obligatoire -->
            </div>

            <div class="mb-3">
                <label class="form-label">الوصف</label>
                <textarea name="description" class="form-control" placeholder="أدخل وصف المنتج"></textarea>
                <!-- Zone texte pour la description -->
            </div>

            <div class="mb-3">
                <label class="form-label">رفع صورة</label>
                <input type="file" name="image" class="form-control">
                <!-- Champ pour uploader une image -->
            </div>

            <button class="btn btn-success">إضافة المنتج</button>
            <!-- Bouton d'envoi du formulaire -->

            <a href="products.php" class="btn btn-secondary">رجوع</a>
            <!-- Bouton retour vers la page des produits -->

        </form>

    </div>

</body>

</html>