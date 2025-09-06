<?php
include "db.php";

/* ========= INSERTS ========= */
// Pagos al mes (Colectivo 21)
if (isset($_POST["agregar_pago"])) {
  $pago  = floatval($_POST["pago"]);
  $fecha = $_POST["fecha_pago"] ?? date('Y-m-d');
  $conn->query("INSERT INTO pagos (pago, fecha) VALUES ($pago, '$fecha')");
}

/* Venta/Ganancia (Colectivo 21) */
if (isset($_POST["agregar_venta_colectivo"])) {
  $venta     = floatval($_POST["venta_c"]);
  $ganancia  = floatval($_POST["ganancia_c"]);
  $fecha     = $_POST["fecha_c"] ?? date('Y-m-d');
  $conn->query("INSERT INTO ventas_colectivo (venta, ganancia, fecha) VALUES ($venta, $ganancia, '$fecha')");
}

/* Venta en casa */
if (isset($_POST["agregar_venta_casa"])) {
  $venta     = floatval($_POST["venta"]);
  $ganancia  = floatval($_POST["ganancia"]);
  $fecha     = $_POST["fecha"] ?? date('Y-m-d');
  $conn->query("INSERT INTO ventas (venta, ganancia, fecha) VALUES ($venta, $ganancia, '$fecha')");
}

/* ========= DELETES ========= */
if (isset($_GET["del_pago"])) {
  $id = intval($_GET["del_pago"]);
  $conn->query("DELETE FROM pagos WHERE id=$id");
}
if (isset($_GET["del_venta_colectivo"])) {
  $id = intval($_GET["del_venta_colectivo"]);
  $conn->query("DELETE FROM ventas_colectivo WHERE id=$id");
}
if (isset($_GET["del_venta"])) {
  $id = intval($_GET["del_venta"]);
  $conn->query("DELETE FROM ventas WHERE id=$id");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Servicio | Viva La Vida Store</title>
  <link rel="stylesheet" href="styleservicio.css" />
  <link rel="icon" type="image/x-icon" href="imagen/sandia.png">
</head>
<body>

  <!-- NAV -->
  <nav>
    <div class="logo">
      <img src="imagen/sandia.png" alt="logo">
      <h1>VIVA LA VIDA STORE</h1>
    </div>
    <ul>
      <li><a href="index.php">INICIO</a></li>
      <li><a href="catalogo.php">CATALOGO</a></li>
      <li><a class="active" href="servicio.php">SERVICIO</a></li>
      <li><a href="galeria.php">GALERIA</a></li>
    </ul>
  </nav>

  <h2 class="titulo">Colectivo 21</h2>

  <!-- FILA ARRIBA: dos tablas de Colectivo 21 -->
  <div class="paneles">
    <!-- Pagos al mes -->
    <div class="caja">
      <form method="POST" class="form">
        <h3>Pagos al mes</h3>
        <input type="number" step="0.01" name="pago" placeholder="Pago" required>
        <input type="date" name="fecha_pago" required>
        <button type="submit" name="agregar_pago" class="btn-primary">+ Registrar pago</button>
      </form>

      <table>
        <thead>
          <tr>
            <th>Pagos al mes</th>
            <th>Fecha</th>
            <th>Opciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $resPagos = $conn->query("SELECT * FROM pagos ORDER BY fecha DESC, id DESC");
            $totalPagos = 0;
            if ($resPagos && $resPagos->num_rows) {
              while ($r = $resPagos->fetch_assoc()) {
                $totalPagos += floatval($r["pago"]);
                echo "<tr>
                        <td>$".$r["pago"]."</td>
                        <td>".$r["fecha"]."</td>
                        <td><a class='btn-delete' href='servicio.php?del_pago=".$r["id"]."'>Eliminar</a></td>
                      </tr>";
              }
            } else {
              echo "<tr><td colspan='3'>Sin registros</td></tr>";
            }
          ?>
          <tr class="totales">
            <td colspan="3"><b>Total Pagos: $<?php echo number_format($totalPagos,2); ?></b></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Venta/Ganancia (Colectivo 21) -->
    <div class="caja">
      <form method="POST" class="form">
        <h3>Venta / Ganancia</h3>
        <input type="number" step="0.01" name="venta_c" placeholder="Venta" required>
        <input type="number" step="0.01" name="ganancia_c" placeholder="Ganancia" required>
        <input type="date" name="fecha_c" required>
        <button type="submit" name="agregar_venta_colectivo" class="btn-primary">+ Registrar</button>
      </form>

      <table>
        <thead>
          <tr>
            <th>Venta</th>
            <th>Ganancia</th>
            <th>Fecha</th>
            <th>Opciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $resVC = $conn->query("SELECT * FROM ventas_colectivo ORDER BY fecha DESC, id DESC");
            $totVentaC = 0; $totGanC = 0;
            if ($resVC && $resVC->num_rows) {
              while ($r = $resVC->fetch_assoc()) {
                $totVentaC += floatval($r["venta"]);
                $totGanC   += floatval($r["ganancia"]);
                echo "<tr>
                        <td>$".$r["venta"]."</td>
                        <td>$".$r["ganancia"]."</td>
                        <td>".$r["fecha"]."</td>
                        <td><a class='btn-delete' href='servicio.php?del_venta_colectivo=".$r["id"]."'>Eliminar</a></td>
                      </tr>";
              }
            } else {
              echo "<tr><td colspan='4'>Sin registros</td></tr>";
            }
          ?>
          <tr class="totales">
            <td><b>$<?php echo number_format($totVentaC,2); ?></b></td>
            <td><b>$<?php echo number_format($totGanC,2); ?></b></td>
            <td colspan="2"><b>Total</b></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <h3 class="subtitulo">Venta en casa</h3>

  <!-- TABLA ABAJO: Venta en casa -->
  <div class="fila-centro">
    <div class="caja caja-sm">
      <form method="POST" class="form">
        <input type="number" step="0.01" name="venta" placeholder="Venta" required>
        <input type="number" step="0.01" name="ganancia" placeholder="Ganancia" required>
        <input type="date" name="fecha" required>
        <button type="submit" name="agregar_venta_casa" class="btn-primary">+ Agregar</button>
      </form>

      <table>
        <thead>
          <tr>
            <th>Venta</th>
            <th>Ganancia</th>
            <th>Fecha</th>
            <th>Opciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $resCasa = $conn->query("SELECT * FROM ventas ORDER BY fecha DESC, id DESC");
            $totVenta = 0; $totGan = 0;
            if ($resCasa && $resCasa->num_rows) {
              while ($r = $resCasa->fetch_assoc()) {
                $totVenta += floatval($r["venta"]);
                $totGan   += floatval($r["ganancia"]);
                echo "<tr>
                        <td>$".$r["venta"]."</td>
                        <td>$".$r["ganancia"]."</td>
                        <td>".$r["fecha"]."</td>
                        <td><a class='btn-delete' href='servicio.php?del_venta=".$r["id"]."'>Eliminar</a></td>
                      </tr>";
              }
            } else {
              echo "<tr><td colspan='4'>Sin registros</td></tr>";
            }
          ?>
          <tr class="totales">
            <td><b>$<?php echo number_format($totVenta,2); ?></b></td>
            <td><b>$<?php echo number_format($totGan,2); ?></b></td>
            <td colspan="2"><b>Total</b></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <p>© 2024 Viva La Vida</p>
    <div class="social">
      <a href="#"><img src="imagen/instagram.png" alt="Instagram"></a>
      <a href="#"><img src="imagen/facebook.png" alt="Facebook"></a>
    </div>
  </footer>
</body>
</html>
