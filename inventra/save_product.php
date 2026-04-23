<?php
include 'db.php';

if(isset($_POST['name'])){

    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    // 🔥 upload folder mo
    $folder = "inventra_uploads/";

    // create folder if wala pa
    if(!file_exists($folder)){
        mkdir($folder, 0777, true);
    }

    // image handling
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    // avoid duplicate filename
    $image_path = $folder . time() . "_" . basename($image);

    // move file
    if(move_uploaded_file($tmp, $image_path)){

        // save to database
        $stmt = $conn->prepare("
            INSERT INTO products (name, category, description, quantity, price, image)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssids",
            $name,
            $category,
            $description,
            $quantity,
            $price,
            $image_path
        );

        $stmt->execute();

        header("Location: products.php");
        exit();

    } else {
        echo "❌ Upload failed. Check folder permissions.";
    }
}
?>