CREATE DATABASE IF NOT EXISTS techstore;
USE techstore;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(255) NOT NULL,
  is_admin BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  image_url TEXT NOT NULL,
  category VARCHAR(50) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  UNIQUE KEY unique_user_product (user_id, product_id)
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_price DECIMAL(10, 2) NOT NULL,
  status VARCHAR(50) DEFAULT 'pending',
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO products (name, description, price, image_url, category, stock) VALUES
('Gaming Desktop Pro', 'High-performance gaming desktop with RTX 4080', 1999.99, 'https://images.pexels.com/photos/2582928/pexels-photo-2582928.jpeg', 'desktops', 15),
('Business Laptop Elite', 'Professional laptop for business users', 1299.99, 'https://images.pexels.com/photos/18105/pexels-photo.jpg', 'laptops', 25),
('RTX 4090 Graphics Card', 'Ultimate gaming graphics card', 1599.99, 'https://images.pexels.com/photos/2399840/pexels-photo-2399840.jpeg', 'graphic_cards', 10),
('32GB DDR5 RAM', 'High-speed memory for gaming and productivity', 199.99, 'https://images.pexels.com/photos/2582930/pexels-photo-2582930.jpeg', 'memory', 50),
('Mechanical Keyboard RGB', 'Premium mechanical gaming keyboard', 149.99, 'https://images.pexels.com/photos/1194713/pexels-photo-1194713.jpeg', 'accessories', 30),
('Gaming Mouse Pro', 'Precision gaming mouse with RGB lighting', 79.99, 'https://images.pexels.com/photos/2115257/pexels-photo-2115257.jpeg', 'accessories', 40);

INSERT INTO users (email, password, name, is_admin) VALUES
('admin@techstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', TRUE);
