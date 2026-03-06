
-- Create the database
CREATE DATABASE expense_tracker;

-- Use the database
USE expense_tracker;

-- ======================
-- USERS TABLE
-- Stores registered users
-- ======================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,   -- Unique user ID
    name VARCHAR(100),                   -- User's name
    email VARCHAR(100) UNIQUE,            -- User's email (must be unique)
    password VARCHAR(255),                -- Hashed password
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- EXPENSES TABLE
-- Stores expenses per user
-- ======================
CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,    -- Unique expense ID
    user_id INT,                          -- Owner of the expense
    title VARCHAR(100),                   -- Expense title (e.g. Taxi)
    amount DECIMAL(10,2),                 -- Expense amount
    category VARCHAR(50),                 -- Expense category
    expense_date DATE,                    -- Date of expense
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Link expense to user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
);
