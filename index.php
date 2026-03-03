<?php
require_once 'includes/config.php';
require_once 'classes/producto.php';
require_once 'classes/imagen.php';

$producto = new Producto();
$imagen = new Imagen();

$logo = $imagen->getImagenPrincipal('logo', 1);
if(!$logo) {
    $logo = ['ruta' => '/uploads/general/placeholder.jpg'];
}

$categorias = [
    ['id' => 1, 'nombre' => 'Bisutería', 'imagen' => '/uploads/categorias/bisuteria.jpg'],
    ['id' => 2, 'nombre' => 'Ropa', 'imagen' => '/uploads/categorias/ropa.jpg'],
    ['id' => 3, 'nombre' => 'Zapatos', 'imagen' => '/uploads/categorias/zapatos.jpg'],
    ['id' => 4, 'nombre' => 'Accesorios', 'imagen' => '/uploads/categorias/accesorios.jpg']
];

$productos_nuevos = $producto->getAll(null, false, 4);
$productos_destacados = $producto->getAll(null, true, 8);

include 'includes/header.php';
?>

<!-- Hero Section con imagen local -->
<section class="hero" id="inicio">
    <div class="hero-content">
        <h2>Belleza & Estilo</h2>
        <p>Tu destino de belleza integral</p>
        <button class="btn-primary" onclick="document.getElementById('productos').scrollIntoView({behavior: 'smooth'})">
            Descubrir Colección
        </button>
    </div>
</section>

<!-- Categorías con imágenes locales -->
<section class="section" id="categorias">
    <h2 class="section-title">Categorías</h2>
    <div class="grid-4">
        <?php foreach($categorias as $cat): ?>
        <div class="category-card" onclick="filtrarPorCategoria('<?php echo $cat['nombre']; ?>')">
            <img src="<?php echo $cat['imagen']; ?>" alt="<?php echo $cat['nombre']; ?>">
            <h3><?php echo $cat['nombre']; ?></h3>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Productos Nuevos con imágenes locales -->
<section class="section" id="productos-nuevos">
    <h2 class="section-title">Novedades</h2>
    <div class="grid-4" id="nuevos-container">
        <?php foreach($productos_nuevos as $prod): ?>
        <div class="product-card" data-id="<?php echo $prod['id']; ?>">
            <div class="product-img">
                <?php if($prod['imagen_principal']): ?>
                <img src="<?php echo $prod['imagen_principal']['ruta']; ?>" alt="<?php echo $prod['nombre']; ?>">
                <?php else: ?>
                <img src="/uploads/general/placeholder.jpg" alt="Sin imagen">
                <?php endif; ?>
                <span class="product-tag">Nuevo</span>
            </div>
            <div class="product-info">
                <h3><?php echo $prod['nombre']; ?></h3>
                <p class="product-price">$<?php echo number_format($prod['precio_venta'], 2); ?></p>
                <button class="btn-add" onclick="agregarAlCarrito(<?php echo $prod['id']; ?>)">
                    Añadir
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Productos Destacados -->
<section class="section" id="productos">
    <h2 class="section-title">Productos Destacados</h2>
    <div class="productos-filtros">
        <button class="filtro-btn active" onclick="filtrarPorCategoria('')">Todos</button>
        <button class="filtro-btn" onclick="filtrarPorCategoria('Bisutería')">Bisutería</button>
        <button class="filtro-btn" onclick="filtrarPorCategoria('Ropa')">Ropa</button>
        <button class="filtro-btn" onclick="filtrarPorCategoria('Zapatos')">Zapatos</button>
        <button class="filtro-btn" onclick="filtrarPorCategoria('Suministros')">Suministros</button>
    </div>
    <div class="grid-4" id="productos-container">
        <?php foreach($productos_destacados as $prod): ?>
        <div class="product-card" data-id="<?php echo $prod['id']; ?>">
            <div class="product-img">
                <?php if($prod['imagen_principal']): ?>
                <img src="<?php echo $prod['imagen_principal']['ruta']; ?>" alt="<?php echo $prod['nombre']; ?>">
                <?php else: ?>
                <img src="/uploads/general/placeholder.jpg" alt="Sin imagen">
                <?php endif; ?>
            </div>
            <div class="product-info">
                <h3><?php echo $prod['nombre']; ?></h3>
                <p class="product-price">$<?php echo number_format($prod['precio_venta'], 2); ?></p>
                <button class="btn-add" onclick="agregarAlCarrito(<?php echo $prod['id']; ?>)">
                    Añadir
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<script src="js/productos.js"></script>
<?php include 'includes/footer.php'; ?>