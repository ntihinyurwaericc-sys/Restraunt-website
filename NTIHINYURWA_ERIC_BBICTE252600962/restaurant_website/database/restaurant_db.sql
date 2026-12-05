CREATE DATABASE IF NOT EXISTS restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_db;

CREATE TABLE IF NOT EXISTS menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item_name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  reservation_date DATE NOT NULL,
  reservation_time TIME NOT NULL,
  guests INT NOT NULL
);

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu_items (item_name, category, description, price, image) VALUES
('Grilled Chicken Plate','Main Course','Tender grilled chicken served with seasoned potatoes and fresh vegetables.',8500,'images/chicken.svg'),
('Beef Burger','Main Course','A juicy beef patty with lettuce, tomato and our house sauce.',7000,'images/burger.svg'),
('Margherita Pizza','Pizza','Classic pizza topped with tomato, mozzarella and fresh basil.',9000,'images/pizza.svg'),
('Vegetable Pasta','Pasta','Pasta tossed with seasonal vegetables in a light creamy sauce.',6500,'images/pasta.svg'),
('Fresh Garden Salad','Starters','Crisp greens, tomatoes, cucumber and a house dressing.',4500,'images/salad.svg'),
('Fish and Chips','Main Course','Golden fried fish served with crispy chips and lemon.',8000,'images/fish.svg'),
('Fruit Platter','Dessert','A colourful selection of fresh seasonal fruits.',4000,'images/fruit.svg'),
('Chocolate Cake','Dessert','Rich chocolate cake served as a sweet finish to your meal.',3500,'images/cake.svg');
