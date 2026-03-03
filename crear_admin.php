<?php
require_once __DIR__ . '/classes/Database.php';

$db = new Database();
$conn = $db->getConnection();

// Crear tabla de admins si no existe
$sql = "CREATE TABLE IF NOT EXISTS usuarios_admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('superadmin', 'admin', 'editor') DEFAULT 'admin',
    avatar VARCHAR(255),
    ultimo_acceso DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$conn->exec($sql);
echo "✅ Tabla usuarios_admin creada/verificada\n";

// Insertar admin por defecto (si no existe)
$check = $conn->query("SELECT * FROM usuarios_admin WHERE email = 'admin@bellezaestilo.com'");
if($check->rowCount() == 0) {
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios_admin (nombre, email, password, rol) VALUES 
            ('Administrador', 'admin@bellezaestilo.com', '$password', 'superadmin')";
    $conn->exec($sql);
    echo "✅ Usuario admin creado: admin@bellezaestilo.com / admin123\n";
} else {
    echo "✅ El usuario admin ya existe\n";
}

echo "\n=== CREDENCIALES DE ACCESO ===\n";
echo "Email: admin@bellezaestilo.com\n";
echo "Contraseña: admin123\n";
echo "==============================\n";
?>