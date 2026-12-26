CREATE DATABASE IF NOT EXISTS finalclientsatisfactionsurvey CHARACTER SET utf8mb4;
USE finalclientsatisfactionsurvey;
CREATE TABLE IF NOT EXISTS accounts(id INT AUTO_INCREMENT PRIMARY KEY, fullname VARCHAR(100) NOT NULL, username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, role ENUM('Admin','Student') NOT NULL, status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active');
CREATE TABLE IF NOT EXISTS departments(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE, head VARCHAR(100) NOT NULL);
CREATE TABLE IF NOT EXISTS responses(id INT AUTO_INCREMENT PRIMARY KEY, department_id INT, client_type VARCHAR(30), visit_date DATE, sex VARCHAR(10), age INT, region VARCHAR(60), service VARCHAR(150), cc1 INT, cc2 INT, cc3 INT,
 sqd0 INT, sqd1 INT, sqd2 INT, sqd3 INT, sqd4 INT, sqd5 INT, sqd6 INT, sqd7 INT, sqd8 INT, suggestions TEXT, email VARCHAR(100), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(department_id) REFERENCES departments(id) ON DELETE SET NULL);
