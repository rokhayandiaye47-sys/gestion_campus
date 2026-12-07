 Gestion des Campus et du Matériel

 1. Présentation du projet

Gestion Campus est une application web développée en PHP permettant de gérer les campus et le matériel.

L'application propose également un système d'authentification avec différents profils d'utilisateurs afin de gérer les accès aux différentes interfaces.

 2. Fonctionnalités

- Authentification des utilisateurs.
- Création de comptes.
- Gestion des utilisateurs.
- Gestion des campus.
- Ajout, affichage, modification et suppression des campus.
- Gestion du matériel.
- Consultation et modification de l'état du matériel.
- Interfaces adaptées aux différents profils : administrateur, responsable et focal.

3. Technologies utilisées

- PHP
- HTML5
- CSS3
- MySQL
- PDO
- Git et GitHub

4. Structure du projet

gestion_campus/
│
├── configuation/
│   └── config.php
│
├── controller/
│   ├── campus/
│   ├── materiel/
│   └── users/
│
├── model/
│   └── connexion.php
│
├── public/
│   ├── ajout.css
│   ├── compte.php
│   └── index.php
│
└── views/
    ├── campus/
    ├── materiel/
    └── users/
```

 5. Installation du projet

1. Télécharger ou cloner le dépôt GitHub.
2. Placer le dossier dans le répertoire `www` de WAMP.
3. Démarrer les services Apache et MySQL.
4. Créer une base de données MySQL nommée `examenmvc`.
5. Importer le script SQL de la base de données.
6. Configurer les paramètres de connexion dans `model/connexion.php`.
7. Accéder à l'application depuis le navigateur.



Remarque : le script SQL de la base de données doit être fourni séparément s'il n'est pas présent dans le dépôt.

 6. Gestion du projet avec Git

Ce projet utilise Git pour le suivi des versions et GitHub pour l'hébergement du code source et la collaboration.

 7. Auteur

Nom : NDIAYE

Prénom : Rokhaya

Username GitHub : rok​​hayandiaye47-sys

Formation : Licence 3 Informatique de Gestion (L3 IAGE)

