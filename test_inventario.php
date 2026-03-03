<?php
// Activar mostrar errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔍 DEPURACIÓN DEL SISTEMA DE INVENTARIO</h1>";

// 1. Verificar archivos
echo "<h2>Paso 1: Verificando archivos necesarios</h2>";
$archivos = [
    '/classes/Database.php' => __DIR__ . '/classes/Database.php',
    '/classes/Inventario.php' => __DIR__ . '/classes/Inventario.php',
    '/admin/inventario/agregar.php' => __DIR__ . '/admin/inventario/agregar.php',
    '/admin/inventario/index.php' => __DIR__ . '/admin/inventario/index.php',
    '/uploads/productos/' => __DIR__ . '/uploads/productos/'
];

foreach($archivos as $nombre => $ruta) {
    if(file_exists($ruta)) {
        echo "✅ <strong>$nombre</strong> - OK<br>";
    } else {
        echo "❌ <strong>$nombre</strong> - NO EXISTE<br>";
    }
}

// 2. Verificar conexión a BD
echo "<h2>Paso 2: Verificando conexión a Base de Datos</h2>";
try {
    require_once __DIR__ . '/classes/Database.php';
    $db = new Database();
    $conn = $db->getConnection();
    echo "✅ Conexión a BD exitosa<br>";
} catch(Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
}

// 3. Verificar tabla productos_inventario
echo "<h2>Paso 3: Verificando tabla productos_inventario</h2>";
try {
    $query = "SHOW TABLES LIKE 'productos_inventario'";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    if($stmt->rowCount() > 0) {
        echo "✅ La tabla 'productos_inventario' existe<br>";
        
        // Mostrar estructura
        $query = "DESCRIBE productos_inventario";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $columnas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>Columnas de la tabla:</h3>";
        echo "<ul>";
        foreach($columnas as $col) {
            echo "<li><strong>" . $col['Field'] . "</strong> - " . $col['Type'] . "</li>";
        }
        echo "</ul>";
    } else {
        echo "❌ La tabla 'productos_inventario' NO existe<br>";
    }
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 4. Verificar clase Inventario
echo "<h2>Paso 4: Verificando clase Inventario</h2>";
try {
    require_once __DIR__ . '/classes/Inventario.php';
    $inventario = new Inventario();
    echo "✅ Clase Inventario cargada correctamente<br>";
    
    // Verificar métodos
    $metodos = ['getProductos', 'getCategorias', 'crearProducto'];
    foreach($metodos as $metodo) {
        if(method_exists($inventario, $metodo)) {
            echo "✅ Método '$metodo' existe<br>";
        } else {
            echo "❌ Método '$metodo' NO existe<br>";
        }
    }
    
    // Probar getCategorias
    $categorias = $inventario->getCategorias();
    if(!empty($categorias)) {
        echo "✅ getCategorias() devuelve " . count($categorias) . " categorías<br>";
    } else {
        echo "⚠️ getCategorias() devuelve array vacío<br>";
    }
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 5. Verificar permisos de carpeta uploads
echo "<h2>Paso 5: Verificando carpeta de uploads</h2>";
$upload_dir = __DIR__ . '/uploads/productos/';
if(file_exists($upload_dir)) {
    echo "✅ Carpeta existe: $upload_dir<br>";
    
    if(is_writable($upload_dir)) {
        echo "✅ La carpeta tiene permisos de escritura<br>";
    } else {
        echo "❌ La carpeta NO tiene permisos de escritura<br>";
        echo "Ejecuta: chmod 777 " . $upload_dir . "<br>";
    }
} else {
    echo "❌ Carpeta NO existe. Creando...<br>";
    if(mkdir($upload_dir, 0777, true)) {
        echo "✅ Carpeta creada exitosamente<br>";
    } else {
        echo "❌ Error al crear la carpeta<br>";
    }
}

// 6. Probar inserción directa (sin clase)
echo "<h2>Paso 6: Prueba de inserción directa</h2>";
try {
    $codigo = 'TEST-' . rand(1000, 9999);
    $query = "INSERT INTO productos_inventario (codigo, nombre, categoria_id, precio_compra, precio_venta, stock_actual) 
              VALUES (:codigo, 'Producto de Prueba', 1, 10.00, 25.00, 5)";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':codigo', $codigo);
    
    if($stmt->execute()) {
        $id = $conn->lastInsertId();
        echo "✅ Inserción directa exitosa. ID: $id<br>";
        
        // Limpiar el producto de prueba
        $conn->prepare("DELETE FROM productos_inventario WHERE id = ?")->execute([$id]);
    } else {
        echo "❌ Error en inserción directa<br>";
    }
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<h2>✅ DEPURACIÓN COMPLETADA</h2>";
echo "<p><a href='/spa/admin/inventario/agregar.php'>Ir a Agregar Producto</a></p>";
?>