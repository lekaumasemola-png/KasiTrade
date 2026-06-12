CREATE DATABASE kasitrade;

USE kasitrade;

-- USERS TABLE
CREATE TABLE users (

    user_id INT PRIMARY KEY AUTO_INCREMENT,

    full_name VARCHAR(100) NOT NULL,

    email VARCHAR(100) UNIQUE NOT NULL,

    phone VARCHAR(20),

    password VARCHAR(255) NOT NULL,

    role ENUM('buyer','seller','admin') DEFAULT 'buyer',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- CATEGORIES TABLE
CREATE TABLE categories (

    category_id INT PRIMARY KEY AUTO_INCREMENT,

    category_name VARCHAR(100) NOT NULL

);

-- PRODUCTS TABLE
CREATE TABLE products (

    product_id INT PRIMARY KEY AUTO_INCREMENT,

    user_id INT,

    category_id INT,

    product_name VARCHAR(150) NOT NULL,

    description TEXT,

    price DECIMAL(10,2),

    location VARCHAR(100),

    image VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(user_id),

    FOREIGN KEY (category_id)
    REFERENCES categories(category_id)

);

-- ORDERS TABLE
CREATE TABLE orders (

    order_id INT PRIMARY KEY AUTO_INCREMENT,

    buyer_id INT,

    product_id INT,

    quantity INT DEFAULT 1,

    total_price DECIMAL(10,2),

    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (buyer_id)
    REFERENCES users(user_id),

    FOREIGN KEY (product_id)
    REFERENCES products(product_id)

);

-- ADMINS TABLE
CREATE TABLE admins (

    admin_id INT PRIMARY KEY AUTO_INCREMENT,

    user_id INT,

    permissions VARCHAR(255),

    FOREIGN KEY (user_id)
    REFERENCES users(user_id)

);