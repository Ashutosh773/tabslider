CREATE DATABASE slider_app;

USE slider_app;

CREATE TABLE tabs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL
);

CREATE TABLE slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tab_id INT,
    title VARCHAR(255),
    description TEXT,
    image VARCHAR(255),
    FOREIGN KEY (tab_id) REFERENCES tabs(id) ON DELETE CASCADE
);