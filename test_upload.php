<?php
echo "<h2>🔍 Prueba de Subida de Archivos</h2>";

$upload_dir = __DIR__ . '/uploads/productos/';

echo "<h3>1. Verificando directorio:</h3>";
if(file_exists($upload_dir)) {
    echo "✅ Directorio existe: $upload_dir<br>";
    
    if(is_writable($upload_dir)) {
        echo "✅ Directorio tiene permisos de escritura<br>";
    } else {
        echo "❌ Directorio NO tiene permisos de escritura<br>";
    }
} else {
    echo "❌ Directorio NO existe. Creando...<br>";
    if(mkdir($upload_dir, 0777, true)) {
        echo "✅ Directorio creado correctamente<br>";
    } else {
        echo "❌ Error al crear directorio<br>";
    }
}

echo "<h3>2. Permisos actuales:</h3>";
echo "Permisos: " . substr(sprintf('%o', fileperms($upload_dir)), -4) . "<br>";

echo "<h3>3. Configuración PHP:</h3>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "<br>";

echo "<h3>4. Formulario de prueba:</h3>";
?>
<form method="POST" enctype="multipart/form-data" action="test_upload_process.php">
    <input type="file" name="test_image" accept="image/*">
    <button type="submit">Probar Subida</button>
</form>