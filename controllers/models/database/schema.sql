-- ============================================================
-- Sistema de Turismo: Ébejico & Cañasgordas
-- Base de Datos
-- ============================================================

CREATE DATABASE IF NOT EXISTS turismo_mes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE turismo_mes;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') DEFAULT 'usuario',
    activo TINYINT(1) DEFAULT 1,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de municipios
CREATE TABLE IF NOT EXISTS municipios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255)
);

-- Tabla de aves
CREATE TABLE IF NOT EXISTS aves (
    id INT PRIMARY KEY AUTO_INCREMENT,
    municipio_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    nombre_cientifico VARCHAR(150),
    descripcion TEXT,
    habitat VARCHAR(255),
    imagen VARCHAR(255),
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (municipio_id) REFERENCES municipios(id)
);

-- Tabla de hoteles
CREATE TABLE IF NOT EXISTS hoteles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    municipio_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    direccion VARCHAR(255),
    telefono VARCHAR(50),
    precio_desde DECIMAL(10,2),
    imagen VARCHAR(255),
    calificacion DECIMAL(2,1) DEFAULT 4.0,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (municipio_id) REFERENCES municipios(id)
);

-- Tabla de restaurantes
CREATE TABLE IF NOT EXISTS restaurantes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    municipio_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    tipo_cocina VARCHAR(100),
    direccion VARCHAR(255),
    telefono VARCHAR(50),
    imagen VARCHAR(255),
    calificacion DECIMAL(2,1) DEFAULT 4.0,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (municipio_id) REFERENCES municipios(id)
);

-- Tabla de rutas
CREATE TABLE IF NOT EXISTS rutas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    municipio_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    dificultad ENUM('facil','moderado','dificil') DEFAULT 'moderado',
    duracion VARCHAR(100),
    distancia VARCHAR(100),
    imagen VARCHAR(255),
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (municipio_id) REFERENCES municipios(id)
);

-- Tabla de experiencias
CREATE TABLE IF NOT EXISTS experiencias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    municipio_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    tipo VARCHAR(100),
    duracion VARCHAR(100),
    precio DECIMAL(10,2),
    imagen VARCHAR(255),
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (municipio_id) REFERENCES municipios(id)
);

-- Tabla de sugerencias
CREATE TABLE IF NOT EXISTS sugerencias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT DEFAULT NULL,
    nombre VARCHAR(100),
    email VARCHAR(150),
    tipo ENUM('ave','hotel','restaurante','ruta','experiencia','otro') DEFAULT 'otro',
    municipio_id INT DEFAULT NULL,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT,
    estado ENUM('pendiente','revisado','aprobado','rechazado') DEFAULT 'pendiente',
    respuesta TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (municipio_id) REFERENCES municipios(id) ON DELETE SET NULL
);

-- ============================================================
-- DATOS INICIALES
-- ============================================================

-- Admin por defecto (password: Admin123!)
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@turismomes.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Municipios
INSERT INTO municipios (nombre, descripcion, imagen) VALUES
('Ébejico', 'Municipio del occidente antioqueño, conocido por su riqueza natural, avifauna diversa y paisajes montañosos de la cordillera occidental. Un destino ideal para el ecoturismo y el avistamiento de aves.', 'ebejico.jpg'),
('Cañasgordas', 'Municipio antioqueño ubicado en la subregión occidente, famoso por su biodiversidad, cultura campesina y los hermosos paisajes que ofrece a los visitantes que buscan conectarse con la naturaleza.', 'canasgordas.jpg');

-- Aves - Ébejico
INSERT INTO aves (municipio_id, nombre, nombre_cientifico, descripcion, habitat, imagen) VALUES
(1, 'Tangara Multicolor', 'Chlorochrysa nitidissima', 'Una de las aves más coloridas de Colombia, endémica de las laderas del Pacífico. Sus plumas presentan una combinación de verde, azul y amarillo vibrante.', 'Bosques húmedos montanos entre 1200-1900 msnm', 'ave_tangara.jpg'),
(1, 'Colibrí Pico de Espada', 'Ensifera ensifera', 'El colibrí con el pico más largo en relación a su cuerpo en el mundo. Especialista en flores de corola larga como las heliconias.', 'Bordes de bosque y jardines entre 1500-2500 msnm', 'ave_colibri.jpg'),
(1, 'Tucán Pico Iris', 'Ramphastos sulfuratus', 'Ave icónica de los bosques tropicales con su llamativo pico multicolor. Se alimenta principalmente de frutas y pequeños insectos.', 'Bosques tropicales y subtropicales húmedos', 'ave_tucan.jpg'),
(1, 'Quetzal Dorado', 'Pharomachrus auriceps', 'Majestuosa ave con plumaje verde iridiscente y cola larga. Símbolo de libertad y naturaleza en los Andes.', 'Bosques nublados entre 1500-3000 msnm', 'ave_quetzal.jpg');

