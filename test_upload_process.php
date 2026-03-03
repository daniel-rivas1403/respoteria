<?php
echo "<h2>Resultado de la prueba</h2>";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_FILES['test_image'])) {
        $file = $_FILES['test_image'];
        
        echo "<h3>Información del archivo:</h3>";
        echo "<pre>";
        print_r($file);
        echo "</pre>";
        
        if($file['error'] == 0) {
            $upload_dir = __DIR__ . '/uploads/productos/';
            $filename = uniqid() . '_' . $file['name'];
            $destination = $upload_dir . $filename;
            
            if(move_uploaded_file($file['tmp_name'], $destination)) {
                echo "✅ Archivo subido correctamente a: $destination<br>";
                echo "<img src='/spa/uploads/productos/$filename' width='200'>";
            } else {
                echo "❌ Error al mover el archivo<br>";
            }
        } else {
            echo "❌ Error en la subida: " . $file['error'] . "<br>";
        }
    }
}

echo '<p><a href="test_upload.php">← Volver</a></p>';
?>