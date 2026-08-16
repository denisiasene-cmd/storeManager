*   **Date et Heure :** Vendredi, 19h00 - 20h30
*   **Objectif :** Modélisation complète du système et gestion des droits d'accès.
*   **Livrables créés :
la realisation des diagrammes de usecase et de classe dans dans docs 
j'ai departager les diagrammes de useCase  et quatres fichier.puml et le diagramme de classe 




J'ai commencé par identifier les différentes tables nécessaires au fonctionnement de l'application ainsi que les relations entre elles. Ensuite, j'ai créé les scripts SQL permettant d'initialiser la base de données.

Deux scripts ont été prévus :
 `schema.sql` pour PostgreSQL ;
 `schema_sqlite.sql` pour SQLite.
J'ai également défini les clés primaires et les clés étrangères afin de représenter correctement les relations entre les tables. Des contraintes `NOT NULL` et `CHECK` ont également été ajoutées afin d'empêcher l'insertion de données invalides.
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



J'ai créé le fichier `src/core/database.php` afin de centraliser la gestion de la connexion à la base de données.
La classe `database` utilise le pattern **Singleton** afin de garantir qu'une seule instance de la classe soit créée pendant l'exécution de l'application.
La connexion à PostgreSQL est effectuée en priorité avec la base de données `store_manager`. Si la connexion PostgreSQL échoue, une exception `PDOException` est interceptée grâce à `try/catch` et l'application utilise automatiquement une base SQLite `erp.db`.
J'ai également créé une méthode privée `connectSQLite()` afin de séparer la gestion de la connexion SQLite du reste du code.
La méthode `getInstance()` permet de récupérer l'unique instance de `database`, tandis que `getConnection()` permet aux autres parties de l'application de récupérer la connexion PDO.
J'ai rencontré plusieurs difficultés lors de la mise en place de cette classe.
La première difficulté était de comprendre le fonctionnement du pattern Singleton. Il fallait comprendre pourquoi on utilise une propriété `static`, pourquoi le constructeur est `private` et pourquoi la méthode `getInstance()` est elle-même `static`.
J'ai également eu des difficultés à comprendre la différence entre `self` et `$this`. J'ai compris que `self` permet de faire référence à la classe actuelle, tandis que `$this` représente l'objet actuel.
Une autre difficulté concernait `?Database` dans la déclaration :
```php
private static ?database $instance = null;
```
J'ai dû comprendre que le `?` permet d'accepter soit un objet `database`, soit la valeur `null`. Cela permet d'initialiser l'instance à `null` avant sa première création.
J'ai également dû comprendre le rôle de `use PDO` et `use PDOException`. `PDO` permet de communiquer avec la base de données et `PDOException` permet de gérer les erreurs liées à PDO.
Enfin, j'ai rencontré des difficultés pour comprendre le fonctionnement du fallback SQLite et la construction du chemin vers le fichier `erp.db`.
Pour résoudre ces difficultés, j'ai décomposé la classe `Database` en plusieurs responsabilités.
 `getInstance()` gère le Singleton.
 `__construct()` tente la connexion PostgreSQL.
 `connectSQLite()` gère la connexion SQLite.
 `getConnection()` permet de récupérer la connexion PDO.
Le fonctionnement du fallback est basé sur un bloc `try/catch`. PostgreSQL est essayé en premier et, en cas d'échec, SQLite est automatiquement utilisé.


Cette phase consiste à créer les classes POO qui représentent les différentes tables de la base de données.

Les classes sont placées dans :

src/Model/Entity/

Les classes créées sont :

- Role
- Personnel
- Client
- Fournisseur
- Produit
- Commande
- LigneCommande
- Dette
- Paiement
- Approvisionnement
- LigneApprovisionnement

J'ai utilisé la méthode magique `__construct()` dans chaque classe afin d'initialiser les attributs de l'objet lors de sa création.

Le constructeur est appelé automatiquement lorsque j'utilise `new`.

Chaque classe possède son propre constructeur car chaque entité possède des attributs différents.

Par exemple, la classe `Role` possède `id` et `nom`, tandis que la classe `Produit` possède `id`, `nom`, `prixAchat`, `prixVente`, `quantiteStock` et `fournisseur`.

Le constructeur permet donc de créer directement un objet avec ses informations initialisées.

Exemple : $role = new Role(1, "Admin");


J'ai utilisé des méthodes `get` et `set` dans mes entités afin d'accéder et d'avoir la possibilite de modifier les attributs qui sont déclarés en `private`.

Comme les attributs sont privés, ils ne peuvent pas être directement utilisés depuis l'extérieur de la classe.

Les méthodes `get` permettent de récupérer la valeur d'un attribut.

Exemple :

