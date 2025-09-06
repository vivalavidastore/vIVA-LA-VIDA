<?php 
include "db.php";

// === PAGINACIÓN (15 por página) ===
$porPagina = 15;
$pagina = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
$offset = ($pagina - 1) * $porPagina;

$total = $conn->query("SELECT COUNT(*) AS c FROM productos")->fetch_assoc()['c'] ?? 0;
$totalPaginas = max(1, (int)ceil($total / $porPagina));

$sql = "SELECT * FROM productos ORDER BY id DESC LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $offset, $porPagina);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Catálogo | Viva La Vida Store</title>
  <link rel="icon" type="image/x-icon" href="imagen/sandia.png">
  <link rel="stylesheet" href="stylescatalogo.css">

  <script>
    // === Calcular totales en fila ===
    function calcularFila(row) {
      const costo = parseFloat(row.querySelector(".costo")?.value) || 0;
      const precio = parseFloat(row.querySelector(".precio")?.value) || 0;
      const cantidad = parseInt(row.querySelector(".cantidad")?.value) || 0;

      const totalCosto = costo * cantidad;
      const totalVenta = precio * cantidad;
      const ganancia = totalVenta - totalCosto;

      row.querySelector(".total-costo").textContent = "$" + totalCosto.toFixed(2);
      row.querySelector(".total-venta").textContent = "$" + totalVenta.toFixed(2);
      row.querySelector(".ganancia").textContent = "$" + ganancia.toFixed(2);
    }

    // === Agregar nueva fila ===
    function addRow() {
      const tbody = document.getElementById("tablaProductos");
      const row = document.createElement("tr");

      row.innerHTML = `
        <td><input type="text" name="nombre[]" required></td>
        <td><input type="file" name="imagen[]"></td>
        <td><input type="number" step="0.01" class="costo" name="costo[]" oninput="calcularFila(this.closest('tr'))"></td>
        <td><input type="number" step="0.01" class="precio" name="precio[]" oninput="calcularFila(this.closest('tr'))"></td>
        <td><input type="number" class="cantidad" name="cantidad[]" value="1" oninput="calcularFila(this.closest('tr'))"></td>
        <td>
          <select name="estado[]">
            <option value="disponible">Disponible</option>
            <option value="agotado">Agotado</option>
          </select>
        </td>
        <td class="total-costo">$0.00</td>
        <td class="total-venta">$0.00</td>
        <td class="ganancia">$0.00</td>
        <td><button type="button" class="btn btn-delete" onclick="this.closest('tr').remove()">Eliminar</button></td>
      `;
      tbody.prepend(row);
    }

    // === Activar botones editar ===
    document.addEventListener("DOMContentLoaded", () => {
      document.querySelectorAll(".btn-edit").forEach(btn => {
        btn.addEventListener("click", () => {
          const row = btn.closest("tr");
          row.querySelectorAll("input, select").forEach(el => el.disabled = false);
          row.querySelector(".btn-save").style.display = "inline-block";
          row.querySelector(".btn-cancel").style.display = "inline-block";
          btn.style.display = "none";
        });
      });

      // === Cancelar edición ===
      document.querySelectorAll(".btn-cancel").forEach(btn => {
        btn.addEventListener("click", () => {
          location.reload();
        });
      });

      // === Guardar edición ===
      document.querySelectorAll(".btn-save").forEach(btn => {
        btn.addEventListener("click", () => {
          const row = btn.closest("tr");
          const id = row.dataset.id;
          const data = new FormData();
          data.append("id", id);
          data.append("nombre", row.querySelector(".nombre").value);
          data.append("costo", row.querySelector(".costo").value);
          data.append("precio", row.querySelector(".precio").value);
          data.append("cantidad", row.querySelector(".cantidad").value);
          data.append("estado", row.querySelector(".estado").value);

          fetch("editar.php", {
            method: "POST",
            body: data
          })
          .then(res => res.text())
          .then(resp => {
            alert(resp);
            location.reload();
          })
          .catch(err => alert("Error: " + err));
        });
      });
    });
  </script>
