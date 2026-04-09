-- Create the Database
CREATE DATABASE RockConcertDB;
USE RockConcertDB;

-- Create the Table
CREATE TABLE concert_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    concert_name VARCHAR(255) NOT NULL,
    band_name VARCHAR(255) NOT NULL,
    attendees_count INT NOT NULL,
    ticket_price DECIMAL(10, 2),
    concert_date DATE,
    venue VARCHAR(255)
);

-- Insert Sample Records
INSERT INTO concert_attendance (concert_name, band_name, attendees_count, ticket_price, concert_date, venue) VALUES
('Summer Loud', 'The Rockers', 5000, 1500.00, '2026-05-20', 'Manila Arena'),
('Metal Night', 'Iron Core', 3200, 2500.00, '2026-06-15', 'Cebu Coliseum'),
('Rock Fest', 'The Glitch', 12000, 950.00, '2026-07-10', 'Philippine Stadium');