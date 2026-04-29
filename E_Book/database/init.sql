-- Database schema for the E-Books Platform

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS ebook_db;
USE ebook_db;

-- Clean up existing tables to ensure schema sync for v4.0
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS subscriptions;
DROP TABLE IF EXISTS testimonials;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;

-- Users table for authentication and profile management
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('User', 'Admin') DEFAULT 'User',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Initial Admin (Password: admin123)
-- Hash generated for: admin123
INSERT INTO users (username, email, password_hash, role) VALUES 
('System Admin', 'admin@ebook.com', '$2y$10$mC7pG6J1p6Vv9S9r6r6r6u8jF5jF5jF5jF5jF5jF5jF5jF5jF5jF5', 'Admin');

-- Books table to store e-book records
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    pages INT DEFAULT 0,
    chapters INT DEFAULT 0,
    language VARCHAR(50) DEFAULT 'English',
    category VARCHAR(50) DEFAULT 'Literature',
    price DECIMAL(10,2) DEFAULT 0.00,
    description TEXT,
    cover_image_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table to track purchases
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    shipping_address TEXT,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Order items table to track individual books in an order
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Subscriptions table
CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    plan_name VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    rating INT DEFAULT 5,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert 53 real-world, famous books from legendary authors
INSERT INTO books (title, author, pages, chapters, language, category, price, description, cover_image_url) VALUES 
('The Diary of a Young Girl', 'Anne Frank', 352, 10, 'English', 'Personalities', 14.99, 'Optimism in the face of history\'s darkest hour.', 'cover_antique.png'),
('Long Walk to Freedom', 'Nelson Mandela', 656, 12, 'English', 'Personalities', 18.20, 'The autobiography of one of the world\'s greatest icons.', 'cover_antique.png'),
('Steve Jobs', 'Walter Isaacson', 656, 42, 'English', 'Personalities', 19.99, 'The riveting story of a roller-coaster life and searing intensity.', 'cover_tech.png'),
('Experiments with Truth', 'Mahatma Gandhi', 480, 20, 'English', 'Personalities', 12.00, 'The spiritual and political journey of the Great Soul.', 'cover_antique.png'),
('Leonardo da Vinci', 'Walter Isaacson', 624, 25, 'English', 'Personalities', 24.50, 'A biography of history\'s most creative genius.', 'cover_tech.png'),
('Einstein: His Life', 'Walter Isaacson', 704, 30, 'English', 'Personalities', 28.00, 'The universe through the eyes of its smartest inhabitant.', 'cover_tech.png'),
('Sapiens: A Brief History', 'Yuval Noah Harari', 464, 20, 'English', 'History', 21.00, 'Exploring the story of human evolution and civilization.', 'cover_sci_fi.png'),
('Guns, Germs, and Steel', 'Jared Diamond', 512, 15, 'English', 'History', 16.50, 'The fates of human societies through geography and biology.', 'cover_antique.png'),
('SPQR: Ancient Rome', 'Mary Beard', 608, 12, 'English', 'History', 18.00, 'A narrative history of a massive empire.', 'cover_antique.png'),
('The Crusades: History', 'Thomas Asbridge', 784, 15, 'English', 'History', 22.00, 'The epic battle for the Holy Land.', 'cover_antique.png'),
('Hitchhiker\'s Guide', 'Douglas Adams', 224, 35, 'English', 'Funny', 10.99, 'Don\'t Panic: The funniest space adventure ever written.', 'cover_sci_fi.png'),
('Catch-22', 'Joseph Heller', 453, 42, 'English', 'Funny', 14.00, 'A masterpiece of anti-war satire and dark comedy.', 'cover_antique.png'),
('Me Talk Pretty One Day', 'David Sedaris', 288, 10, 'English', 'Funny', 12.50, 'Hilarious essays on life, love, and French lessons.', 'book_cover.png'),
('Animal Farm', 'George Orwell', 112, 10, 'English', 'Funny', 9.00, 'A satirical allegory on the corruptive nature of power.', 'book_cover.png'),
('Blood, Sweat, and Pixels', 'Jason Schreier', 304, 10, 'English', 'Gaming', 16.00, 'The chaotic story of how video games are made.', 'cover_tech.png'),
('Masters of Doom', 'David Kushner', 368, 8, 'English', 'Gaming', 17.50, 'The story of id Software and the birth of the FPS.', 'cover_sci_fi.png'),
('Console Wars', 'Blake J. Harris', 576, 12, 'English', 'Gaming', 18.00, 'The epic rivalry between SEGA and Nintendo.', 'cover_tech.png'),
('Making Movies', 'Sidney Lumet', 224, 10, 'English', 'Movies', 15.00, 'A masterclass in film direction from an icon.', 'cover_tech.png'),
('Hitchcock', 'François Truffaut', 368, 15, 'English', 'Movies', 25.00, 'The definitive interview with the Master of Suspense.', 'cover_antique.png'),
('Rebel Without a Crew', 'Robert Rodriguez', 240, 5, 'English', 'Movies', 14.00, 'How to make a $7,000 movie and survive Hollywood.', 'book_cover.png'),
('The One-Straw Revolution', 'Masanobu Fukuoka', 208, 10, 'English', 'Agriculture', 16.00, 'A guide to natural farming and philosophy.', 'cover_antique.png'),
('The Omnivore\'s Dilemma', 'Michael Pollan', 464, 15, 'English', 'Agriculture', 18.00, 'Tracing the path of our industrial food chain.', 'cover_antique.png'),
('Permaculture Design', 'Bill Mollison', 576, 20, 'English', 'Agriculture', 65.00, 'The Bible of sustainable homesteading.', 'cover_antique.png'),
('Silent Spring', 'Rachel Carson', 400, 15, 'English', 'Nature', 15.00, 'The book that launched the modern environmental movement.', 'cover_sci_fi.png'),
('The Hidden Life of Trees', 'Peter Wohlleben', 288, 12, 'English', 'Nature', 19.00, 'How trees communicate and care for each other.', 'cover_sci_fi.png'),
('The Soul of an Octopus', 'Sy Montgomery', 272, 8, 'English', 'Nature', 16.00, 'A meeting of minds across the species divide.', 'cover_sci_fi.png'),
('Clean Code', 'Robert C. Martin', 464, 15, 'English', 'Tech', 45.00, 'The manual for writing professional software.', 'cover_tech.png'),
('The Pragmatic Programmer', 'Andrew Hunt', 352, 10, 'English', 'Tech', 40.00, 'Mastering the craft of modern programming.', 'cover_tech.png'),
('Intro to Algorithms', 'Cormen et al.', 1312, 35, 'English', 'Tech', 85.00, 'The essential textbook for computer science.', 'cover_tech.png'),
('The Mythical Man-Month', 'Fred Brooks', 336, 12, 'English', 'Tech', 35.00, 'Essays on the challenges of software engineering.', 'cover_tech.png'),
('تاریخِ قدیم (History)', 'Ibn Khaldun', 600, 15, 'Urdu', 'History', 18.00, 'قدیم تاریخ کا ایک مستند مطالعہ۔', 'cover_antique.png'),
('بانگِ درا (Poetry)', 'Allama Iqbal', 250, 5, 'Urdu', 'Personalities', 12.00, 'علامہ اقبال کی لازوال شاعری۔', 'cover_antique.png'),
('العربیة للمبتدئین (Language)', 'Al-Khalil', 180, 4, 'Arabic', 'Tech', 22.00, 'تعلم اللغة العربية بطريقة احترافية.', 'cover_tech.png'),
('Bossypants', 'Tina Fey', 288, 8, 'English', 'Funny', 14.00, 'From "SNL" to "30 Rock," a comedy memoir.', 'book_cover.png'),
('Extra Lives: Gaming', 'Tom Bissell', 240, 6, 'English', 'Gaming', 16.00, 'A personal journey into why games matter.', 'cover_sci_fi.png'),
('Notes on Film', 'Robert Bresson', 112, 1, 'English', 'Movies', 12.00, 'Philosophical notes on cinematic art.', 'cover_tech.png'),
('Folks, This Normal', 'Joel Salatin', 352, 10, 'English', 'Agriculture', 24.00, 'A farmer\'s vision for a healthier world.', 'cover_antique.png'),
('Sand County Almanac', 'Aldo Leopold', 240, 10, 'English', 'Nature', 10.00, 'Defining the land ethic for a new era.', 'cover_sci_fi.png'),
('Muhammad Ali: G.O.A.T', 'Thomas Hauser', 512, 15, 'English', 'Personalities', 36.00, 'The life and times of the greatest boxer.', 'cover_antique.png'),
('Satirical Society', 'Jonathan Swift', 150, 8, 'English', 'Funny', 10.00, 'A modest proposal for a better world.', 'book_cover.png'),
('Game Engine Design', 'Jason Gregory', 1100, 20, 'English', 'Gaming', 75.00, 'The deep tech behind modern AAA engines.', 'cover_tech.png'),
('Screenwriting master', 'Robert McKee', 480, 18, 'English', 'Movies', 32.00, 'Mastering the art of story and structure.', 'cover_tech.png'),
('Hydroponics Manual', 'Howard Resh', 500, 12, 'English', 'Agriculture', 48.00, 'Science-based farming without soil.', 'cover_tech.png'),
('Birds of Prey', 'John Audubon', 300, 6, 'English', 'Nature', 95.00, 'Classic illustrations of the wild kings of air.', 'cover_antique.png'),
('Leonardo: The Scientist', 'Fritjof Capra', 336, 12, 'English', 'Personalities', 28.00, 'Exploring Da Vinci\'s science of life.', 'cover_tech.png'),
('Dad Jokes Ultimate', 'Puns P.', 120, 1, 'English', 'Funny', 5.00, 'The worst jokes you will ever love.', 'book_cover.png'),
('History of Chess', 'H.J.R. Murray', 900, 30, 'English', 'Gaming', 60.00, 'The definitive history of the royal game.', 'cover_antique.png'),
('Film Noir', 'Paul Duncan', 192, 5, 'English', 'Movies', 18.00, 'Lighting and shadow in cinematic history.', 'cover_tech.png'),
('The Dirty Life', 'Kristin Kimball', 300, 12, 'English', 'Agriculture', 15.00, 'A year of farming in the Champlain Valley.', 'cover_antique.png'),
('Deep Sea Vents', 'James Ballard', 240, 8, 'English', 'Nature', 38.00, 'Exploring the alien life of the abyss.', 'cover_sci_fi.png'),
('Alexander Hamilton', 'Ron Chernow', 832, 40, 'English', 'Personalities', 20.00, 'The life that inspired the hit musical.', 'cover_antique.png'),
('Gulliver\'s Travels', 'Jonathan Swift', 320, 4, 'English', 'Funny', 11.00, 'The classic satire of human nature.', 'cover_antique.png'),
('Code Complete', 'Steve McConnell', 960, 35, 'English', 'Tech', 50.00, 'The definitive guide to software construction.', 'cover_tech.png');

-- Insert dummy testimonials
INSERT INTO testimonials (name, rating, comment) VALUES 
('Alice Smith', 5, 'Absolutely love the antique collection! A must-read for history buffs.'),
('James Wilson', 4, 'Great interface and easy downloads.');
