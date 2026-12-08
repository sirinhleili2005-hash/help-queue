# TP3 – Statuts et relations

## Exercice 1 – Cycle de vie d’un ticket

J’ai ajouté trois statuts possibles pour un ticket : `waiting`, `helping` et `done`.

La modification du statut se fait à travers une route et une méthode `update` dans le contrôleur. La validation utilise `Rule::in(Ticket::STATUSES)` pour empêcher l’utilisation d’un statut non autorisé.

Si on essaie d’utiliser un statut invalide comme `sleeping`, Laravel affiche une erreur de validation : `The selected status is invalid.`

## Exercice 2 – Scopes Eloquent

J’ai créé deux scopes dans le modèle `Ticket` :

- `waiting()` : récupère les tickets en attente.
- `helping()` : récupère les tickets en cours d’assistance.

La méthode `Ticket::waiting()->toSql()` retourne une requête SQL qui filtre les tickets selon leur statut.

Exemple de résultat :

```sql
select * from "tickets" where "status" = ? order by "id" asc
```

Le symbole `?` représente une valeur qui sera transmise séparément à la requête.

## Exercice 3 – Position dans la file

J’ai ajouté le calcul du nombre de tickets en attente avant le ticket sélectionné.

Pour mon test, le ticket de Sirine avait la position 9. Cela signifie qu’il y avait 8 tickets en attente avant lui.

## Exercice 4 – Table des sujets

J’ai créé une table `topics` pour organiser les tickets par sujet.

J’ai également ajouté la colonne `topic_id` dans la table `tickets`.

La relation entre les deux modèles est :

- Un sujet possède plusieurs tickets (`hasMany`).
- Un ticket appartient à un sujet (`belongsTo`).

Les sujets utilisés sont : Git, Laravel, Blade, Database et Setup.

## Exercice 5 – Affichage et création des tickets

J’ai modifié les vues pour afficher le nom du sujet associé à chaque ticket.

Dans le formulaire de création, j’ai ajouté une liste déroulante permettant de choisir un sujet.

La validation utilise la règle `exists:topics,id` pour vérifier que le sujet choisi existe dans la base de données.

Si on utilise un identifiant de sujet inexistant, Laravel affiche une erreur de validation.

## Exercice 6 – Pages des sujets

J’ai créé un `TopicController` et une route permettant d’afficher les tickets d’un sujet précis.

Par exemple, la page `/topics/2` affiche les tickets associés au sujet Laravel.

Lors de mon test, la page Laravel affichait un ticket.

## Exercice 7 – Réponse JSON

J’ai créé une route `/queue.json` qui retourne les tickets ayant le statut `waiting` au format JSON avec leur sujet associé.

J’ai testé cette route dans le navigateur et obtenu **8 tickets** dans le résultat de mon test.

Chaque ticket contient ses informations ainsi que les informations de son sujet, comme `id`, `name`, `created_at` et `updated_at`.

Le format JSON permet à d’autres applications, comme une application mobile, de récupérer et d’utiliser les données.

## Exercice 8 – README et installation

J’ai complété le fichier README avec les informations nécessaires pour installer et lancer le projet.

J’ai également testé le clonage de mon propre dépôt GitHub dans un autre dossier.

Après l’installation des dépendances, la configuration de la base de données et l’exécution des migrations et des seeders, l’application s’est lancée correctement.

Je n’ai pas effectué le test avec le dépôt d’un binôme.

## Conclusion

Ce TP m’a permis de comprendre la gestion des statuts, l’utilisation des scopes Eloquent, la création des relations entre les tables et l’utilisation du format JSON dans une application Laravel.