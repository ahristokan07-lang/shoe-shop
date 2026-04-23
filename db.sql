CREATE DATABASE IF NOT EXISTS shoe_shop;
USE shoe_shop;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price INT NOT NULL,
    stock INT NOT NULL DEFAULT 0
);

INSERT INTO products (name, price, stock) VALUES
('Nike Air Max', 12000, 10),
('Adidas Ultraboost', 15000, 5),
('Puma Suede Classic', 8000, 7),
('Reebok Club C', 9000, 3),
('New Balance 574', 11000, 12);