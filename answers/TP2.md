## Exercice 2 – Question 2

**1. Quelle est la réponse pour `/tickets/999` ?**

Le serveur retourne une erreur 404 Not Found, car aucun ticket portant l'identifiant 999 n'existe dans la base de données.

**2. Quelle partie du code recherche le ticket ?**

C'est l'Implicit Model Binding dans la méthode `show(Ticket $ticket)`. Laravel recherche automatiquement le ticket à partir de son identifiant.
