CREATE DATABASE el_ma_hotel;

CREATE TABLE role (
    id INT PRIMARY KEY AUTO_INCREMENT,
    label VARCHAR(50) NOT NULL
);

CREATE TABLE user (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_id INT NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    FOREIGN KEY (role_id) REFERENCES role(id)
);

CREATE TABLE room_type (
    id INT PRIMARY KEY AUTO_INCREMENT,
    label VARCHAR(255) NOT NULL
);

CREATE TABLE floor (
    id INT PRIMARY KEY AUTO_INCREMENT,
    label VARCHAR(255) NOT NULL
);

CREATE TABLE room_status (
    id INT PRIMARY KEY AUTO_INCREMENT,
    label VARCHAR(255) NOT NULL
);

CREATE TABLE room (
    id INT PRIMARY KEY AUTO_INCREMENT,
    number INT NOT NULL UNIQUE,
    room_type_id INT NOT NULL,
    floor_id INT NOT NULL,
    room_status_id INT NOT NULL DEFAULT 1,
    FOREIGN KEY (room_type_id) REFERENCES room_type(id),
    FOREIGN KEY (floor_id) REFERENCES floor(id),
    FOREIGN KEY (room_status_id) REFERENCES room_status(id)
);

CREATE TABLE furniture (
    id INT PRIMARY KEY AUTO_INCREMENT,
    label VARCHAR(255) NOT NULL
);

CREATE TABLE room_furniture (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id INT NOT NULL,
    furniture_id INT NOT NULL,
    FOREIGN KEY (room_id) REFERENCES room(id),
    FOREIGN KEY (furniture_id) REFERENCES furniture(id)
);

CREATE TABLE reservation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id INT NOT NULL,
    client_name VARCHAR(255) NOT NULL,
    client_number VARCHAR(20) NOT NULL,
    user_id INT NOT NULL,
    date_start DATE NOT NULL,
    date_end DATE,
    FOREIGN KEY (room_id) REFERENCES room(id),
    FOREIGN KEY (user_id) REFERENCES user(id)
);


