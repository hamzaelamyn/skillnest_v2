DROP DATABASE IF EXISTS sprint4_db;

CREATE DATABASE sprint4_db;

USE sprint4_db;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    titre VARCHAR(150) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    formateur VARCHAR(100) NOT NULL,
    niveau VARCHAR(48) DEFAULT "debutant" CHECK (niveau IN ("debutant", "intermediaire", "avance")),
    langue VARCHAR(48) DEFAULT "fr" CHECK (langue IN ("fr", "ar", "en")),
    hours INT DEFAULT 0 CHECK (hours >= 0),
    
    prix DECIMAL(12,2) DEFAULT 0.00 CHECK (prix >= 0),
    note DECIMAL(2,1) DEFAULT 0.0 CHECK (note >= 0 AND note <= 5),
    status VARCHAR(48) DEFAULT 'brouillon' CHECK (status IN ('brouillon', 'publie')),
    date_publication DATETIME DEFAULT NULL,

    FOREIGN KEY (category_id) REFERENCES categories(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT

);

CREATE TABLE lessons (

    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    titre VARCHAR(100) NOT NULL,
    position INT NOT NULL DEFAULT 1 CHECK (position > 0),
    minutes INT NOT NULL CHECK (minutes > 0),

    UNIQUE (course_id, position),

    FOREIGN KEY (course_id) REFERENCES courses(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE

);

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(64) NOT NULL DEFAULT "apprenant" CHECK ( role IN ("apprenant", "admin") ),
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE enrollments (

    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    progress INT NOT NULL DEFAULT 0 CHECK (progress >= 0 AND progress <= 100),

    UNIQUE (user_id, course_id),

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT

);