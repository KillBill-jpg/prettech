set names utf8mb4;

delete from emprunt;
delete from emprunteur;
delete from materiel;
delete from categorie;

insert into categorie (id, libelle) values
(1, 'Ordinateurs portables'),
(2, 'Caméras'),
(3, 'Vidéoprojecteurs'),
(4, 'Kits réseau');

insert into materiel (id, categorie_id, reference, nom, description, date_achat, valeur, etat) values
(1, 1, 'PC-001', 'Dell Latitude 5440', 'Ordinateur portable 14 pouces, 16 Go de RAM', '2025-09-01', 1150.00, 'en_service'),
(2, 1, 'PC-002', 'Lenovo ThinkPad E14', 'Ordinateur portable 14 pouces, 8 Go de RAM', '2024-09-10', 890.00, 'en_reparation'),
(3, 1, 'PC-003', 'HP ProBook 450', 'Ordinateur portable 15 pouces, 16 Go de RAM', '2025-09-01', 990.00, 'en_service'),
(4, 2, 'CAM-001', 'Canon EOS M50', 'Appareil photo et caméra 4K', '2023-02-15', 620.00, 'en_service'),
(5, 2, 'CAM-002', 'Sony ZV-1', 'Caméra compacte pour vidéo', '2024-03-12', 700.00, 'en_service'),
(6, 3, 'VID-001', 'Epson EB-W52', 'Vidéoprojecteur WXGA', '2021-11-20', 480.00, 'hors_service'),
(7, 3, 'VID-002', 'BenQ MH560', 'Vidéoprojecteur Full HD', '2024-10-05', 560.00, 'en_service'),
(8, 4, 'RES-001', 'Kit réseau Cisco', 'Un routeur, un switch et des câbles RJ45', '2024-01-08', 350.00, 'en_service');

insert into emprunteur (id, nom, prenom, email) values
(1, 'Martin', 'Léa', 'lea.martin@example.com'),
(2, 'Diallo', 'Moussa', 'moussa.diallo@example.com'),
(3, 'Nguyen', 'Claire', 'claire.nguyen@example.com');

insert into emprunt (id, materiel_id, emprunteur_id, date_emprunt, date_retour_prevue, date_retour) values
(1, 1, 1, date_sub(curdate(), interval 30 day), date_sub(curdate(), interval 20 day), date_sub(curdate(), interval 21 day)),
(2, 3, 2, date_sub(curdate(), interval 2 day), date_add(curdate(), interval 5 day), null),
(3, 4, 1, date_sub(curdate(), interval 15 day), date_sub(curdate(), interval 8 day), null),
(4, 8, 3, date_sub(curdate(), interval 10 day), date_sub(curdate(), interval 1 day), null);
