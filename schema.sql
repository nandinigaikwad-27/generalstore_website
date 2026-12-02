-- Run this once on your MySQL database (local or cloud) to create the table
-- that general.php and search.php expect.
CREATE DATABASE IF NOT EXISTS general_store;
USE general_store;

CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    description TEXT,
    price       DECIMAL(10,2) NOT NULL DEFAULT 0,
    quantity    INT NOT NULL DEFAULT 0
);
