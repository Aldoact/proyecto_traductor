CREATE TABLE IF NOT EXISTS diccionario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    palabra_nahuatl VARCHAR(150) NOT NULL,
    traduccion_espanol VARCHAR(255) NOT NULL,
    descripcion TEXT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    creado_por INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_palabra_nahuatl (palabra_nahuatl),
    INDEX idx_activo (activo),
    CONSTRAINT fk_diccionario_usuario
        FOREIGN KEY (creado_por)
        REFERENCES usuarios(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;