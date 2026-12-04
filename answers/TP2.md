## Exercice 2 ï¿½ Question 2

**1. Quelle est la rï¿½ponse pour `/tickets/999` ?**

Le serveur retourne une erreur 404 Not Found, car aucun ticket portant l'identifiant 999 n'existe dans la base de donnï¿½es.

**2. Quelle partie du code recherche le ticket ?**

C'est l'Implicit Model Binding dans la mï¿½thode `show(Ticket $ticket)`. Laravel recherche automatiquement le ticket ï¿½ partir de son identifiant.

## Exercice 3 ï¿½ Question 3

La page retourne une erreur 500 Internal Server Error avec le message "Route [tickets.store] not defined".

La route `tickets.store` n'existe pas encore. Le formulaire essaie de gï¿½nï¿½rer son URL avec `route('tickets.store')`, mais cette route sera crï¿½ï¿½e dans l'exercice suivant.
## Exercice 4 ï¿½ Question 4

En principe, si on supprime la directive `@csrf` du formulaire, Laravel doit refuser l'envoi du formulaire et retourner une erreur **419 Page Expired**.

La directive `@csrf` gï¿½nï¿½re un jeton de sï¿½curitï¿½ qui protï¿½ge l'application contre les attaques de type **Cross-Site Request Forgery (CSRF)**.

Cependant, lors de mon test, le formulaire a ï¿½tï¿½ acceptï¿½ mï¿½me sans cette directive et un nouveau ticket a ï¿½tï¿½ ajoutï¿½. Ce comportement indique que la vï¿½rification CSRF n'a pas bloquï¿½ cette requï¿½te dans ma configuration actuelle.
## Exercice 5 – Question 5

Après avoir rempli uniquement le champ « Your name » avec « Sirin » et envoyé le formulaire sans choisir de sujet, un message d'erreur apparaît pour le champ « Topic ».

Le nom « Sirin » reste affiché dans le formulaire grâce à la fonction `old('name')` utilisée dans le fichier `create.blade.php`. Cette fonction permet de récupérer l'ancienne valeur saisie après une erreur de validation, afin que l'utilisateur ne soit pas obligé de la saisir à nouveau.
## Exercice 5 – Question 6

La validation côté serveur est indispensable, même si le formulaire propose une liste de choix limitée, car un utilisateur peut modifier les données envoyées depuis son navigateur.

La règle `Rule::in(Ticket::TOPICS)` vérifie que le sujet envoyé appartient réellement à la liste des sujets autorisés. Cela empêche l'enregistrement de valeurs non autorisées, comme « Cooking ».
## Exercice 6 – Question 7

Dans le code source HTML, on remarque que le formulaire de suppression utilise deux champs cachés :

- `_token` : généré par la directive `@csrf`, il protège l'application contre les attaques CSRF.
- `_method` : généré par la directive `@method('DELETE')`, il permet d'envoyer une requête DELETE, car les formulaires HTML classiques ne prennent en charge que GET et POST.

Ces champs permettent de sécuriser et de gérer correctement la suppression d'un ticket.

## Exercice 7 – Question 8

La commande `php artisan route:list --path=tickets` affiche les cinq routes utilisées pour gérer les tickets : index, create, store, show et destroy.
La commande affiche les mêmes cinq routes qu'avant. La différence est que les routes sont maintenant déclarées avec une seule instruction `Route::resource`, au lieu de cinq instructions séparées. Laravel génère automatiquement les routes et les associe aux méthodes correspondantes du contrôleur.
