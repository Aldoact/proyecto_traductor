<?php
declare(strict_types=1);
require_once __DIR__.'/../config/database.php';
$pdo=getPDO();
$pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, usuario VARCHAR(50) NOT NULL UNIQUE,
 nombre VARCHAR(120) NOT NULL,email VARCHAR(160) DEFAULT NULL,password_hash VARCHAR(255) NOT NULL,
 rol ENUM('ADMIN_SISTEMA','ADMIN_SERVICIOS','CLIENTE') NOT NULL DEFAULT 'CLIENTE',
 activo TINYINT(1) NOT NULL DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)");
$accounts=[
 ['admin','Administrador del Sistema','admin@traductor.local','Admin1234','ADMIN_SISTEMA'],
 ['adminservicios','Administrador de Contenido','servicios@traductor.local','Servicio1234','ADMIN_SERVICIOS'],
 ['usuario','Usuario de Prueba','usuario@traductor.local','Usuario1234','CLIENTE']
];
$stmt=$pdo->prepare("INSERT INTO usuarios(usuario,nombre,email,password_hash,rol,activo) VALUES(?,?,?,?,?,1) ON DUPLICATE KEY UPDATE nombre=VALUES(nombre),email=VALUES(email),password_hash=VALUES(password_hash),rol=VALUES(rol),activo=1");
foreach($accounts as $a){$stmt->execute([$a[0],$a[1],$a[2],password_hash($a[3],PASSWORD_DEFAULT),$a[4]]);}
echo "Cuentas demo creadas/actualizadas.\n";
