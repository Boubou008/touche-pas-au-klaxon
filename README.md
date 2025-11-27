# Touche pas au Klaxon

Application interne permettant de publier et consulter les trajets inter-sites afin de favoriser le covoiturage entre employés.

## Fonctionnalités principales

- Consultation des trajets disponibles (sans connexion)
- Connexion employé / administrateur
- Création, modification et suppression de trajets (auteur uniquement)
- Gestion des agences (administrateur)
- Accès à un tableau de bord admin
- Tests unitaires PHPUnit
- Analyse statique PHPStan
- Architecture MVC propre et documentée

## Installation

1. Cloner le dépôt :
```
git clone https://github.com/Boubou008/touche-pas-au-klaxon.git
```

2. Installer les dépendances :
```
composer install
```

3. Importer la base :
- `database/schema.sql`
- `database/seed.sql`

4. Configurer la base dans `config/db.php`.

5. Lancer le serveur :
```
php -S localhost:8000 -t public

6. Lien du site

- http://localhost:8000/

```

## Comptes de test

### Administrateur
Email : alexandre.martin@email.fr  
Mot de passe : Test1234!

### Utilisateur
Email : sophie.dubois@email.fr  
Mot de passe : Test1234!

## Tests unitaires

```
vendor/bin/phpunit
```

## Analyse PHPStan

Utiliser la version `phpstan.phar` :
```
php phpstan.phar analyse
```

## MCD / MLD

### MCD (Inserer en PNG dans le PDF)

🟦 MCD – Modèle Conceptuel de Données (version Google Docs)

1. Entité EMPLOYE

Attribut	Type	Rôle
id_employe	Identifiant	PK
nom	Texte	
prenom	Texte	
email	Texte	UNIQUE
mot_de_passe	Texte (hash)	
telephone	Texte	
is_admin	Booléen	

2. Entité AGENCE

Attribut	Type	Rôle
id_agence	Identifiant	PK
ville	Texte	

3. Entité TRAJET

Attribut	Type	Rôle
id_trajet	Identifiant	PK
gdh_depart	DateTime	
gdh_arrivee	DateTime	
nb_places_total	Entier	
nb_places_dispo	Entier	
id_agence_depart	Référence	FK → AGENCE.id_agence
id_agence_arrivee	Référence	FK → AGENCE.id_agence
id_propose_par	Référence	FK → EMPLOYE.id_employe


### MLD (textuel)

🟥 MLD – Modèle Logique de Données 

Table : EMPLOYE
EMPLOYE (
    id_employe       INT AUTO_INCREMENT PRIMARY KEY,
    nom              VARCHAR(100) NOT NULL,
    prenom           VARCHAR(100) NOT NULL,
    email            VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe     VARCHAR(255) NOT NULL,
    telephone        VARCHAR(20),
    is_admin         TINYINT(1) DEFAULT 0
);

Table : AGENCE
AGENCE (
    id_agence    INT AUTO_INCREMENT PRIMARY KEY,
    ville        VARCHAR(100) NOT NULL
);
Table : TRAJET
TRAJET (
    id_trajet           INT AUTO_INCREMENT PRIMARY KEY,
    id_agence_depart    INT NOT NULL,
    id_agence_arrivee   INT NOT NULL,
    gdh_depart          DATETIME NOT NULL,
    gdh_arrivee         DATETIME NOT NULL,
    nb_places_total     INT NOT NULL,
    nb_places_dispo     INT NOT NULL,
    id_propose_par      INT NOT NULL,

    FOREIGN KEY (id_agence_depart) REFERENCES AGENCE(id_agence),
    FOREIGN KEY (id_agence_arrivee) REFERENCES AGENCE(id_agence),
    FOREIGN KEY (id_propose_par) REFERENCES EMPLOYE(id_employe)
);