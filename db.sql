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