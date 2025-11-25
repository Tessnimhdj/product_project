 <?php


    $server_name = "localhost";
    $username = "root";
    $db_name = "products_db";
    $password = "";

    try {
        $conn = new PDO("mysql:host=$server_name;dbname=$db_name", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
