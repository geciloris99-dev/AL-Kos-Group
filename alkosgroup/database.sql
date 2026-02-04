-- ==============================
-- DATABASE: ARCHITECTURE PORTFOLIO
-- ==============================
DROP DATABASE IF EXISTS architecture_db;
CREATE DATABASE architecture_db;
USE architecture_db;

-- ==============================
-- ADMIN USERS
-- ==============================
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- PROJECT CATEGORIES
-- ==============================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

-- ==============================
-- PROJECTS
-- ==============================
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category_id INT,
    image VARCHAR(255),
    location VARCHAR(255),
    area VARCHAR(100),
    year YEAR,
    status ENUM('completed','ongoing','planned') DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
);

-- ==============================
-- PROJECT IMAGES (multiple images per project)
-- ==============================
CREATE TABLE project_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_main BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_project
        FOREIGN KEY (project_id) REFERENCES projects(id)
        ON DELETE CASCADE
);

-- ==============================
-- CONTACT MESSAGES
-- ==============================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- NEWSLETTER SUBSCRIBERS
-- ==============================
CREATE TABLE newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- RESIDENTIAL UNITS (for marketplace)
-- ==============================
CREATE TABLE residential_units (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(15,2),
    size VARCHAR(100),
    rooms VARCHAR(50),
    location VARCHAR(255),
    build_year YEAR,
    status ENUM('available','sold','reserved','under_construction') DEFAULT 'available',
    main_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- UNIT IMAGES
-- ==============================
CREATE TABLE unit_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    unit_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_main BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_unit
        FOREIGN KEY (unit_id) REFERENCES residential_units(id)
        ON DELETE CASCADE
);

-- ==============================
-- INSERT DEFAULT ADMIN
-- ==============================
INSERT INTO admin_users (email, password) VALUES
('admin@alkosgroup.com', 'admin123');

-- ==============================
-- INSERT DEFAULT CATEGORIES
-- ==============================
INSERT INTO categories (name, description) VALUES
('residential', 'Projekte banimi'),
('commercial', 'Projekte komerciale'),
('interior', 'Dizajn i brendshëm'),
('other', 'Projekte të tjera');

-- ==============================
-- INSERT SAMPLE PROJECTS
-- ==============================
INSERT INTO projects (title, description, category_id, image, location, area, year, status) VALUES
('Vilë Moderne në Prishtinë', 'Vilë dykatëshe me dizajn modern dhe hapësira të gjera', 1, 'villa1.jpg', 'Prishtinë', '280 m²', 2023, 'completed'),
('Zyrë Kompanie IT', 'Dizajn i zyrës për kompani teknologjike', 2, 'office1.jpg', 'Prishtinë', '150 m²', 2023, 'completed'),
('Apartament Luksoz', 'Dizajn i brendshëm për apartament me pamje', 3, 'apartment1.jpg', 'Prishtinë', '120 m²', 2023, 'completed');

-- ==============================
-- INSERT SAMPLE RESIDENTIAL UNITS
-- ==============================
INSERT INTO residential_units (title, description, price, size, rooms, location, build_year, status, main_image) VALUES
('Banesa Moderne 3+1', 'Banesë moderne me 3 dhoma gjumi, 1 banjo, kuzhinë të hapur', 120000, '120 m²', '3+1', 'Prishtinë', 2023, 'available', 'unit1.jpg'),
('Vilë Luksoze me Pamje', 'Vilë dykatëshe luksoze me pishinë private dhe kopsht të madh', 350000, '280 m²', '5+3', 'Pejë', 2022, 'available', 'unit2.jpg');

-- ==============================
-- INSERT SAMPLE IMAGES
-- ==============================
INSERT INTO project_images (project_id, image_path, is_main) VALUES
(1, 'villa1.jpg', 1),
(1, 'villa2.jpg', 0),
(1, 'villa3.jpg', 0);

INSERT INTO unit_images (unit_id, image_path, is_main) VALUES
(1, 'unit1.jpg', 1),
(1, 'unit1_2.jpg', 0),
(1, 'unit1_3.jpg', 0);