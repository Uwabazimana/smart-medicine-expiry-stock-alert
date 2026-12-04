CREATE DATABASE IF NOT EXISTS medicine_db;

USE medicine_db;

CREATE TABLE IF NOT EXISTS medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    expiry_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO medicines (medicine_name, quantity, expiry_date) VALUES
('Paracetamol 500mg', 120, '2027-08-15'),
('Amoxicillin 500mg', 8, '2026-12-20'),
('Ibuprofen 400mg', 45, '2027-05-10'),
('Vitamin C 1000mg', 60, '2027-11-30'),
('Metronidazole 400mg', 6, '2027-02-15'),
('Cetirizine 10mg', 25, '2027-01-20'),
('ORS Sachets', 100, '2028-03-10'),
('Omeprazole 20mg', 9, '2027-01-05');
