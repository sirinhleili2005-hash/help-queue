## Exercice 2 – Question 2

**1. Quelle est la réponse pour `/tickets/999` ?**

Le serveur retourne une erreur 404 Not Found, car aucun ticket portant l'identifiant 999 n'existe dans la base de données.

**2. Quelle partie du code recherche le ticket ?**

C'est l'Implicit Model Binding dans la méthode `show(Ticket $ticket)`. Laravel recherche automatiquement le ticket à partir de son identifiant.

## Exercice 3 – Question 3

La page retourne une erreur 500 Internal Server Error avec le message "Route [tickets.store] not defined".

La route `tickets.store` n'existe pas encore. Le formulaire essaie de générer son URL avec `route('tickets.store')`, mais cette route sera créée dans l'exercice suivant.
