# Journal de Développement DEVLOG - Store Manager

## Phase 1 : Initialisation, Modélisation et Connexion

### Ce qui a été mis en place

#### Diagrammes
Réalisation des diagrammes de cas d'utilisation répartis en 4 fichiers puml et du diagramme de classe complet dans le dossier docs.

#### Scripts SQL de Base
Création de schema.sql pour PostgreSQL et de schema_sqlite.sql pour SQLite avec définition des clés primaires, clés étrangères et contraintes NOT NULL, CHECK.

#### Classe de Centralisation
Création de src/core/database.php utilisant le pattern Singleton pour garantir une instance unique de connexion.

#### Entités POO
Création des 11 classes métiers dans src/Model/Entity/ (Role, Personnel, Client, Fournisseur, Produit, Commande, LigneCommande, Dette, Paiement, Approvisionnement, LigneApprovisionnement) avec leurs constructeurs magiques, getters et setters.

### Les Difficultés Rencontrées et Solutions Phase 1

#### Incompatibilité de syntaxe entre SGBD
Certaines fonctionnalités de PostgreSQL ne s'écrivaient pas de la même manière sous SQLite.
Solution : Adaptation minutieuse et séparation en deux scripts distincts pour rendre la structure compatible avec les deux systèmes.

#### Ordre de création des tables
Blocages fréquents lors de l'exécution à cause des dépendances des clés étrangères. Une table enfant ne peut pas être créée avant sa table parente.
Solution : Réorganisation rigoureuse de l'ordre d'écriture et d'exécution des requêtes de création.

#### Apprentissage du Pattern Singleton
Difficulté initiale à comprendre la logique technique derrière les propriétés ou méthodes static et le constructeur passé en private.
Solution : Décomposition claire de la classe Database par responsabilité unique. La méthode getInstance gère le Singleton, le constructeur gère PostgreSQL, et la méthode connectSQLite gère le fallback.

#### Concepts avancés de PHP
Confusion entre self (référence à la classe actuelle) et this (représentation de l'objet actuel), ainsi que l'utilisation du type nullable ?Database.
Solution : Assimilation théorique et application pratique. Le point d'interrogation permet d'accepter la valeur null avant le premier appel à la méthode getInstance.

Ce document récapitule toutes les modifications apportées aux  entités, notamment la suppression complète des ID comme vous l'aviez dit , la liste détaillée de vos logiques et validations métier centralisées dans les constructeurs, ainsi que la simplification de vos setters vidés de toute logique complexe.
nous avons aussi implementer quelque logiques metiers mais aussi des methodes metiers comme les getters qui permet de recuper la valeur d'un attribut et aussi des setters qui ser de modification comme le prix de vente supérieur au prix d'achat pour le Produit, ou le montant restant inférieur au montant initial pour la Dette.

