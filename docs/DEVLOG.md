*   **Date et Heure :** Vendredi, 19h00 - 20h30
*   **Objectif :** Modélisation complète du système et gestion des droits d'accès.
*   **Livrables créés :
la realisation des diagrammes de usecase et de classe dans dans docs 
j'ai departager les diagrammes de useCase  et quatres fichier.puml et le diagramme de classe 




J'ai commencé par identifier les différentes tables nécessaires au fonctionnement de l'application ainsi que les relations entre elles. Ensuite, j'ai créé les scripts SQL permettant d'initialiser la base de données.

Deux scripts ont été prévus :

* `schema.sql` pour PostgreSQL ;
* `schema_sqlite.sql` pour SQLite.

J'ai également défini les clés primaires et les clés étrangères afin de représenter correctement les relations entre les tables. Des contraintes `NOT NULL` et `CHECK` ont également été ajoutées afin d'empêcher l'insertion de données invalides.

### Problèmes rencontrés

Pendant cette étape, j'ai rencontré plusieurs difficultés.

La première difficulté concernait les différences de syntaxe entre PostgreSQL et SQLite. Certaines fonctionnalités utilisées dans PostgreSQL ne peuvent pas être écrites exactement de la même manière dans SQLite. Il a donc fallu adapter le script pour chaque système de gestion de base de données.

J'ai également rencontré des problèmes avec les clés étrangères. Certaines tables dépendaient d'autres tables, ce qui m'a obligé à respecter un ordre précis lors de leur création. Une table qui contient une clé étrangère doit être créée après la table vers laquelle cette clé fait référence.

Une autre difficulté concernait les contraintes `CHECK`. Il fallait bien définir les conditions autorisées afin d'éviter que des valeurs incohérentes soient enregistrées dans la base de données.

J'ai aussi dû faire attention aux types de données utilisés, car certains types disponibles dans PostgreSQL ne sont pas directement équivalents dans SQLite. Cela m'a obligé à réfléchir à une structure compatible avec les deux systèmes.

Enfin, plusieurs vérifications ont été nécessaires pour m'assurer que les relations entre les tables étaient correctes et que les scripts pouvaient être exécutés sans provoquer d'erreurs.



Les contraintes `PRIMARY KEY`, `FOREIGN KEY`, `NOT NULL` et `CHECK` ont été vérifiées afin de garantir l'intégrité des données.

J'ai ensuite testé les scripts pour vérifier que les tables étaient correctement créées et que les relations entre elles fonctionnaient comme prévu.



Cette étape m'a permis de mieux comprendre la conception d'une base de données relationnelle, notamment l'utilisation des clés primaires, des clés étrangères et des contraintes.

J'ai également compris qu'un même modèle de données peut nécessiter des adaptations lorsqu'il doit fonctionner avec plusieurs SGBD. Cette étape m'a donc permis de mieux comprendre les différences entre PostgreSQL et SQLite et l'importance de tester les scripts SQL avant de poursuivre le développement de l'application.


  