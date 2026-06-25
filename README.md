# SmartBike 

## Présentation

SmartBike est un site web dynamique développé en PHP et MySQL.
Le site permet de présenter des vélos électriques connectés, de consulter les produits disponibles, de voir le détail d’un vélo, de passer une commande et de contacter l’entreprise.

Dans le cadre d’une demande d’évolution professionnelle, le projet a été enrichi avec une gestion utilisateur, un champ supplémentaire `animal préféré`, une bannière légale/RGPD dynamique et une sécurisation des formulaires.

## Objectif du projet

L’objectif du projet est de proposer une application web simple et fonctionnelle permettant :

* d’afficher des vélos depuis une base de données ;
* de consulter les informations détaillées d’un vélo ;
* d’envoyer une demande de commande ;
* d’envoyer un message via un formulaire de contact ;
* de créer un compte utilisateur ;
* de se connecter avec un email, un mot de passe et un animal préféré ;
* d’afficher des mentions légales et RGPD adaptées à l’état de connexion.

## Technologies utilisées

* HTML
* CSS
* PHP
* MySQL
* phpMyAdmin
* XAMPP
* Git / GitHub

## Fonctionnalités principales

### Pages publiques

* Page d’accueil
* Page produits
* Page détail d’un vélo
* Page à propos
* Page contact
* Page inscription
* Page connexion

### Gestion utilisateur

Le site permet à un utilisateur de créer un compte avec :

* nom ;
* prénom ;
* email ;
* mot de passe ;
* animal préféré.

Le mot de passe est protégé avec `password_hash()` lors de l’inscription, puis vérifié avec `password_verify()` lors de la connexion.

Le champ `animal_prefere` est utilisé comme information complémentaire lors de la connexion utilisateur.

### Footer légal et RGPD

Le footer contient une bannière avec les informations légales et RGPD.

La bannière s’adapte selon l’état de connexion :

* visiteur non connecté : affichage des informations générales sur la collecte des données ;
* utilisateur connecté : affichage des informations liées à l’espace utilisateur et au traitement des données du compte.

## Structure du projet

```text
smartbike/
├── index.php
├── produits.php
├── velo.php
├── commander.php
├── contact.php
├── apropos.php
├── inscription.php
├── connexion.php
├── deconnexion.php
├── db_connection.php
├── functions.php
├── header.php
├── footer.php
├── styles.css
├── smartbike.sql
└── images/
```

## Rôle des fichiers principaux

### `db_connection.php`

Ce fichier centralise la connexion à la base de données MySQL.

### `functions.php`

Ce fichier regroupe les fonctions communes utilisées dans plusieurs pages :

* démarrage de la session ;
* nettoyage des champs saisis ;
* vérification de connexion ;
* sécurisation de l’affichage avec `htmlspecialchars()` ;
* récupération du nom de l’utilisateur connecté.

### `header.php`

Ce fichier contient l’en-tête commun du site.
Il affiche le menu de navigation et adapte le contenu selon l’état de connexion de l’utilisateur.

### `footer.php`

Ce fichier contient le footer commun du site.
Il affiche les mentions légales et RGPD.
Le contenu est différent selon que l’utilisateur est connecté ou non.

### `inscription.php`

Cette page permet de créer un compte utilisateur.
Les champs sont contrôlés côté PHP avant l’insertion en base.

### `connexion.php`

Cette page permet à l’utilisateur de se connecter avec son email, son mot de passe et son animal préféré.

### `deconnexion.php`

Cette page permet de fermer la session utilisateur.

### `produits.php`

Cette page affiche les vélos enregistrés dans la base de données.

### `velo.php`

Cette page affiche le détail d’un vélo à partir de son identifiant.

### `commander.php`

Cette page permet d’envoyer une demande de commande pour un vélo.

### `contact.php`

Cette page permet d’envoyer un message de contact.

## Base de données

La base de données utilisée s’appelle :

```sql
smartbike
```

Tables principales :

```text
velos
commandes
contacts
utilisateurs
```

### Table `utilisateurs`

La table `utilisateurs` contient les informations nécessaires à la création et à la connexion d’un compte :

```sql
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    animal_prefere VARCHAR(100) NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Sécurité

Plusieurs mesures de sécurité ont été mises en place.

### Requêtes préparées

Les requêtes SQL utilisent `prepare()` et `bind_param()` afin d’éviter les injections SQL.

Exemple :

```php
$stmt = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
```

### Contrôle des champs

Les champs saisis par l’utilisateur sont vérifiés côté PHP :

* contrôle du format de l’email avec `filter_var()` ;
* contrôle des noms et prénoms ;
* vérification des champs obligatoires ;
* limitation de la taille des champs ;
* validation des identifiants numériques avec `FILTER_VALIDATE_INT`.

### Protection contre les injections HTML / XSS

Les données affichées sont protégées avec `htmlspecialchars()` via la fonction `e()` définie dans `functions.php`.

### Protection des mots de passe

Les mots de passe ne sont pas stockés en clair.
Ils sont hashés avec :

```php
password_hash()
```

Puis vérifiés avec :

```php
password_verify()
```

## Installation du projet

1. Copier le dossier `smartbike` dans :

```text
C:\xampp\htdocs\
```

2. Lancer XAMPP.

3. Démarrer :

```text
Apache
MySQL
```

4. Ouvrir phpMyAdmin.

5. Créer ou importer la base de données avec le fichier :

```text
smartbike.sql
```

6. Ouvrir le site dans le navigateur :

```text
http://localhost/smartbike/
```

## Pages à tester

```text
http://localhost/smartbike/
http://localhost/smartbike/produits.php
http://localhost/smartbike/inscription.php
http://localhost/smartbike/connexion.php
http://localhost/smartbike/contact.php
http://localhost/smartbike/commander.php
```

## Tests de sécurité réalisés

Des tests manuels peuvent être réalisés sur les formulaires.

### Test injection SQL

Exemple à tester dans un champ email :

```text
' OR '1'='1
```

Résultat attendu : la connexion doit échouer.

### Test XSS

Exemple à tester dans un champ message :

```html
<script>alert('test')</script>
```

Résultat attendu : le script ne doit pas s’exécuter.

## Évolutions réalisées

Dans le cadre de la demande professionnelle, les évolutions suivantes ont été étudiées et mises en œuvre :

1. ajout d’une bannière légale et RGPD sur toutes les pages ;
2. ajout du champ `animal_prefere` dans la gestion utilisateur ;
3. création des pages d’inscription et de connexion ;
4. adaptation du footer selon l’état de connexion ;
5. sécurisation des accès à la base de données ;
6. contrôle des champs de saisie côté PHP ;
7. protection contre les injections SQL et XSS.

## Améliorations possibles

Le projet pourrait être amélioré avec :

* un espace administrateur ;
* une gestion complète des commandes ;
* une page profil utilisateur ;
* une modification du mot de passe ;
* une suppression de compte ;
* une validation plus avancée des formulaires ;
* un audit de sécurité avec OWASP ZAP.

## Conclusion

SmartBike est un projet web dynamique permettant de mettre en pratique les compétences de développement PHP/MySQL.

Les évolutions ajoutées permettent de rapprocher le projet d’un contexte professionnel : gestion utilisateur, conformité RGPD, sécurisation des formulaires et meilleure organisation du code.
