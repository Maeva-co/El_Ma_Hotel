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

INSERT INTO category (id, label) VALUES
(1, 'Skincare El Ma'),
(2, 'Bain et bien-être'),
(3, 'Minibar'),
(4, 'Épicerie malgache'),
(5, 'Artisanat'),
(6, 'Linge et accessoires');

-- Prix en Ariary (MGA)
INSERT INTO product (category_id, name, description, price, image) VALUES
(1, 'Crème visage El Ma Hotel', 'Crème hydratante au beurre de karité et à l''ylang-ylang, pot de 50 ml.', 55000, 'serviette.jpg'),
(1, 'Sérum éclat El Ma', 'Sérum à la vanille et à l''huile de baobab, flacon de 30 ml.', 68000, 'serviette.jpg'),
(1, 'Huile de massage El Ma', 'Huile corporelle parfumée à la vanille et au coco, flacon de 100 ml.', 38000, 'serviette.jpg'),
(1, 'Baume à lèvres El Ma', 'Baume nourrissant à la cire d''abeille.', 9000, 'serviette.jpg'),
(1, 'Lait corporel El Ma', 'Lait hydratant au monoï et à la vanille, tube de 200 ml.', 42000, 'serviette.jpg'),

(2, 'Savon artisanal miel et cannelle', 'Savon fait main, 100 g.', 12000, 'serviette.jpg'),
(2, 'Gel douche ylang-ylang', 'Flacon de 250 ml.', 18000, 'serviette.jpg'),
(2, 'Sels de bain à la lavande', 'Pot de 300 g.', 22000, 'serviette.jpg'),
(2, 'Bougie parfumée vanille', 'Bougie en cire végétale, pot en verre.', 30000, 'serviette.jpg'),

(3, 'Eau minérale 50 cl', NULL, 3000, 'serviette.jpg'),
(3, 'Soda', 'Canette de 33 cl.', 4000, 'serviette.jpg'),
(3, 'Three Horses Beer (THB)', 'Bière locale, bouteille de 33 cl.', 6000, 'serviette.jpg'),
(3, 'Chips de manioc', 'Sachet de 50 g.', 5000, 'serviette.jpg'),
(3, 'Noix de cajou grillées', 'Sachet de 80 g.', 8000, 'serviette.jpg'),

(4, 'Vanille de Madagascar', 'Trois gousses de vanille Bourbon en tube.', 35000, 'serviette.jpg'),
(4, 'Poivre sauvage Voatsiperifery', 'Pot de 40 g.', 20000, 'serviette.jpg'),
(4, 'Miel de litchi', 'Pot de 250 g.', 18000, 'serviette.jpg'),
(4, 'Chocolat noir malgache 70 %', 'Tablette de 100 g.', 14000, 'serviette.jpg'),
(4, 'Rhum arrangé vanille', 'Bouteille de 50 cl.', 45000, 'serviette.jpg'),

(5, 'Panier en raphia', 'Panier tressé à la main, taille moyenne.', 40000, 'serviette.jpg'),
(5, 'Sac en raphia', 'Sac de plage tissé à la main.', 55000, 'serviette.jpg'),
(5, 'Chapeau en paille', 'Chapeau tressé, taille unique.', 25000, 'serviette.jpg'),
(5, 'Boîte en bois de rose', 'Petite boîte sculptée à la main.', 48000, 'serviette.jpg'),

(6, 'Peignoir El Ma Hotel', 'Peignoir en coton brodé, taille unique.', 120000, 'serviette.jpg'),
(6, 'Serviette de plage', 'Serviette en coton, 90 x 160 cm.', 35000, 'serviette.jpg'),
(6, 'Sandales d''hôtel', 'Paire de sandales, taille unique.', 12000, 'serviette.jpg');

INSERT INTO stock (product_id, quantity, entry_date) VALUES
-- Skincare El Ma
(1, 30, '2026-12-01'),   -- Crème visage El Ma Hotel
(1, 20, '2026-12-08'),   -- réapprovisionnement
(2, 15, '2026-12-01'),   -- Sérum éclat
(3, 25, '2026-12-01'),   -- Huile de massage
-- Bain et bien-être
(6, 40, '2026-12-02'),   -- Savon miel et cannelle
(9, 12, '2026-12-02'),   -- Bougie vanille
-- Minibar
(10, 100, '2026-12-03'), -- Eau minérale
(12, 60, '2026-12-03'),  -- THB
(12, 24, '2026-12-09'),  -- réapprovisionnement
-- Épicerie malgache
(15, 20, '2026-12-04'),  -- Vanille de Madagascar
(17, 18, '2026-12-04'),  -- Miel de litchi
-- Artisanat
(20, 10, '2026-12-05'),  -- Panier en raphia
-- Linge et accessoires
(24, 8, '2026-12-05');   -- Peignoir

COMMIT;
