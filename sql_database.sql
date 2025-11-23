-- Create database and tables for company_site
CREATE DATABASE IF NOT EXISTS company_db;
USE company_db;

CREATE TABLE IF NOT EXISTS products(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  description TEXT,
  price INT,
  image VARCHAR(150) DEFAULT NULL
);

INSERT INTO products(name,description,price,image) VALUES
('Laptop Pro X','High performance laptop for professionals and developers.',350000,'product1.jpg'),
('Smart Watch 5','Smart watch with health monitoring features.',85000,'product2.jpg'),
('Arc Router','High speed wireless router for offices.',60000,'product3.jpg');

CREATE TABLE IF NOT EXISTS messages(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  email VARCHAR(150),
  message TEXT,
  created_at DATETIME
);

CREATE TABLE IF NOT EXISTS gallery(
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150),
  filename VARCHAR(150)
);

INSERT INTO gallery(title,filename) VALUES
('Office Launch','gallery1.jpg'),
('Product Showcase','gallery2.jpg');

CREATE TABLE IF NOT EXISTS team(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  role VARCHAR(150),
  photo VARCHAR(150)
);

INSERT INTO team(name,role,photo) VALUES
('Jane Okoye','CEO','team1.jpg'),
('Emeka Uwa','Lead Developer','team2.jpg');

-- FAQs stored as static page (faqs.html) so none required in DB
