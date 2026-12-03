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
## Exercice 3 : Une première route

### Question 2
Le code d'erreur obtenu est **404 (Not Found)**, car la route `/helo` n'existe pas dans le fichier `routes/web.php`. La route correcte est `/hello`.

## Exercice 4 : Une route avec un paramètre

### Question 3
La deuxième adresse `/hello/a/b` ne fonctionne pas parce que la route `/hello/{name}` accepte un seul paramètre (`name`). L'adresse contient deux segments (`a` et `b`), donc Laravel ne trouve aucune route correspondante et retourne une erreur 404.
## Exercice 5 : Une première vue Blade

### Question 4

Lorsque je teste l'URL `/hello/<marquee>Bob`, le navigateur affiche `<marquee>` comme du texte au lieu de l'interpréter comme une balise HTML.

On peut en déduire que la syntaxe `{{ }}` de Blade échappe automatiquement les caractères HTML. Cela permet de sécuriser l'affichage et de réduire les risques d'attaques XSS.
### Question 5
La table `tickets` contient **7 colonnes** : `id`, `name`, `topic`, `description`, `status`, `created_at` et `updated_at`.

Les colonnes `created_at` et `updated_at` sont générées par Laravel grâce à la ligne `$table->timestamps();`. La colonne `id` est créée grâce à `$table->id();`.
### Question 6
Illuminate\Database\Eloquent\MassAssignmentException: Add [name] to fillable property to allow mass assignment on [App\Models\Ticket].


### Question 7

Mon ticket porte le numéro **4** dans la liste, car il a été ajouté après les trois premiers tickets. La liste est triée par date de création croissante grâce à `orderBy('created_at')`, donc mon ticket apparaît en quatrième position.

## Questions de fin de TP

### Question 1 — Parcours d'une requête

Lorsque l'utilisateur ouvre la page `/tickets`, la requête passe par les étapes suivantes :

1. Le fichier `public/index.php` reçoit la requête.
2. Le fichier `routes/web.php` reconnaît l'URL `/tickets`.
3. La méthode `index()` du `TicketController` est appelée.
4. Le contrôleur utilise le modèle `Ticket` pour récupérer les tickets depuis la base de données.
5. La vue `resources/views/tickets/index.blade.php` affiche les tickets.
6. Cette vue utilise le layout `resources/views/layouts/app.blade.php`.
7. Laravel renvoie la page HTML au navigateur.

### Question 2 — Migration

Une migration est un fichier qui permet de créer ou de modifier la structure de la base de données à l'aide du code PHP. Elle est préférable à la création manuelle des tables, car elle permet de garder une trace des modifications, de les partager avec l'équipe et de reproduire la même structure sur plusieurs environnements.

### Question 3 — Mass Assignment et fillable

L'appel `Ticket::create()` a échoué parce que Laravel protège les modèles contre l'affectation massive des attributs. Les champs utilisés lors de la création doivent être autorisés dans la propriété `$fillable` du modèle `Ticket`. Après avoir ajouté les champs nécessaires à `$fillable`, la création des tickets fonctionne correctement.
