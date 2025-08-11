-- Create the database
CREATE DATABASE task_manager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

-- Use the database
USE task_manager;

-- Create the users table
CREATE TABLE users (
    id INT(6) NOT NULL AUTO_INCREMENT,
    username VARCHAR(255) COLLATE utf8mb4_general_ci NOT NULL,
    email VARCHAR(255) COLLATE utf8mb4_general_ci NOT NULL,
    password VARCHAR(255) COLLATE utf8mb4_general_ci NOT NULL,
    role ENUM('admin', 'user') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
    approved ENUM('approved', 'unapproved') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'unapproved',
    PRIMARY KEY (id)
);

-- Create the tasks table with a foreign key referencing users
CREATE TABLE tasks (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(6) NOT NULL,
    title VARCHAR(255) COLLATE utf8mb4_general_ci NOT NULL,
    description VARCHAR(255) COLLATE utf8mb4_general_ci NOT NULL,
    created_at TIMESTAMP(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    due_date DATE NOT NULL,
    status ENUM('completed', 'uncompleted') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'uncompleted',
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

ENJOY 😊😊
