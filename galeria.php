<?php
include "db.php";

// Obtener filtro
$filtro = $_GET['filtro'] ?? "";

// === Totales (cantidad y precios) ===
$sql_total       = "SELECT COUNT(*) AS total, SUM(precio) AS suma FROM productos";
$sql_disponibles = "SELECT COUNT(*) AS total, SUM(precio) AS suma FROM productos WHERE estado='disponible'";
$sql_agotados    = "SELECT COUNT(*) AS total, SUM(precio) AS suma FROM productos WHERE estado='agotado'";

$total_data       = $conn->query($sql_total)->fetch_assoc();
$disponibles_data = $conn->query($sql_disponibles)->fetch_assoc();
$agotados_data    = $conn->query($sql_agotados)->fetch_assoc();

// === Consulta para productos filtrados ===
$sql = "SELECT * FROM productos";
if ($filtro == "disponible") {
    $sql .= " WHERE estado='disponible'";
} elseif ($filtro == "agotado") {
    $sql .= " WHERE estado='agotado'";
}
$sql .= " ORDER BY id DESC";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Galería | Viva La Vida Store</title>
  <link rel="stylesheet" href="stylegaleria.css">
  <link rel="icon" type="image/x-icon" href="imagen/sandia.png">
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <nav>
    <div class="logo">
      <img src="imagen/sandia.png" alt="logo">
      <h1>VIVA LA VIDA STORE</h1>
    </div>
    <ul>
      <li><a href="index.php">INICIO</a></li>
      <li><a href="catalogo.php">CATALOGO</a></li>
      <li><a href="servicio.php">SERVICIO</a></li>
      <li><a href="galeria.php" class="active">GALERIA</a></li>
    </ul>
  </nav>

  <!-- ===== TABS FILTRO ===== -->
  <div class="tabs">
    <a href="galeria.php?filtro=disponible" class="tab verde <?php echo ($filtro=='disponible')?'active':''; ?>">Disponibles</a>
    <a href="galeria.php?filtro=agotado" class="tab rojo <?php echo ($filtro=='agotado')?'active':''; ?>">Agotados</a>
    <a href="galeria.php" class="tab" style="background:#f34e86; <?php echo ($filtro=='')?'transform:scale(1.1);box-shadow:0 4px 8px rgba(0,0,0,0.2);':''; ?>">Todos</a>
  </div>

  <!-- ===== TOTALES ===== -->
  <section class="totales">
    <h2>Resumen de Productos</h2>
    <div class="totales-grid">
      <div class="total-card total-todos">
        <p><b>Total:</b> <?php echo $total_data['total']; ?> productos</p>
        <p><b>Precios:</b> $<?php echo number_format($total_data['suma'] ?? 0, 2); ?></p>
      </div>
      <div class="total-card total-disponibles">
        <p><b>Disponibles:</b> <?php echo $disponibles_data['total']; ?> productos</p>
        <p><b>Precios:</b> $<?php echo number_format($disponibles_data['suma'] ?? 0, 2); ?></p>
      </div>
      <div class="total-card total-agotados">
        <p><b>Agotados:</b> <?php echo $agotados_data['total']; ?> productos</p>
        <p><b>Precios:</b> $<?php echo number_format($agotados_data['suma'] ?? 0, 2); ?></p>
      </div>
    </div>
  </section>

  <!-- ===== GALERÍA ===== -->
  <section class="productos">
    <h2>Galería de Productos</h2>
    <div class="productos-grid">
      <?php
      if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
          $estado = ($row["estado"] == "disponible") ? "Disponible" : "Agotado";
          echo "
          <div class='producto'>
            <img src='uploads/".$row["imagen"]."' alt='".$row["nombre"]."'>
            <h3>".$row["nombre"]."</h3>
            <p><b>$".$row["precio"]."</b></p>
            <p class='".($estado=="Disponible"?"disponible":"agotado")."'>".$estado."</p>
          </div>
          ";
        }
      } else {
        echo "<p>No hay productos en la galería.</p>";
      }
      ?>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer>
    <p>© 2024 Viva La Vida</p>
    <div class="social">
      <a href="#"><img src="imagen/instagram.png" alt="Instagram"></a>
      <a href="#"><img src="imagen/facebook.png" alt="Facebook"></a>
    </div>
  </footer>
</body>
</html>