-- Aves - Cañasgordas
INSERT INTO aves (municipio_id, nombre, nombre_cientifico, descripcion, habitat, imagen) VALUES
(2, 'Loro de Palo', 'Pionus chalcopterus', 'Loro de tamaño mediano con plumaje verde y manchas bronce en las alas. Vive en grupos y es muy ruidoso al atardecer.', 'Bosques y bordes de bosque entre 1000-2200 msnm', 'ave_loro.jpg'),
(2, 'Águila Crestada', 'Morphnus guianensis', 'Una de las águilas más grandes de América. Cazadora de primates y reptiles en los bosques densos.', 'Bosques húmedos tropicales y subtropicales', 'ave_aguila.jpg'),
(2, 'Momotus Momota', 'Momotus momota', 'El barranquero coronado, conocido por su distintiva cola con raquetas terminales. Ave del año en Colombia 2018.', 'Bordes de bosque, jardines y cafetales', 'ave_barranquero.jpg'),
(2, 'Carpintero Habado', 'Melanerpes rubricapillus', 'Carpintero pequeño con la cabeza roja brillante y diseños blancos y negros en el cuerpo. Muy activo y ruidoso.', 'Áreas abiertas, jardines y bordes de bosque', 'ave_carpintero.jpg');

-- Hoteles - Ébejico
INSERT INTO hoteles (municipio_id, nombre, descripcion, direccion, telefono, precio_desde, imagen, calificacion) VALUES
(1, 'Finca Hotel Los Colibríes', 'Hermosa finca campestre rodeada de naturaleza, con cabañas privadas, piscina natural y senderos para avistamiento de aves. Desayuno incluido.', 'Vereda El Cedro, Ébejico', '604-8521369', 120000, 'hotel_colibries.jpg', 4.8),
(1, 'Posada Nativa El Robledal', 'Posada familiar en el corazón del municipio con habitaciones amplias y decoración artesanal. Cocina típica antioqueña.', 'Calle Principal #5-23, Ébejico', '604-8521470', 80000, 'hotel_robledal.jpg', 4.5),
(1, 'Eco Hotel Cielo Verde', 'Hotel ecológico con paneles solares y huerta orgánica. Experiencia sostenible en armonía con el bosque. Ideal para familias.', 'Km 3 vía Ébejico-Heliconia', '3148523698', 95000, 'hotel_cieloverde.jpg', 4.7);

-- Hoteles - Cañasgordas
INSERT INTO hoteles (municipio_id, nombre, descripcion, direccion, telefono, precio_desde, imagen, calificacion) VALUES
(2, 'Hotel Las Bromelias', 'Hotel boutique en el centro de Cañasgordas con vistas panorámicas al valle. Habitaciones temáticas de aves y naturaleza.', 'Carrera 6 #8-15, Cañasgordas', '604-8531200', 110000, 'hotel_bromelias.jpg', 4.6),
(2, 'Cabaña del Río Tonusco', 'Cabañas junto al río Tonusco, perfectas para el descanso y la pesca deportiva. Con fogón, hamacas y senderos naturales.', 'Vereda La María, Cañasgordas', '3208541236', 75000, 'hotel_tonusco.jpg', 4.4),
(2, 'Hacienda El Cafetal', 'Hacienda cafetera del siglo XIX restaurada como hotel patrimonial. Recorridos por los cafetales y proceso del café incluidos.', 'Vereda Quebradona, Cañasgordas', '3158962547', 130000, 'hotel_cafetal.jpg', 4.9);

-- Restaurantes - Ébejico
INSERT INTO restaurantes (municipio_id, nombre, descripcion, tipo_cocina, direccion, telefono, imagen, calificacion) VALUES
(1, 'Sabores del Monte', 'Restaurante campestre especializado en cocina antioqueña tradicional. Bandeja paisa, sancocho de gallina criolla y trucha del río en un ambiente natural único.', 'Antioqueña tradicional', 'Parque Principal, Ébejico', '604-8521580', 'rest_monte.jpg', 4.9),
(1, 'La Terraza del Bosque', 'Vista panorámica espectacular con cocina fusión que mezcla ingredientes locales con técnicas modernas. Menú degustación disponible.', 'Fusión colombiana', 'Vía Ébejico, Km 2', '3004521369', 'rest_terraza.jpg', 4.6),
(1, 'Fritanga Doña Carmen', 'El lugar más auténtico del pueblo para disfrutar fritangas, empanadas y arepas de chócolo recién hechas. Atención familiar y precios populares.', 'Comida típica', 'Calle 5 #3-12, Ébejico', '3158523001', 'rest_carmen.jpg', 4.7);

