# TP1 - Premiers pas avec Laravel

## Exercice 2 : Exploration du projet

### Question 1 : Route de la page d'accueil
La route `/` est définie dans le fichier `routes/web.php`. Elle utilise la méthode GET et retourne la vue `welcome`, qui correspond à la page d'accueil de l'application.

### Question 2 : Configuration de la base de données
La variable `DB_CONNECTION` dans le fichier `.env` possède la valeur `sqlite`. L'application utilise donc SQLite comme système de gestion de base de données.

### Question 3 : Nombre de migrations
Le dossier `database/migrations` contient 3 fichiers de migration.

### Question 4 : Champs Fillable
Le modèle `User`, dans le fichier `app/Models/User.php`, contient les champs suivants : `name`, `email` et `password`.

