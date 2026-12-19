/*File: schema.sql
 * Purpose: Creates the dolphin_crm database, the Users, Contacts and Notes
 *  tables, and inserts the admin user with a hashed password.
 */

CREATE DATABASE IF NOT EXISTS dolphin_crm;
USE dolphin_crm;

CREATE TABLE IF NOT EXISTS Users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  firstname VARCHAR(100) NOT NULL,
  lastname VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  role VARCHAR(20) NOT NULL,
  created_at DATETIME default CURRENT_TIMESTAMP
    );

CREATE TABLE IF NOT EXISTS Contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(10) NOT NULL,
  firstname VARCHAR(100) NOT NULL,
  lastname VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telephone VARCHAR(30),
  company VARCHAR(150),
  type VARCHAR(20) NOT NULL,
  assigned_to INT NOT NULL,
  created_by INT NOT NULL,
  created_at DATETIME default CURRENT_TIMESTAMP,
  updated_at DATETIME default CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP,
  FOREIGN KEY (assigned_to) REFERENCES Users(id),
  FOREIGN KEY (created_by) REFERENCES Users(id)
    );

CREATE TABLE IF NOT EXISTS Notes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contact_id INT NOT NULL,
  comment TEXT NOT NULL,
  created_by INT NOT NULL,
  created_at DATETIME default CURRENT_TIMESTAMP,
  FOREIGN KEY (contact_id) REFERENCES Contacts(id),
  FOREIGN KEY (created_by) REFERENCES Users(id)
    );

INSERT INTO Users (firstname, lastname, password, email, role)
VALUES ('Admin', 'User', '$2y$10$PH0ldhXnpvRsSF1xSopK1umu86EDrat3z2OXjUXPLX7cVknUGFKZK', 'admin@project2.com', 'Admin');