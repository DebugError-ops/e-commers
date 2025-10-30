-- =========================
-- 1. Table Users
-- =========================
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
);

-- =========================
-- 2. Table Products
-- =========================
CREATE TABLE products (
    id_product INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image_url VARCHAR(255)
);

-- =========================
-- 3. Table Carts
-- =========================
CREATE TABLE carts (
    id_cart INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_product INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE CASCADE
);

-- =========================
-- 4. Table Orders
-- =========================
CREATE TABLE orders (
    id_order INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    total_price DECIMAL(12,2) NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- =========================
-- 5. Table Order Items
-- =========================
CREATE TABLE order_items (
    id_order_item INT AUTO_INCREMENT PRIMARY KEY,
    id_order INT NOT NULL,
    id_product INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_order) REFERENCES orders(id_order) ON DELETE CASCADE,
    FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE CASCADE
);

-- =========================
-- Insert Products (contoh sesuai screenshot)
-- =========================
INSERT INTO products (id_product, name, price, description, image_url) VALUES
(1, 'Nerd', 500, 'Ummm actualy', '13773989.webp'),
(2, 'Wielino Nerd', 700, 'PMO finnall boss', '952a49bb6f5fd6946d9a1a49005cce3.jpg'),
(3, 'Gedung DPR', 67, 'Stecu Stecu 🥀🙏🙏🙏', '548958199_1309444513918545_2840380415118402021_n.jpg'),
(4, 'Telanjang Kotak', 700, 'Alamak die tak pakai bajuu', '55202988_1309444401585222_458615016269162738_n.jpg'),
(5, 'Love Back Kack', 800, 'Plis love back kack', '550258193_12224740215238581_3484028897414634112_n.jpg'),
(6, 'Monyet Tiktok', 890, 'Penghuni asli loh ya', '550445587_122132368686533494_497901825637573374_n.jpg'),
(7, 'ZAMN', 9900, 'ZAMN SHE 12 ??!!', '552347411_812603633176579_3712797731403176811_n.jpg'),
(8, 'Bllek', 123, 'Kalah debat momentoss', '552883360_1113941597529271_5007998089405675988_n.jpg'),
(9, 'Hengker Malas', 455, 'Ih takotyheeee', '553345684_738432269324653_22827431879576250_n.jpg'),
(10, 'Tarspongga', 654, 'Auoooooo uoooooo', 'image.png');
