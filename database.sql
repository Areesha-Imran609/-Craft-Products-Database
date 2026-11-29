CREATE DATABASE IF NOT EXISTS craft_store;

USE craft_store;

CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255)
);

INSERT INTO products (name, description, price, image_url)
VALUES
('Handmade Card', 'A simple handmade greeting card', 200.00, 'images/card.jpg'),
('Paper Flower', 'A beautiful paper flower', 150.00, 'images/flower.jpg'),
('Keychain', 'A handmade decorative keychain', 100.00, 'images/keychain.jpg'),
('Gift Box', 'A small handmade gift box', 500.00, 'images/giftbox.jpg'),
('Wall Decor', 'A simple handmade wall decoration', 700.00, 'images/walldecor.jpg');