CREATE DATABASE IF NOT EXISTS payroll_db;
USE payroll_db;

-- Admins table
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(50) NOT NULL
);

-- Employees table
CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role VARCHAR(20) NOT NULL ,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(50) NOT NULL,
  status ENUM('pending','approved') DEFAULT 'pending'
);

-- Payroll table
CREATE TABLE payroll (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT,
  month VARCHAR(20),
  days_worked INT,
  daily_wage DECIMAL(10,2),
  income DECIMAL(10,2),
  tax DECIMAL(10,2),
  sss DECIMAL(10,2),
  philhealth DECIMAL(10,2),
  pagibig DECIMAL(10,2),
  total DECIMAL(10,2),
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- Insert default admin
INSERT INTO admins (name, username, password) 
VALUES ('Main Admin', 'admin', 'admin123');
