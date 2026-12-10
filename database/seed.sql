PRAGMA foreign_keys = ON;
BEGIN TRANSACTION;

INSERT INTO role (id, label) VALUES
    (1, 'Utilisateur'),
    (2, 'Gestionnaire'),
    (3, 'Administrateur'),
    (4, 'Visiteur');

-- Tous les comptes de démonstration utilisent le mot de passe Demo123!.
INSERT INTO user (id, role_id, username, email, password) VALUES
    (1, 1, 'Salma Idrissi', 'salma@gmail.com', '$2y$10$qV./KArCrZ3XWDeRbFIaEuOgjk3gCUz5WEzMv.isX3QC3n0jJZjz.'),
    (2, 1, 'Omar Alaoui', 'omar@gmail.com', '$2y$10$qV./KArCrZ3XWDeRbFIaEuOgjk3gCUz5WEzMv.isX3QC3n0jJZjz.'),
    (3, 1, 'Lina Berrada', 'lina@gmail.com', '$2y$10$qV./KArCrZ3XWDeRbFIaEuOgjk3gCUz5WEzMv.isX3QC3n0jJZjz.'),
    (4, 2, 'Youssef Benali', 'youssef@gmail.com', '$2y$10$qV./KArCrZ3XWDeRbFIaEuOgjk3gCUz5WEzMv.isX3QC3n0jJZjz.'),
    (5, 2, 'Meryem Tazi', 'meryem@gmail.com', '$2y$10$qV./KArCrZ3XWDeRbFIaEuOgjk3gCUz5WEzMv.isX3QC3n0jJZjz.'),
    (6, 3, 'Nadia El Amrani', 'nadia@gmail.com', '$2y$10$qV./KArCrZ3XWDeRbFIaEuOgjk3gCUz5WEzMv.isX3QC3n0jJZjz.'),
    (7, 4, 'Hanae Amrani', 'visiteur@gmail.com', '$2y$10$qV./KArCrZ3XWDeRbFIaEuOgjk3gCUz5WEzMv.isX3QC3n0jJZjz.');

INSERT INTO room_type (id, label) VALUES
    (1, 'Chambre Classique'),
    (2, 'Chambre Supérieure'),
    (3, 'Suite Atlas');

INSERT INTO floor (id, label) VALUES
    (1, 'Rez-de-chaussée'),
    (2, 'Premier étage'),
    (3, 'Deuxième étage');

INSERT INTO room_status (id, label) VALUES
    (1, 'Disponible'),
    (2, 'Occupée'),
    (3, 'Réservée'),
    (4, 'Nettoyage'),
    (5, 'Maintenance');

INSERT INTO furniture (id, label) VALUES
    (1, 'Lit double'),
    (2, 'Bureau'),
    (3, 'Fauteuil'),
    (4, 'Armoire'),
    (5, 'Canapé'),
    (6, 'Table basse'),
    (7, 'Balcon aménagé'),
    (8, 'Baignoire');

INSERT INTO room (id, number, room_type_id, floor_id, room_status_id, image) VALUES
    (1, 101, 1, 1, 2, 'room1.jpg'),
    (2, 102, 1, 1, 1, 'room2.jpg'),
    (3, 103, 2, 1, 3, 'room3.jpg'),
    (4, 104, 1, 1, 4, 'room1.jpg'),
    (5, 201, 2, 2, 2, 'room4.jpg'),
    (6, 202, 1, 2, 1, 'room2.jpg'),
    (7, 203, 3, 2, 1, 'room5.jpg'),
    (8, 204, 2, 2, 5, 'room3.jpg'),
    (9, 301, 1, 3, 2, 'room1.jpg'),
    (10, 302, 2, 3, 1, 'room4.jpg'),
    (11, 303, 3, 3, 1, 'room6.jpg'),
    (12, 304, 1, 3, 3, 'room2.jpg');

INSERT INTO room_furniture (room_id, furniture_id) VALUES
    (1, 1), (1, 2), (1, 4),
    (2, 1), (2, 2), (2, 4),
    (3, 1), (3, 3), (3, 7),
    (4, 1), (4, 2), (4, 4),
    (5, 1), (5, 2), (5, 8),
    (6, 1), (6, 2), (6, 4),
    (7, 1), (7, 5), (7, 6), (7, 7),
    (8, 1), (8, 3), (8, 8),
    (9, 1), (9, 2), (9, 4),
    (10, 1), (10, 2), (10, 7),
    (11, 1), (11, 5), (11, 6), (11, 8),
    (12, 1), (12, 2), (12, 4);

INSERT INTO client (id, name, phone) VALUES
    (1, 'Amine El Fassi', '+212 6 12 34 56 78'),
    (2, 'Camille Laurent', '+33 6 45 12 90 31'),
    (3, 'Yasmine Chraïbi', '+212 6 65 43 21 09'),
    (4, 'Hugo Martin', '+33 7 11 22 33 44'),
    (5, 'Sara El Idrissi', '+212 6 77 88 99 10'),
    (6, 'Nabil Rahmani', '+212 6 24 68 13 57');

INSERT INTO reservation (room_id, client_id, user_id, date_start, date_end) VALUES
    (1, 1, 1, date('now', '-2 days'), date('now', '+1 day')),
    (3, 2, 4, date('now'), date('now', '+3 days')),
    (5, 3, 2, date('now', '-1 day'), date('now')),
    (9, 4, 4, date('now', '-3 days'), date('now', '+2 days')),
    (12, 5, 5, date('now', '+1 day'), date('now', '+4 days')),
    (2, 6, 1, date('now', '+7 days'), date('now', '+9 days'));

COMMIT;