</head>
<body>

  <!-- NAVBAR -->
  <nav>
    <div class="logo">
      <img src="imagen/sandia.png" alt="Logo">
      <h1>VIVA LA VIDA STORE</h1>
    </div>
    <ul>
      <li><a href="index.php">INICIO</a></li>
      <li><a href="catalogo.php" class="active">CATÁLOGO</a></li>
      <li><a href="servicio.php">SERVICIO</a></li>
      <li><a href="#">GALERIA</a></li>
    </ul>
  </nav>

  <!-- BOTÓN AGREGAR -->
  <div style="text-align:center;">
    <button type="button" class="add-btn" onclick="addRow()">+ Agregar Producto</button>
  </div>

  <!-- FORM PARA INSERTAR -->
  <form action="insertar.php" method="post" enctype="multipart/form-data">
    <table>
      <thead>
        <tr>
          <th>Producto</th>
          <th>Imagen</th>
          <th>Costo unitario</th>
          <th>Precio venta</th>
          <th>Cantidad</th>
          <th>Estado</th>
          <th>Total costo</th>
          <th>Total venta</th>
          <th>Ganancia</th>
          <th>Opciones</th>
        </tr>
      </thead>
      <tbody id="tablaProductos">
        <?php while($row = $res->fetch_assoc()):
          $totalCosto = (float)$row['costo'] * (int)$row['cantidad'];
          $totalVenta = (float)$row['precio'] * (int)$row['cantidad'];
          $ganancia   = $totalVenta - $totalCosto;
        ?>
          <tr data-id="<?= (int)$row['id'] ?>">
            <td><input type="text" class="nombre" value="<?= htmlspecialchars($row['nombre']) ?>" disabled></td>
            <td>
              <?php if(!empty($row['imagen'])): ?>
                <img src="uploads/<?= htmlspecialchars($row['imagen']) ?>" width="50">
              <?php else: ?>
                <span>Sin imagen</span>
              <?php endif; ?>
            </td>
            <td><input type="number" step="0.01" class="costo" value="<?= number_format((float)$row['costo'],2,'.','') ?>" disabled></td>
            <td><input type="number" step="0.01" class="precio" value="<?= number_format((float)$row['precio'],2,'.','') ?>" disabled></td>
            <td><input type="number" class="cantidad" value="<?= (int)$row['cantidad'] ?>" disabled></td>
            <td>
              <select class="estado" disabled>
                <option value="disponible" <?= ($row['estado']==='disponible'?'selected':'') ?>>Disponible</option>
                <option value="agotado" <?= ($row['estado']==='agotado'?'selected':'') ?>>Agotado</option>
              </select>
            </td>
            <td class="total-costo">$<?= number_format($totalCosto,2) ?></td>
            <td class="total-venta">$<?= number_format($totalVenta,2) ?></td>
            <td class="ganancia">$<?= number_format($ganancia,2) ?></td>
            <td>
              <button type="button" class="btn btn-edit">Editar</button>
              <button type="button" class="btn btn-save" style="display:none;">Guardar</button>
              <button type="button" class="btn btn-cancel" style="display:none;">Cancelar</button>
              <a class="btn btn-delete" href="eliminar.php?id=<?= (int)$row['id'] ?>">Eliminar</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <div style="text-align:center; margin:20px;">
      <button type="submit" class="add-btn">Guardar nuevos productos</button>
    </div>
  </form>

  <!-- PAGINACIÓN -->
  <div class="pagination">
    <?php if ($pagina > 1): ?>
      <a href="?pagina=<?= $pagina - 1 ?>">&laquo; Anterior</a>
    <?php endif; ?>
    <?php for ($i=1; $i <= $totalPaginas; $i++): ?>
      <a href="?pagina=<?= $i ?>" class="<?= ($i===$pagina?'active':'') ?>"><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($pagina < $totalPaginas): ?>
      <a href="?pagina=<?= $pagina + 1 ?>">Siguiente &raquo;</a>
    <?php endif; ?>
  </div>

  <footer>
    <p>© 2024 Viva La Vida</p>
  </footer>
</body>
</html>
