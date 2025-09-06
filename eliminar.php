<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Buscar producto y su imagen
    $res = $conn->query("SELECT imagen FROM productos WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $imagen = $row['imagen'];

        // Eliminar producto
        $conn->query("DELETE FROM productos WHERE id = $id");

        // Eliminar archivo de la carpeta uploads
        if ($imagen && file_exists("uploads/" . $imagen)) {
            unlink("uploads/" . $imagen);
        }
    }
}

// Redirigir de nuevo al catálogo
header("Location: catalogo.php");
exit;
?>
