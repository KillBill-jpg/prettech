-- Jeu de données de démonstration.
-- Attention : vide les tables avant de les remplir.
SET NAMES utf8mb4;

DELETE FROM emprunt;
DELETE FROM emprunteur;
DELETE FROM materiel;
DELETE FROM categorie;

INSERT INTO categorie (id, libelle) VALUES
(1, 'Portables'),
(2, 'Prise de vue'),
(3, 'Projection'),
(4, 'Réseau');

INSERT INTO materiel (id, categorie_id, reference, nom, description, date_achat, valeur, etat) VALUES
(1, 1, 'ORD-01', 'MacBook Air M2', 'Portable 13 pouces pour le montage et le développement', '2024-10-14', 1099.00, 'en_service'),
(2, 1, 'ORD-02', 'Asus VivoBook 15', 'Portable 15 pouces, 16 Go de RAM', '2025-01-20', 649.00, 'en_service'),
(3, 1, 'ORD-03', 'Acer Aspire 5', 'Portable 15 pouces, clavier à remplacer', '2022-09-05', 579.00, 'en_reparation'),
(4, 2, 'VUE-01', 'Panasonic Lumix G100', 'Appareil hybride pour photo et vidéo', '2023-04-18', 599.00, 'en_service'),
(5, 2, 'VUE-02', 'GoPro Hero 12', 'Caméra d''action étanche avec trépied', '2024-05-27', 429.00, 'en_service'),
(6, 3, 'PRO-01', 'Optoma HD146X', 'Projecteur Full HD pour les salles de cours', '2023-11-06', 540.00, 'en_service'),
(7, 3, 'PRO-02', 'ViewSonic PA503S', 'Projecteur d''appoint, lampe grillée', '2020-02-11', 329.00, 'hors_service'),
(8, 4, 'RSX-01', 'Kit TP-Link Omada', 'Un switch 8 ports, une borne Wi-Fi et des câbles', '2024-12-02', 280.00, 'en_service'),
(9, 4, 'RSX-02', 'Kit MikroTik', 'Un routeur hAP et un testeur de câbles', '2025-03-24', 195.00, 'en_service');

INSERT INTO emprunteur (id, nom, prenom, email) VALUES
(1, 'Benoît', 'Inès', 'ines.benoit@example.com'),
(2, 'Ferreira', 'Hugo', 'hugo.ferreira@example.com'),
(3, 'Traoré', 'Awa', 'awa.traore@example.com'),
(4, 'Lemaire', 'Paul', 'paul.lemaire@example.com');

-- Dates calculées à partir du jour d'import : il y a toujours des retards à montrer.
INSERT INTO emprunt (id, materiel_id, emprunteur_id, date_emprunt, date_retour_prevue, date_retour) VALUES
-- rendus
(1, 1, 3, DATE_SUB(CURDATE(), INTERVAL 40 DAY), DATE_SUB(CURDATE(), INTERVAL 33 DAY), DATE_SUB(CURDATE(), INTERVAL 34 DAY)),
(2, 6, 4, DATE_SUB(CURDATE(), INTERVAL 12 DAY), DATE_SUB(CURDATE(), INTERVAL 9 DAY), DATE_SUB(CURDATE(), INTERVAL 9 DAY)),
-- en cours
(3, 2, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 4 DAY), NULL),
-- en retard
(4, 5, 2, DATE_SUB(CURDATE(), INTERVAL 18 DAY), DATE_SUB(CURDATE(), INTERVAL 11 DAY), NULL),
(5, 8, 4, DATE_SUB(CURDATE(), INTERVAL 9 DAY), DATE_SUB(CURDATE(), INTERVAL 2 DAY), NULL);
