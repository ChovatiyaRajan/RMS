<?php
require '../../config/db.php';

// Sanitize id
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("Invalid ID");
}

// First select image
$res = $conn->query("SELECT image FROM menu_items WHERE id = $id");

if ($res && $row = $res->fetch_assoc()) {
    if (!empty($row['image'])) {
        $imagePath = "../../uploads/" . $row['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
}

// Then delete row
$conn->query("DELETE FROM menu_items WHERE id = $id");

header("Location: index.php");
exit();
?>
