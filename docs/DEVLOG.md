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

### Ce qui a été mis en place

#### Les 4 Fonctions de Confort Database.php
Pour éviter de répéter le même code PDO partout, 4 méthodes magiques centralisent, automatisent et sécurisent les requêtes :
 query : Lecture simple sans formulaire. Elle renvoie une seule ligne ou toute la liste selon le paramètre single.
 prepare : Elle prépare la requête et nettoie les données pour bloquer définitivement les injections SQL.
 executeQuery : Combinaison entre sécurité et lecture.
 executeUpdate : Dédiée uniquement aux modifications de données (INSERT, UPDATE, DELETE). Elle renvoie le nombre de lignes affectées.

####  Découpage des Repositories src/Model/Repository/
Afin d'isoler complètement le code SQL du code PHP, trois dépôts distincts ont été créés :
 ProduitRepository : S'occupe de la table produits. Calcule la valeur financière du stock, compte les modèles uniques de produits vendus, liste les articles de A à Z, gère la recherche, la méthode findById et la méthode decrementerStock.
 ClientRepository : S'occupe de la table clients. Liste les acheteurs pour les menus déroulants, retrouve un profil client par numéro de téléphone, enregistre les nouveaux clients et vérifie leurs droits ou limites de crédit via findById.
 FournisseurRepository : S'occupe de la table fournisseurs. Liste les grossistes partenaires et ajoute les nouveaux contacts commerciaux dans le système.

####  Logique Métier et Contrôleur POS
 src/Service/VenteService.php : Regroupement de toute la logique commerciale dans un fichier unique (affichage des listes produits et clients, historique des ventes et exécution sécurisée des transactions).
 POSController.php : Chef d'orchestre de la caisse tactile. Il reçoit les requêtes utilisateur et pilote le service de vente.
 views/pos/index.php : Interface graphique de l'écran de caisse tactile.

### Les Difficultés Rencontrées et Solutions Phase 2

#### 1. Le Syndrome de la Page Blanche sur le Contrôleur
 Problème : Grosse difficulté et beaucoup d'heures perdues à essayer de comprendre comment manipuler concrètement le fichier POSController.php. Blocage sur la manière de démarrer, d'organiser la logique et de découper les différentes actions de la caisse tactile.
 Solution : Compréhension du rôle strict d'un contrôleur dans l'architecture MVC. C'est un simple intermédiaire. Il ne manipule pas le SQL et ne fait pas de calculs métiers. Il réceptionne l'ordre de la vue tactile, appelle le Service pour exécuter les règles de gestion, puis renvoie la réponse.

#### 2. Confusion entre Service et Repository
 Problème : Difficulté à comprendre où placer le code et comment séparer la logique de décision des requêtes de base de données brutes.
 Solution : Clarification de la structure. Le Repository est un commis aveugle qui exécute les requêtes SQL sans réfléchir. Le Service est le cerveau qui prend les décisions métiers comme calculer les totaux, valider les règles de crédit ou déclencher les verrous.

#### 3. Verrous Relationnels en SQL lors des Tests
 Problème : Blocage invisible sur le terminal lors des essais d'insertion. La base de données refusait d'écraser ou de modifier les tables parentes à cause de conflits d'historiques et de liaisons strictes par clés étrangères. De plus, de vieilles colonnes comme prix_vente n'étaient plus synchronisées avec la nouvelle nomenclature officielle prix_vendeur.
 Solution : Intégration volontaire de clauses DROP TABLE IF EXISTS avec CASCADE au début des scripts. L'utilisation du mot-clé CASCADE a permis de briser proprement les liaisons complexes pour réinjecter les données de test à neuf dans l'ordre parfait.

#### 4. Erreurs de Colonnes Inexistantes et de Chemins PHP
Problème SQL : Le dépôt fournisseur plantait systématiquement en tentant d'insérer une colonne adresse supprimée de la structure de la base.
 Solution : Alignement rigoureux des paramètres PHP avec les vrais attributs de la table SQL comme email et password.
 Problème Chemins : Erreurs fatales du type Failed to open stream lors du lancement des scripts de test.
 Solution : Correction globale des instructions require_once et des clauses use suite au déplacement des fichiers depuis src/Repository/ vers le dossier unifié src/Model/Repository/.

#### 5. Gestion des Échecs et Stocks Insuffisants lors de la Vente
Problème : Risque critique de valider une vente sur un produit en rupture de stock ou de corrompre l'intégrité des données en cas de bug au milieu de l'enregistrement d'une liste de produits.
 Solution : Implémentation d'une vérification stricte des stocks dans le service de vente via la méthode decrementerStock. Sécurisation totale du cycle d'achat grâce aux Transactions SQL avec l'objet PDO natif (beginTransaction, commit, et bascule automatique en rollBack en cas d'exception pour tout annuler).