-- Restaurantes - Cañasgordas
INSERT INTO restaurantes (municipio_id, nombre, descripcion, tipo_cocina, direccion, telefono, imagen, calificacion) VALUES
(2, 'El Rincón del Tonusco', 'Especialidad en pescados frescos del río Tonusco. Mojarra frita, trucha al ajillo y patacones con hogao. Ambiente ribereño y acogedor.', 'Mariscos y río', 'Orillas del Río Tonusco, Cañasgordas', '604-8531450', 'rest_tonusco.jpg', 4.8),
(2, 'Cafetería Cañasgordas', 'El corazón gastronómico del municipio. Desayunos campesinos, almuerzos ejecutivos y onces con buñuelos y chocolate caliente.', 'Antioqueña', 'Parque Principal, Cañasgordas', '604-8531300', 'rest_cafeteria.jpg', 4.5),
(2, 'Asadero El Rancho', 'El mejor asado del occidente antioqueño. Cortes especiales a las brasas, chorizos artesanales y acompañamientos de la huerta propia.', 'Parrilla y asados', 'Carrera 5 #12-40, Cañasgordas', '3142587963', 'rest_rancho.jpg', 4.7);

-- Rutas - Ébejico
INSERT INTO rutas (municipio_id, nombre, descripcion, dificultad, duracion, distancia, imagen) VALUES
(1, 'Sendero del Avistador', 'Ruta especializada en avistamiento de aves por los bosques nublados de Ébejico. Se pueden observar más de 80 especies de aves endémicas y migratorias.', 'facil', '3-4 horas', '5 km', 'ruta_avistador.jpg'),
(1, 'Cascadas de San Jerónimo', 'Caminata hacia las hermosas cascadas del cañón de San Jerónimo. Incluye baño natural y picnic en zona verde. Apta para familias.', 'moderado', '5-6 horas', '8 km', 'ruta_cascadas.jpg'),
(1, 'Travesía al Alto del Buey', 'Ruta de alta montaña hasta el Alto del Buey con vistas panorámicas del Valle de Aburrá y el occidente antioqueño. Para excursionistas con experiencia.', 'dificil', '8-10 horas', '15 km', 'ruta_altobuey.jpg');

-- Rutas - Cañasgordas
INSERT INTO rutas (municipio_id, nombre, descripcion, dificultad, duracion, distancia, imagen) VALUES
(2, 'Riberas del Tonusco', 'Recorrido por las orillas del río Tonusco entre vegetación nativa. Ideal para fotografía de naturaleza, pesca deportiva y baño en pozos naturales.', 'facil', '2-3 horas', '4 km', 'ruta_tonusco.jpg'),
(2, 'Circuito Cafetero', 'Ruta cultural por haciendas cafeteras del municipio. Aprenda el proceso del café de la semilla a la taza mientras disfruta los paisajes.', 'facil', '4 horas', '6 km', 'ruta_cafetero.jpg'),
(2, 'Cima del Paramillo', 'Exigente ascenso hacia las estribaciones del Nudo del Paramillo. Flora de páramo, orquídeas silvestres y fauna única de alta montaña.', 'dificil', '10-12 horas', '20 km', 'ruta_paramillo.jpg');

-- Experiencias - Ébejico
INSERT INTO experiencias (municipio_id, nombre, descripcion, tipo, duracion, precio, imagen) VALUES
(1, 'Tour de Avistamiento Nocturno', 'Salida nocturna guiada para observar aves rapaces y lechuzas. Incluye kit de binoculares, guía experto ornitólogo y refrigerio.', 'Ecoturismo', '4 horas', 85000, 'exp_nocturno.jpg'),
(1, 'Taller de Fotografía de Naturaleza', 'Aprenda a fotografiar aves y flora tropical con instructores profesionales. Incluye recorrido por senderos, edición básica y fotos impresas.', 'Cultura y Arte', '6 horas', 120000, 'exp_fotografia.jpg'),
(1, 'Kayak en Embalse Tonusco', 'Travesía en kayak por el embalse con guía certificado. Observe aves acuáticas y disfrute de los reflejos del bosque en el agua.', 'Aventura', '3 horas', 65000, 'exp_kayak.jpg');

-- Experiencias - Cañasgordas
INSERT INTO experiencias (municipio_id, nombre, descripcion, tipo, duracion, precio, imagen) VALUES
(2, 'Proceso del Café Artesanal', 'Viva la experiencia completa del café: cosecha, despulpado, fermentación, secado y tostado artesanal. Incluye cata guiada y bolsa de café de regalo.', 'Agroturismo', '5 horas', 90000, 'exp_cafe.jpg'),
(2, 'Pesca Deportiva en el Tonusco', 'Jornada de pesca deportiva en el río Tonusco con guía local. Incluye equipo, instrucción y preparación del pescado para almuerzo.', 'Aventura', '4 horas', 75000, 'exp_pesca.jpg'),
(2, 'Noche de Leyendas y Fogón', 'Experiencia cultural alrededor del fogón campesino con cuenteros locales. Leyendas del occidente antioqueño, cocina típica y música de cuerdas.', 'Cultura', '3 horas', 55000, 'exp_leyendas.jpg');
