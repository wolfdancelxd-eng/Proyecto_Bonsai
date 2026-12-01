CREATE DATABASE IF NOT EXISTS bd_bonsai
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bd_bonsai;

CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categorias (id_categoria, nombre) VALUES
(1, 'Bonsáis'),
(2, 'Herramientas'),
(3, 'Semillas'),
(4, 'Plantas decorativas'),
(5, 'Maceteros');

CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    detalle TEXT,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(500) NOT NULL,
    etiqueta VARCHAR(50) DEFAULT '',
    stock INT NOT NULL DEFAULT 10,
    id_categoria INT NOT NULL,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO productos (nombre, detalle, precio, imagen, etiqueta, stock, id_categoria) VALUES
('Bonsái Japonés Clásico', 'Elegancia y armonía para interiores modernos.', 89.00, 'https://japondesdejapon.com/wp-content/uploads/2023/08/bonsai-cover-min-1.jpg?w=1020', 'Nuevo', 10, 1),
('Bonsái Ficus', 'Bonsái de fácil cuidado para cualquier espacio.', 95.00, 'https://static.wixstatic.com/media/nsplsh_6699f8f938d84ba694c0bce2a46e593a~mv2.jpg/v1/fill/w_1000,h_800,al_c,q_85,usm_0.66_1.00_0.01/nsplsh_6699f8f938d84ba694c0bce2a46e593a~mv2.jpg', 'Nuevo', 10, 1),
('Bonsái Junípero', 'Ideal para decoración y coleccionistas.', 90.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJ76aowDjnNkKDhoqxBbKx8AFanmZzlBBCFlIzqd7a25oPL-QRAlf3Rbvn&s=10', 'Nuevo', 10, 1),
('Bonsái Floral', 'Bonsái con floración decorativa.', 105.00, 'https://www.bonsaiempire.es/great-bonsai-album/flowering-bonsai-wolfgang.jpg', 'Nuevo', 10, 1),
('Bonsái Serissa', 'Bonsái con floración decorativa.', 89.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ2EpMNuf5eLormP3ansta7BU0XpuHwaX8JGkIbVWfRRA&s=10', 'Nuevo', 10, 1),
('Macetero Cerámico', 'Diseño moderno y resistente para cualquier ambiente.', 20.00, 'https://img4.dhresource.com/webp/m/0x0/f3/albu/bw/h/28/d473c87d-41fe-406f-9d5c-972340f9dabd.jpg', '', 10, 5),
('Macetero de terracota', 'maceteros artesanales con arcilla natural', 10.00, 'https://alfarerosdejuanatrigo.com/wp-content/uploads/2022/01/IMGP0337.jpg', '', 10, 5),
('Semillas Ornamentales', 'Ideal para crear jardines llenos de vida y color.', 25.00, 'https://media.plantamus.com/category/semillas-para-el-jardin-1024x1024.jpg?width=1200', 'Oferta', 10, 3),
('Suculenta Decorativa', 'Perfecta para oficinas y espacios pequeños.', 32.00, 'https://jardimdapini.pt/wp-content/uploads/2020/07/Suculentas-Jardimdapini.jpg', '', 10, 4),
('Planta de Interior', 'Frescura natural y elegante para tu hogar.', 70.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT6Dqv7HiAx3ODSw046Fe6xMO6GxHVBG05WGYB2_WqqkGd7ZKNyehO5Bkep&s=10', '', 10, 4),
('Kit de Jardinería', 'Todo lo necesario para cuidar tus plantas.', 55.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQsao4Ywh3Q2gzeDyKOIKw4W_g7SuqbTa39SX9jogtyIg&s=10', '', 10, 2),
('Cactus Mini', 'Decoración minimalista y fácil de cuidar.', 20.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRJ_Jq98I_DN1n1p8xyxUdtjbZWbKTTJ8FSC0RJ6XO5JBp714lrqugddlV5&s=10', '', 10, 4),
('Rosas Ornamentales', 'Colores vivos para llenar de alegría tu hogar.', 30.00, 'https://i.etsystatic.com/27120630/c/1024/1024/237/0/il/c568cc/7147080650/il_340x270.7147080650_kg3e.jpg', 'Popular', 10, 4),
('Ave del Paraíso', 'Planta tropical de gran belleza.', 65.00, 'https://www.hola.com/horizon/square/0a0e0d2a1358-ave-paraiso-t.jpg', 'Popular', 10, 4),
('Crassula Muscosa', 'Suculenta resistente y decorativa.', 40.00, 'https://www.potclay.com/cdn/shop/products/SUC37_Crassula_Muscosa_2.jpg?v=1662829077&width=1500', 'Popular', 10, 4),
('Geraneos', 'Flor exótica ideal para interiores.', 40.00, 'https://www.jardinarium.com/documentos/central/image_2022-05-06-12-02-50-6274f24a5822f_350.jpg', 'Popular', 10, 4),
('Echeveria Agoboides', 'Elegancia natural para decorar cualquier ambiente.', 40.00, 'https://plantshub.in/wp-content/uploads/2022/10/Echeveria-pioneer-e1662073492699-1000x675-1-jpg.webp', 'Popular', 10, 4),
('Anturio Rosa', 'Color delicado y excelente para interiores.', 40.00, 'https://img.magnific.com/foto-gratis/planta-anthurium-rojo-maceta-gris_53876-134279.jpg?semt=ais_hybrid&w=740&q=80', 'Popular', 10, 4),
('Semillas de girasol', 'Versión compacta para escritorios y oficinas.', 40.00, 'https://stscdn.rccnoticias.com.do/wp-content/uploads/2025/04/Everything-you-need-to-know-sunflower-seeds.webp', 'Popular', 10, 3),
('Macetas colgantes', 'Selección especial de alta calidad.', 40.00, 'https://i.pinimg.com/736x/9b/0c/ed/9b0ced793e664bfac1116cdd19b630e2.jpg', 'Popular', 10, 5),
('tijera electrica de Jardinería', 'tijera automatica con gatillo', 60.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSmWe9o_gRtzoSr_c-Bvxf0DPm_wA1fqONBRXsBjrEZWQ&s=10', 'Nuevo', 10, 2),
('Semillas de lavanda', 'Versión compacta para escritorios y oficinas.', 40.00, 'https://m.media-amazon.com/images/I/71an3D+MXPL._AC_UF1000,1000_QL80_.jpg', 'Popular', 10, 3);

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(120) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    direccion_envio VARCHAR(200) NOT NULL,
    UNIQUE (nombre_completo, correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    titular_tarjeta VARCHAR(120) NOT NULL,
    marca_tarjeta VARCHAR(30) NOT NULL,
    ultimos_4_digitos CHAR(4) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado VARCHAR(30) NOT NULL DEFAULT 'Pagado',
    id_cliente INT NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE detalle_pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    id_pedido INT NOT NULL,
    id_producto INT NOT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mensajes_contacto (
    id_mensaje INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    mensaje VARCHAR(500) NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nombre, correo) REFERENCES clientes(nombre_completo, correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;