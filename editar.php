<?php
include "db.php";

// Validaciones básicas
$id       = isset($_POST['id'])       ? (int)$_POST['id'] : 0;
$nombre   = isset($_POST['nombre'])   ? trim($_POST['nombre']) : "";
$costo    = isset($_POST['costo'])    ? (float)$_POST['costo'] : 0;
$precio   = isset($_POST['precio'])   ? (float)$_POST['precio'] : 0;
$cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;
$estado   = isset($_POST['estado'])   ? $_POST['estado'] : "disponible";
if (!in_array($estado, ["disponible","agotado"], true)) $estado = "disponible";

if ($id <= 0 || $nombre === "") {
  http_response_code(400);
  echo "Datos inválidos";
  exit;
}

// Obtener imagen actual (por si suben nueva para luego borrar la vieja)
$oldImg = "";
$q = $conn->prepare("SELECT imagen FROM productos WHERE id=?");
$q->bind_param("i", $id);
$q->execute();
$q->bind_result($oldImg);
$q->fetch();
$q->close();

// ¿Hay nueva imagen?
$tieneNueva = isset($_FILES['imagen']) && !empty($_FILES['imagen']['name']);

if ($tieneNueva) {
  // Subir archivo
  $dir = __DIR__ . "/uploads/";
  if (!is_dir($dir)) { @mkdir($dir, 0777, true); }

  $nombreArchivo = time() . "_" . preg_replace('/[^A-Za-z0-9.\-_]/','_', $_FILES['imagen']['name']);
  $destino = $dir . $nombreArchivo;

  if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
    http_response_code(500);
    echo "No se pudo subir la imagen";
    exit;
  }

  // Actualizar con imagen
  $sql = "UPDATE productos SET nombre=?, costo=?, precio=?, cantidad=?, estado=?, imagen=? WHERE id=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sddissi", $nombre, $costo, $precio, $cantidad, $estado, $nombreArchivo, $id);
  $ok = $stmt->execute();

  if ($ok && $oldImg) {
    $oldPath = __DIR__ . "/uploads/" . $oldImg;
    if (is_file($oldPath)) @unlink($oldPath);
  }
} else {
  // Actualizar sin tocar la imagen
  $sql = "UPDATE productos SET nombre=?, costo=?, precio=?, cantidad=?, estado=? WHERE id=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sddisi", $nombre, $costo, $precio, $cantidad, $estado, $id);
  $ok = $stmt->execute();
}

if (!isset($ok) || !$ok) {
  http_response_code(500);
  echo "Error al actualizar: " . $conn->error;
} else {
  echo "Producto actualizado correctamente";
}
