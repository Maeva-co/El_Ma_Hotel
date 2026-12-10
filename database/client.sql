CREATE TABLE client (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL
);

-- Reprise des clients existants
INSERT INTO client (name, phone)
SELECT DISTINCT client_name, client_number FROM reservation;

-- Nouvelle colonne (nullable : SQLite l'impose pour un ALTER avec clé étrangère)
ALTER TABLE reservation ADD COLUMN client_id INTEGER REFERENCES client(id);

UPDATE reservation SET client_id = (
    SELECT c.id FROM client c
    WHERE c.name = reservation.client_name AND c.phone = reservation.client_number
);

INSERT INTO client (name, phone)
SELECT DISTINCT client_name, client_number FROM reservation;

-- 2. Chaque réservation retrouve son client par un SELECT
UPDATE reservation SET client_id = (
    SELECT c.id FROM client c
    WHERE c.name = reservation.client_name
      AND c.phone = reservation.client_number
);

-- Suppression des anciennes colonnes (SQLite 3.35 ou plus récent)
ALTER TABLE reservation DROP COLUMN client_name;
ALTER TABLE reservation DROP COLUMN client_number;