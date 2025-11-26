-- AGENCES
INSERT INTO agence (nom, ville) VALUES
('Paris', 'Paris'),
('Lyon', 'Lyon'),
('Marseille', 'Marseille'),
('Toulouse', 'Toulouse'),
('Nice', 'Nice'),
('Nantes', 'Nantes'),
('Strasbourg', 'Strasbourg'),
('Montpellier', 'Montpellier'),
('Bordeaux', 'Bordeaux'),
('Lille', 'Lille'),
('Rennes', 'Rennes'),
('Reims', 'Reims');

-- EMPLOYES
INSERT INTO employe (nom, prenom, telephone, email, mot_de_passe, is_admin) VALUES
('Martin','Alexandre','0612345678','alexandre.martin@email.fr','Test1234!',1),
('Dubois','Sophie','0698765432','sophie.dubois@email.fr','Test1234!',0),
('Bernard','Julien','0622446688','julien.bernard@email.fr','Test1234!',0),
('Moreau','Camille','0611223344','camille.moreau@email.fr','Test1234!',0),
('Lefèvre','Lucie','0777889900','lucie.lefevre@email.fr','Test1234!',0),
('Leroy','Thomas','0655443322','thomas.leroy@email.fr','Test1234!',0),
('Roux','Chloé','0633221199','chloe.roux@email.fr','Test1234!',0),
('Petit','Maxime','0766778899','maxime.petit@email.fr','Test1234!',0),
('Garnier','Laura','0688776655','laura.garnier@email.fr','Test1234!',0),
('Dupuis','Antoine','0744556677','antoine.dupuis@email.fr','Test1234!',0),
('Lefebvre','Emma','0699887766','emma.lefebvre@email.fr','Test1234!',0),
('Fontaine','Louis','0655667788','louis.fontaine@email.fr','Test1234!',0),
('Chevalier','Clara','0788990011','clara.chevalier@email.fr','Test1234!',0),
('Robin','Nicolas','0644332211','nicolas.robin@email.fr','Test1234!',0),
('Gauthier','Marine','0677889922','marine.gauthier@email.fr','Test1234!',0),
('Fournier','Pierre','0722334455','pierre.fournier@email.fr','Test1234!',0),
('Girard','Sarah','0688665544','sarah.girard@email.fr','Test1234!',0),
('Lambert','Hugo','0611223366','hugo.lambert@email.fr','Test1234!',0),
('Masson','Julie','0733445566','julie.masson@email.fr','Test1234!',0),
('Henry','Arthur','0666554433','arthur.henry@email.fr','Test1234!',0);

-- TRAJETS
INSERT INTO trajet (
    id_agence_depart, id_agence_arrivee,
    gdh_depart, gdh_arrivee,
    nb_places_total, nb_places_dispo,
    id_propose_par
) VALUES
(1, 2, '2025-12-01 08:00:00', '2025-12-01 11:00:00', 4, 3, 1),
(2, 3, '2025-12-02 09:00:00', '2025-12-02 13:00:00', 3, 2, 2),
(9, 4, '2025-12-03 07:30:00', '2025-12-03 10:00:00', 5, 4, 3),
(10, 1, '2025-12-04 08:15:00', '2025-12-04 11:15:00', 4, 1, 5);
