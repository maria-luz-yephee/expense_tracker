-- Create schema (run this as superuser)
CREATE SCHEMA IF NOT EXISTS tracker;

-- Create categories table
CREATE TABLE tracker.categories (
    category_id SERIAL PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create expenses table
CREATE TABLE tracker.expenses (
    expense_id SERIAL PRIMARY KEY,
    expense_name VARCHAR(100) NOT NULL,
    category_id INTEGER NOT NULL,
    amount DECIMAL(10, 2) NOT NULL CHECK (amount > 0),
    expense_date DATE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES tracker.categories(category_id) ON DELETE RESTRICT
);

-- Insert default categories
INSERT INTO tracker.categories (category_name) VALUES 
    ('Food & Dining'),
    ('Transportation'),
    ('Shopping'),
    ('Entertainment'),
    ('Bills & Utilities'),
    ('Healthcare'),
    ('Education'),
    ('Other');

-- Create index for better performance
CREATE INDEX idx_expenses_date ON tracker.expenses(expense_date);
CREATE INDEX idx_expenses_category ON tracker.expenses(category_id);