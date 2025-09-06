<?php
include "db.php";

// Obtener búsqueda y filtro
$busqueda = $_GET['busqueda'] ?? "";
$filtro   = $_GET['filtro'] ?? "";
$pagina   = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
$porPagina = 30;
$offset = ($pagina - 1) * $porPagina;

// Construcción de consulta SQL base
$sqlBase = "FROM productos WHERE 1=1";

if ($busqueda != "") {
    $sqlBase .= " AND (nombre LIKE '%$busqueda%' OR precio LIKE '%$busqueda%')";
}

if ($filtro == "disponible") {
    $sqlBase .= " AND estado='disponible'";
} elseif ($filtro == "agotado") {
    $sqlBase .= " AND estado='agotado'";
}

// Contar total de registros para paginación
$totalQuery = $conn->query("SELECT COUNT(*) AS total $sqlBase");
$totalRow = $totalQuery->fetch_assoc();
$totalProductos = $totalRow['total'];
$totalPaginas = ceil($totalProductos / $porPagina);

// Obtener productos de la página actual
$sql = "SELECT * $sqlBase ORDER BY id DESC LIMIT $offset, $porPagina";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Viva La Vida Store</title>
  <link rel="stylesheet" href="styleindex.css">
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
      <li><a href="index.php" class="active">INICIO</a></li>
      <li><a href="catalogo.php">CATALOGO</a></li>
      <li><a href="servicio.php">SERVICIO</a></li>
      <li><a href="galeria.php">GALERIA</a></li>
    </ul>
  </nav>

  <!-- ===== BUSCADOR ===== -->
  <form method="GET" action="index.php" class="buscador">
      <input type="text" name="busqueda" placeholder="Buscar por nombre o precio" value="<?php echo htmlspecialchars($busqueda); ?>">
      <button type="submit">🔍</button>
  </form>

  <!-- ===== CARRUSEL ===== -->
  <div class="carousel">
    <div class="carousel-container">
      <div class="slide"><img src="imagen/vivalavida.jpg" alt="banner1"></div>
      <div class="slide"><img src="imagen/kpop.jpg" alt="banner2"></div>
      <div class="slide"><img src="imagen/BT21.jpg" alt="banner3"></div>
    </div>
    <button class="prev">&#10094;</button>
    <button class="next">&#10095;</button>
  </div>

  <!-- ===== TABS FILTRO ===== -->
  <div class="tabs">
    <a href="index.php?filtro=disponible" class="tab verde <?php echo ($filtro=='disponible')?'active':''; ?>">Disponibles</a>
    <a href="index.php?filtro=agotado" class="tab rojo <?php echo ($filtro=='agotado')?'active':''; ?>">Agotados</a>
    <a href="index.php" class="tab" style="background:#f34e86; <?php echo ($filtro=='')?'transform:scale(1.1);box-shadow:0 4px 8px rgba(0,0,0,0.2);':''; ?>">Todos</a>
  </div>

  <!-- ===== PRODUCTOS ===== -->
  <section class="productos">
    <h2>Productos</h2>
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
        echo "<p>No hay productos que coincidan con la búsqueda.</p>";
      }
      ?>
    </div>
  </section>

  <!-- ===== PAGINACIÓN ===== -->
  <?php if ($totalPaginas > 1): ?>
  <div class="tabs" style="margin:40px 0;">
    <?php if ($pagina > 1): ?>
      <a class="tab" style="background:#666;" href="index.php?pagina=<?php echo $pagina-1; ?>&busqueda=<?php echo urlencode($busqueda); ?>&filtro=<?php echo urlencode($filtro); ?>">⟵ Anterior</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
      <a class="tab <?php echo ($i == $pagina) ? 'active' : ''; ?>" style="background:#f34e86;" href="index.php?pagina=<?php echo $i; ?>&busqueda=<?php echo urlencode($busqueda); ?>&filtro=<?php echo urlencode($filtro); ?>">
        <?php echo $i; ?>
      </a>
    <?php endfor; ?>

    <?php if ($pagina < $totalPaginas): ?>
      <a class="tab" style="background:#666;" href="index.php?pagina=<?php echo $pagina+1; ?>&busqueda=<?php echo urlencode($busqueda); ?>&filtro=<?php echo urlencode($filtro); ?>">Siguiente ⟶</a>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <!-- ===== FOOTER ===== -->
  <footer>
    <p>© 2024 Viva La Vida</p>
    <div class="social">
      <a href="#"><img src="imagen/instagram.png" alt="Instagram"></a>
      <a href="#"><img src="imagen/facebook.png" alt="Facebook"></a>
    </div>
  </footer>

  <!-- ===== SCRIPT CARRUSEL ===== -->
  <script>
    const carousel = document.querySelector('.carousel-container');
    const slides = document.querySelectorAll('.slide');
    const prev = document.querySelector('.prev');
    const next = document.querySelector('.next');
    let index = 0;

    function showSlide(i) {
      if (i >= slides.length) index = 0;
      if (i < 0) index = slides.length - 1;
      carousel.style.transform = `translateX(${-index * 100}%)`;
    }

    next.addEventListener('click', () => {
      index++;
      showSlide(index);
    });

    prev.addEventListener('click', () => {
      index--;
      showSlide(index);
    });

    // autoplay
    setInterval(() => {
      index++;
      showSlide(index);
    }, 4000);
  </script>

</body>
</html>
