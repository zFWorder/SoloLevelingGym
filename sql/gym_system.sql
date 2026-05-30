CREATE TABLE usuarios(
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100),
apellido VARCHAR(100),
documento VARCHAR(30),
correo VARCHAR(100) UNIQUE,
telefono VARCHAR(20),
password VARCHAR(255),
rol ENUM('admin','usuario') DEFAULT 'usuario',
estado_pago ENUM('pagado','pendiente') DEFAULT 'pendiente',

membresia VARCHAR(50),

mensualidad DECIMAL(10,2) DEFAULT 0,

fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rutinas(
id INT AUTO_INCREMENT PRIMARY KEY,
usuario_id INT,
nombre_rutina VARCHAR(100),
descripcion TEXT,
fecha DATE,
hora TIME,
FOREIGN KEY(usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
INSERT INTO
usuarios(nombre,apellido,documento,correo,telefono,password,rol,estado_pago,mensualidad)
VALUES(
'Admin',
'Principal',
'0000',
'admin@gym.com',
'000000',
'$2y$10$7i9zN8NfNwZBMQzM5n9Q8eW8fghuH9m6rFvZJjWm7nF4V8QjJr7fO',
'admin',
'pagado',
0
);
