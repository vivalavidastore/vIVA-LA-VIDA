<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($_POST['nombre'] as $i => $nombre) {
        $nombre = $conn->real_escape_string($nombre);
        $costo = (float) $_POST['costo'][$i];
        $precio = (float) $_POST['precio'][$i];
        $cantidad = (int) $_POST['cantidad'][$i];
        $estado = $conn->real_escape_string($_POST['estado'][$i]);

        // Procesar imagen
        $imagenNombre = "";
        if (isset($_FILES['imagen']['name'][$i]) && $_FILES['imagen']['error'][$i] == 0) {
            $imagenTmp = $_FILES['imagen']['tmp_name'][$i];
            $imagenNombre = time() . "_" . basename($_FILES['imagen']['name'][$i]);
            $destino = "uploads/" . $imagenNombre;

            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }
            move_uploaded_file($imagenTmp, $destino);
        }

        $sql = "INSERT INTO productos (nombre, imagen, costo, precio, cantidad, estado)
                VALUES ('$nombre', '$imagenNombre', $costo, $precio, $cantidad, '$estado')";
        $conn->query($sql);
    }

    header("Location: catalogo.php");
    exit;
}
?>
