-- Active: 1797869187904@@127.0.0.1@3306@youshop
CREATE DATABASE youshop;
CREATE TABLE categories(
    id int primary key AUTO_INCREMENT,
    nom varchar(200) unique,
    description VARCHAR(500)
);
create table produits(
    id int primary key AUTO_INCREMENT,
    nom VARCHAR(200) ,
    description VARCHAR(1000),
    prix FLOAT check(prix > 0),
    quantite int check(quantite > 0),
    image VARCHAR(1000),
    categorie_id int,
    Foreign Key (categorie_id) REFERENCES categories(id)
    on update CASCADE
);

create table tags(
    id int primary key AUTO_INCREMENT,
    nom VARCHAR(200) UNIQUE
);

create table associer(
    produit_id int,
    tag_id int,
    PRIMARY key(produit_id, tag_id),
    Foreign Key (produit_id) REFERENCES produits(id)
    on delete CASCADE,
    Foreign Key (tag_id) REFERENCES tags(id)
    on delete CASCADE
);
alter table associer RENAME to produits_tags;


insert into categories(nom,description) VALUES
('Smart Electronics','Discover innovative electronic devices and smart gadgets designed to make everyday life easier.'),
('Urban Fashion','Explore modern clothing and accessories that combine comfort, style, and the latest trends.'),
('Fitness & Wellness','Browse sports equipment and wellness products to support a healthy and active lifestyle.'),
('Home Essentials','Find practical and stylish products to improve your home and everyday living.'),
('Tech Accessories','Discover useful accessories for smartphones, computers, and other electronic devices.');

INSERT INTO produits(nom, description, prix, quantite,image , categorie_id) VALUES
('Wireless Mouse', 'Ergonomic wireless computer mouse', 120, 25, 'headsphone.webp', 1),
('Mechanical Keyboard', 'RGB mechanical gaming keyboard', 450, 12, 'headsphone.webp', 1),
('USB-C Hub', 'Multiport USB-C adapter', 180, 30, 'headsphone.webp', 5),
('Bluetooth Headphones', 'Wireless noise-isolating headphones', 350, 18, 'headsphone.webp', 3),
('Laptop Stand', 'Adjustable aluminum laptop stand', 220, 15, 'headsphone.webp', 1),
('Cotton T-Shirt', 'Comfortable casual cotton T-shirt', 90, 40, 'headsphone.webp', 3),
('Denim Jeans', 'Classic slim-fit denim jeans', 250, 20, 'headsphone.webp', 3),
('Running Shoes', 'Lightweight shoes for daily running', 550, 10, 'headsphone.webp', 4),
('Sports Backpack', 'Durable backpack for sports activities', 280, 14, 'headsphone.webp', 4),
('Smart Watch', 'Smartwatch with fitness tracking', 650, 8, 'headsphone.webp', 1),
('Desk Lamp', 'LED adjustable desk lamp', 160, 22, 'headsphone.webp', 3),
('Water Bottle', 'Reusable stainless steel water bottle', 75, 50, 'headsphone.webp', 4),
('Phone Case', 'Shockproof smartphone protective case', 60, 35, 'headsphone.webp', 5),
('Power Bank', '20000mAh portable power bank', 300, 16, 'headsphone.webp', 5), 
('Office Chair', 'Ergonomic adjustable office chair', 1200, 6, 'headsphone.webp', 3),  
('Yoga Mat', 'Non-slip exercise and yoga mat', 140, 28, 'headsphone.webp', 4),
('Monitor 24 Inch', 'Full HD computer monitor', 1450, 7, 'headsphone.webp', 1),
('Winter Jacket', 'Warm waterproof winter jacket', 480, 11, 'headsphone.webp', 4),
('Wall Clock', 'Modern minimalist decorative wall clock', 130, 19, 'headsphone.webp', 3),
('Laptop Sleeve', 'Protective padded laptop carrying sleeve', 110, 24, 'headsphone.webp', 5);

-- Insert Tags
INSERT INTO tags(nom) VALUES
('Gaming'),
('Wireless'),
('Computer'),
('Accessories'),
('Audio'),
('Fashion'),
('Sports'),
('Fitness'),
('Smart'),
('Home'),
('Office'),
('Lighting'),
('Storage'),
('Mobile'),
('Power');

-- Associate Products with Tags
INSERT INTO associer(produit_id, tag_id) VALUES
(1, 2), (1, 3), (1, 4),
(2, 1), (2, 3), (2, 4),
(3, 3), (3, 4), (3, 9),
(4, 2), (4, 5), (4, 4),
(5, 3), (5, 4), (5, 11),
(6, 6), (6, 10),
(7, 6), (7, 10),
(8, 7), (8, 8),
(9, 7), (9, 13),
(10, 9), (10, 8), (10, 2),
(11, 10), (11, 12), (11, 11),
(12, 7), (12, 8),
(13, 14), (13, 4),
(14, 14), (14, 15), (14, 4),
(15, 11), (15, 10),
(16, 7), (16, 8),
(17, 3), (17, 11), (17, 9),
(18, 6), (18, 10),
(19, 10), (19, 12),
(20, 3), (20, 4), (20, 13);

SELECT p.*,c.nom as categorie, GROUP_CONCAT(t.nom SEPARATOR ', ') AS tags FROM produits p JOIN produits_tags a ON p.id = a.produit_id LEFT JOIN tags t ON a.tag_id = t.id left join categories c on p.categorie_id = c.id GROUP BY p.id, p.nom