```php
private string $nom;

public function getNom(): string
{
    return $this->nom;
}

Pourquoi j'ai pris la décision de supprimer et recréer tous mes tableaux :

Pendant mes manipulations sur le terminal, je me suis retrouvé face à un blocage invisible : la base de données refusait mes nouvelles insertions à cause de conflits d'historiques. Pour assainir l'environnement de développement avant d'attaquer la Phase 2, j'ai volontairement intégré des clauses `DROP TABLE IF EXISTS ... CASCADE` au début de mes scripts pour les raisons suivantes :
Élimination des résidus structurels :** Mes premiers essais contenaient de vieilles colonnes (comme `prix_vente`) qui n'étaient plus synchronisées avec notre nouvelle nomenclature officielle (`prix_vendeur`). Supprimer les tables a permis de nettoyer l'ancien squelette pour reconstruire à neuf.
*   **Réinitialisation des compteurs automatiques (ID) :** Sous PostgreSQL et SQLite, les colonnes incrémentales (`SERIAL` et `AUTOINCREMENT`) gardent en mémoire les numéros des lignes supprimées. Cela provoquait des collisions de clés primaires lors de l'injection du jeu d'essai. La purge complète a remis tous les compteurs d'identifiants à zéro.
*Désactivation temporaire des verrous relationnels :** En SQL, on ne peut pas modifier ou écraser une table parente si elle est liée à une table enfant par une clé étrangère. L'utilisation du mot-clé `CASCADE` a permis de briser proprement ces liaisons complexes pour réinjecter les données dans l'ordre parfait.




Pour éviter de mélanger mon code PHP avec mon code SQL, j'ai créé trois fichiers différents. Chaque fichier s'occupe d'une seule table.

ProduitRepository
Il s'occupe uniquement de la table **produits** :

 Je calcul la valeur en argent de tout mon stock.

 Je compte combien de modèles différents je vends.

 J'affiche la liste de mes articles de A à Z.

 Je gère la barre de recherche et la création de nouveaux articles.

### 2️⃣ Mon `ClientRepository`
Il s'occupe uniquement de la table 

clients
 Je liste tous mes acheteurs pour mon menu déroulant.

 Je retrouve un client directement grâce à son numéro de téléphone.

 J'enregistre les nouveaux clients avec leur limite de crédit.

 Mon FournisseurRepository
Il s'occupe uniquement de la table 

fournisseurs
 Je liste mes grossistes pour savoir chez qui j'achète mes marchandises.

 J'ajoute de nouveaux partenaires commerciaux dans le système.

Pour m'éviter de répéter le même code PDO partout, j'ai écrit 4 fonctions magiques dans ma classe `Database`. Elles s'occupent de tout sécuriser et de tout exécuter à ma place :

`query()`

 : Je l'utilise pour lire des données simples sans formulaire. Elle me renvoie soit une seule ligne (comme un total), soit toute la liste.

`prepare()`

 : C'est le garde du corps. Elle nettoie mes données pour bloquer définitivement les pirates informatiques (les injections SQL).
`executeQuery()`
* : C'est le mélange entre sécurité et lecture. Je l'utilise pour chercher une information précise venant d'un formulaire (comme un numéro de téléphone).
* **`executeUpdate()`** : Je l'utilise uniquement pour modifier la base de données (les `INSERT` et les `UPDATE`). Elle me renvoie le chiffre `1` pour me prouver que l'action a réussi.



Ce que j'ai réellement modifié et mis en place :ProduitRepository.php : J'ai codé les méthodes pour mes statistiques (getValeurTotale, getTotalreference) et les fonctions pour lister mes produits (getAllProduit, chercherProduit). Pour que mon service fonctionne, j'ai rajouté la méthode findById() pour lire un article via son ID et la méthode decrementerStock() pour modifier l'inventaire en base.ClientRepository.php : J'ai bien rangé mon fichier dans le dossier src\Model\Repository pour que mes dossiers soient cohérents. J'ai ajouté la méthode findById() pour charger tout le profil d'un client et vérifier ses droits au crédit.FournisseurRepository.php : J'ai corrigé mes colonnes d'insertion. J'ai enlevé la colonne adresse qui n'existait pas dans ma base et je l'ai remplacée par les vrais attributs de ma table SQL : email et password.Les difficultés que j'ai rencontrées et comment je les ai résolues :Erreur de colonne inexistante : Au début, mon dépôt fournisseur plantait parce qu'il cherchait une colonne adresse. J'ai réglé le problème en alignant mes paramètres PHP avec les vraies colonnes email et password de ma base.Erreur de chemin PHP (Failed to open stream) : Mon script de test ne trouvait pas mes fichiers parce que je cherchais dans src/Repository/ au lieu de src/Model/Repository/. J'ai corrigé tous mes require_once et mes use pour que tout redevienne cohérent.

Ce que j'ai réellement modifié et mis en place :src/Service/VenteService.php : J'ai fait le choix de tout regrouper dans un fichier unique pour que ça soit plus simple à gérer. J'y ai mis mes fonctions d'affichage (getListeClients, getListeProduits, getHistoriqueVentes) et ma grosse fonction transactionnelle validerVente().Sécurisation par transaction : Mon service gère maintenant le cycle complet de ma transaction avec l'objet PDO natif (beginTransaction, commit, rollBack) pour que mes données soient totalement protégées.Les difficultés que j'ai rencontrées et comment je les ai résolues :Ma mauvaise compréhension des Repositories : Au début, j'avais du mal à comprendre à quoi servaient les Repositories. J'ai compris que le Repository est juste un commis qui exécute le SQL sans réfléchir, et que mon Service est le cuisinier qui prend toutes les décisions métiers (les calculs et les vérifications).Erreur de stock insuffisant (disponible : 0, demandé : 2) : Mon premier test au terminal bloquait car il me disait que j'avais 0 produit en stock. J'ai résolu le bug en comprenant deux choses : ma classe Database renvoie des tableaux associatifs simples (j'ai donc manipulé $produit['quantite_stock'] au lieu d'un objet) et je devais utiliser le vrai ID de mon produit qui avait du stock en base.Bug sur lastInsertId() : Avec PostgreSQL, la récupération de l'ID de ma commande échouait. J'ai réglé ça en passant le nom exact de ma séquence de table (commandes_id_seq) à ma fonction PDO.Gestion du crédit et des dettes : J'ai relié le calcul des anciennes dettes de mon client (COALESCE(SUM(montant_restant), 0)) avec le montant de ma nouvelle vente. Si le total dépasse sa limite autorisée (comme les 150 000 F de mon client de test), la vente est bloquée. De plus, s'il y a un reste à payer, mon code crée automatiquement une ligne dans ma table dettes.
