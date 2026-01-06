CREATE DATABASE IF NOT EXISTS hotel_reservas
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE hotel_reservas;

CREATE TABLE tipos_habitacion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE habitaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(10) NOT NULL UNIQUE,
    id_tipo_habitacion INT NOT NULL,
    estado ENUM('disponible','ocupada','mantenimiento') DEFAULT 'disponible',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tipo_habitacion)
        REFERENCES tipos_habitacion(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    email VARCHAR(120) UNIQUE,
    telefono VARCHAR(20),
    documento VARCHAR(50),
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_habitacion INT NOT NULL,
    fecha_entrada DATE NOT NULL,
    fecha_salida DATE NOT NULL,
    estado ENUM('pendiente','confirmada','cancelada','finalizada') DEFAULT 'pendiente',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente)
        REFERENCES clientes(id)
        ON DELETE CASCADE,
    FOREIGN KEY (id_habitacion)
        REFERENCES habitaciones(id)
        ON DELETE RESTRICT
);

CREATE TABLE pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    metodo ENUM('efectivo','tarjeta_credito','tarjeta_debito','transferencia'),
    pagado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_reserva)
        REFERENCES reservas(id)
        ON DELETE CASCADE
);

/*Creacion de un usuario*/
CREATE USER 'usuario_hotel'@'localhost' IDENTIFIED BY '12345';
GRANT ALL PRIVILEGES ON hotel_reservas.* TO 'usuario_hotel'@'localhost';
FLUSH PRIVILEGES;