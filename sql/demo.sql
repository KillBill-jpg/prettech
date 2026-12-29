set names utf8mb4;

delete from emprunt;
delete from emprunteur;
delete from materiel;
delete from categorie;

insert into categorie (id, libelle) values
(1, 'Portables'),
(2, 'Prise de vue'),
(3, 'Projection'),
(4, 'Réseau');

insert into materiel (id, categorie_id, reference, nom, description, date_achat, valeur, etat) values
(1, 1, 'ORD-01', 'MacBook Air M2', 'Portable 13 pouces pour le montage et le développement', '2024-10-14', 1099.00, 'en_service'),
(2, 1, 'ORD-02', 'Asus VivoBook 15', 'Portable 15 pouces, 16 Go de RAM', '2025-01-20', 649.00, 'en_service'),
(3, 1, 'ORD-03', 'Acer Aspire 5', 'Portable 15 pouces, clavier à remplacer', '2022-09-05', 579.00, 'en_reparation'),
(4, 2, 'VUE-01', 'Panasonic Lumix G100', 'Appareil hybride pour photo et vidéo', '2023-04-18', 599.00, 'en_service'),
(5, 2, 'VUE-02', 'GoPro Hero 12', 'Caméra d''action étanche avec trépied', '2024-05-27', 429.00, 'en_service'),
(6, 3, 'PRO-01', 'Optoma HD146X', 'Projecteur Full HD pour les salles de cours', '2023-11-06', 540.00, 'en_service'),
(7, 3, 'PRO-02', 'ViewSonic PA503S', 'Projecteur d''appoint, lampe grillée', '2020-02-11', 329.00, 'hors_service'),
(8, 4, 'RSX-01', 'Kit TP-Link Omada', 'Un switch 8 ports, une borne Wi-Fi et des câbles', '2024-12-02', 280.00, 'en_service'),
(9, 4, 'RSX-02', 'Kit MikroTik', 'Un routeur hAP et un testeur de câbles', '2025-03-24', 195.00, 'en_service');

insert into emprunteur (id, nom, prenom, email) values
(1, 'Martin', 'Léa', 'lea.martin@example.com'),
(2, 'Diallo', 'Moussa', 'moussa.diallo@example.com'),
(3, 'Nguyen', 'Claire', 'claire.nguyen@example.com');

insert into emprunt (id, materiel_id, emprunteur_id, date_emprunt, date_retour_prevue, date_retour) values
(1, 1, 1, date_sub(curdate(), interval 30 day), date_sub(curdate(), interval 20 day), date_sub(curdate(), interval 21 day)),
(2, 3, 2, date_sub(curdate(), interval 2 day), date_add(curdate(), interval 5 day), null),
(3, 4, 1, date_sub(curdate(), interval 15 day), date_sub(curdate(), interval 8 day), null),
(4, 8, 3, date_sub(curdate(), interval 10 day), date_sub(curdate(), interval 1 day), null);
