DROP DATABASE IF EXISTS shoestore;
CREATE DATABASE shoestore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shoestore;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address VARCHAR(255),
    role ENUM('user','admin') DEFAULT 'user',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO users (username,email,password,full_name,role) VALUES
('admin','admin@shop.com','123456','Admin','admin'),
('user1','user1@gmail.com','123456','Nguyễn Văn A','user'),
('user2','user2@gmail.com','123456','Trần Thị B','user');
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active','inactive') DEFAULT 'active'
);
INSERT INTO categories (name) VALUES
('Giày Thể Thao'),
('Giày Nữ'),
('Sneaker'),
('Giày Da');
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255),
    description TEXT,
    brand VARCHAR(100),
    price DECIMAL(10,2),
    quantity INT DEFAULT 0,
    image VARCHAR(255),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);
INSERT INTO products (category_id,name,description,brand,price,quantity,image) VALUES
(3,'Nike Air Force 1','Sneaker quốc dân','Nike',2500000,100,'1.jpg'),
(3,'Adidas Ultraboost','Giày chạy bộ','Adidas',3200000,80,'1.jpg'),
(4,'Oxford Classic','Giày da công sở','Clarks',1800000,60,'1.jpg'),
(2,'Giày Cao Gót Zara','Cao gót nữ','Zara',1200000,50,'1.jpg');

-- sinh thêm cho đủ 44
INSERT INTO products (category_id,name,brand,price,quantity,image)
SELECT category_id, CONCAT(name,' ',id), brand, price, quantity, '1.jpg'
FROM products p1
JOIN (SELECT 1 n UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10) t
LIMIT 40;
CREATE TABLE product_sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    size VARCHAR(20),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
INSERT INTO product_sizes (product_id,size)
SELECT id,'39' FROM products;
INSERT INTO product_sizes (product_id,size)
SELECT id,'40' FROM products;
INSERT INTO product_sizes (product_id,size)
SELECT id,'41' FROM products;
INSERT INTO product_sizes (product_id,size)
SELECT id,'42' FROM products;
CREATE TABLE product_colors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    color VARCHAR(50),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
INSERT INTO product_colors (product_id,color)
SELECT id,'Đen' FROM products;

INSERT INTO product_colors (product_id,color)
SELECT id,'Trắng' FROM products;
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_price DECIMAL(10,2),
    status ENUM('pending','completed','cancelled') DEFAULT 'pending',
    shipping_address VARCHAR(255),
    phone_number VARCHAR(20),
    payment_method ENUM('cod','bank_transfer') DEFAULT 'cod',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    slug VARCHAR(255) UNIQUE,
    thumbnail VARCHAR(255),
    summary TEXT,
    content LONGTEXT,
    status ENUM('active','hidden') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO articles (title,slug,thumbnail,summary,content) VALUES
('Xu hướng sneaker 2025','xu-huong-sneaker-2025','1.jpg','Top sneaker hot','Nội dung bài viết...'),
('Cách chọn size giày','chon-size-giay','1.jpg','Chọn size chuẩn','Hướng dẫn chi tiết...');
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    user_id INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
