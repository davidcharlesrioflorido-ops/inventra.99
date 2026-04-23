<?php
include 'db.php';

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // kunin muna image name
    $result = $conn->query("SELECT image FROM products WHERE id=$id");

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // delete image file (kung meron)
        if (!empty($row['image'])) {
            $filePath = "inventra_uploads/" . $row['image'];

            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // delete product sa database
        $conn->query("DELETE FROM products WHERE id=$id");
    }
}

// balik sa dashboard
header("Location: dashboard.php");
exit();
?>