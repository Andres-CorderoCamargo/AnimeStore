# CONTRIBUTIONS — ABDOURAHIMI Souhayb

**Nom et prénom :** ABDOURAHIMI Souhayb

### Fonctionnalité 1 : Initialisation et configuration du projet

**Ce que j'ai personnellement réalisé :**

J'ai participé à la mise en place de la structure du projet et à sa configuration. J'ai notamment ajouté les fichiers de configuration d'exemple pour la connexion à la base de données et les paramètres du site.

J'ai fait attention à ne pas envoyer les vrais identifiants MySQL ni les informations confidentielles sur GitLab, en utilisant le fichier `.gitignore`.

J'ai également participé à l'organisation du dépôt Git pour que les différents membres du groupe puissent ajouter leurs parties progressivement.

**Principaux fichiers :**
- `.gitignore`
- `.htaccess`
- `ConfigurationBaseDeDonnees.ini.example`
- `ConfigurationSite.ini.example`

### Fonctionnalité 2 : Architecture MVC et repositories génériques

**Ce que j'ai personnellement réalisé :**

En reprenant la structure vue pendant les TD de PHP, j'ai intégré l'architecture MVC du projet. Elle permet de séparer les contrôleurs, les modèles et les vues afin de mieux organiser le code.

Je me suis occupé de l'intégration du contrôleur frontal, qui récupère les actions demandées par l'utilisateur et les redirige vers les contrôleurs correspondants.

J'ai également ajouté les classes génériques `AbstractRepository` et `AbstractDataObject`, qui permettent d'éviter de répéter certaines parties du code pour chaque entité.

La compréhension du fonctionnement des repositories génériques et du chargement automatique des classes m'a demandé de reprendre les TD. J'ai également utilisé l'IA pour m'aider à comprendre les relations entre les différentes classes et vérifier leur intégration.

**Principaux fichiers :**
- `web/controleurFrontal.php`
- `src/Controleur/ControleurGenerique.php`
- `src/Modele/DataObject/AbstractDataObject.php`
- `src/Modele/Repository/AbstractRepository.php`
- `src/Modele/Repository/ConnexionBaseDeDonnees.php`
- `src/Lib/Psr4AutoloaderClass.php`
- `src/vue/vueGenerale.php`

### Fonctionnalité 3 : Panier, sessions et cookies

**Ce que j'ai personnellement réalisé :**

J'ai intégré le contrôleur du panier et les classes permettant de gérer les sessions et les cookies, en m'appuyant principalement sur le TD7.

L'objectif était que les visiteurs puissent ajouter des mangas au panier, consulter son contenu et supprimer des produits, même sans être connectés.

J'ai également ajouté la vue qui affiche les produits sélectionnés et le montant du panier.

Une des difficultés était de comprendre comment conserver les données du panier entre les différentes pages sans les enregistrer directement dans la base de données.

Zakaria s'est occupé de la classe `Panier.php` et a ensuite participé à l'ajout de la gestion des quantités. De mon côté, j'ai intégré le contrôleur, les classes HTTP et la vue du panier.

J'ai utilisé les TD et l'aide de l'IA pour comprendre la gestion des sessions et vérifier que les différentes parties fonctionnaient ensemble.

**Principaux fichiers :**
- `src/Controleur/ControleurPanier.php`
- `src/Modele/HTTP/Session.php`
- `src/Modele/HTTP/Cookie.php`
- `src/vue/panier/liste.php`

### Fonctionnalité 4 : Commandes et historique des achats

**Ce que j'ai personnellement réalisé :**

J'ai intégré la partie permettant aux utilisateurs connectés de valider leur panier et de retrouver leurs commandes précédentes.

Pour cela, j'ai ajouté le contrôleur des commandes, le modèle `Commande` et le repository correspondant.

Lorsqu'un utilisateur valide son panier, les informations de la commande et les produits concernés sont enregistrés dans la base de données. Le panier est ensuite vidé.

J'ai également ajouté les vues permettant de consulter l'historique des commandes et le détail d'une commande, avec les mangas achetés et leurs montants.

La partie la plus difficile était de comprendre comment associer une commande à plusieurs produits dans la base de données, tout en vérifiant que chaque utilisateur ne puisse consulter que ses propres commandes.

Je me suis appuyé sur les méthodes vues en TD et sur l'IA pour comprendre certaines requêtes SQL et vérifier le fonctionnement général.

**Principaux fichiers :**
- `src/Controleur/ControleurCommande.php`
- `src/Modele/DataObject/Commande.php`
- `src/Modele/Repository/CommandeRepository.php`
- `src/vue/commande/liste.php`
- `src/vue/commande/detail.php`

### Fonctionnalité 5 : Base de données et scripts de test

**Ce que j'ai personnellement réalisé :**

J'ai ajouté le script SQL permettant de créer les tables nécessaires au fonctionnement de Boutique Manga et de les remplir avec des données de démonstration.

Il contient notamment les tables des utilisateurs, des produits, des commandes et des produits associés aux commandes.

J'ai également ajouté les scripts permettant d'initialiser les comptes de démonstration et de vérifier certaines bibliothèques PHP du projet.

Après une modification du panier pour gérer plusieurs exemplaires d'un même manga, un test automatique ne fonctionnait plus, car il attendait encore l'ancien format des données.

J'ai identifié cette différence et adapté les assertions du test pour vérifier le nouveau fonctionnement, sans modifier la classe `Panier.php` de Zakaria.

J'ai utilisé l'IA pour comprendre les messages d'erreur, notamment ceux des tests PHP, et pour m'aider à vérifier les corrections.

**Principaux fichiers :**
- `sql/installation.sql`
- `scripts/initialiserComptesDemo.php`
- `scripts/testerLibrairies.php`

### Fonctionnalité 6 : Intégration, tests et déploiement du site

**Ce que j'ai personnellement réalisé :**

J'ai également participé à l'intégration des différentes parties développées par les membres du groupe.

J'ai configuré le projet pour le tester localement avec Docker, PHP et Apache. J'ai vérifié le fonctionnement du catalogue, du panier, des commandes, de l'historique et de l'authentification.

J'ai ensuite déployé le site sur le serveur webinfo de l'IUT, en utilisant SSH et `rsync`.

J'ai configuré la connexion à la base de données et les paramètres du site sur le serveur, sans publier les fichiers contenant les identifiants confidentiels.

J'ai réalisé plusieurs tests directement sur webinfo, notamment l'inscription d'un utilisateur, la validation de son adresse e-mail avec YOPmail, la connexion, la gestion du panier et l'historique des achats.

L'IA m'a notamment aidé à comprendre certaines erreurs de configuration, à utiliser les commandes Linux et Docker et à préparer les vérifications de déploiement.

**Principaux fichiers et éléments concernés :**
- `web/controleurFrontal.php`
- `src/Configuration/`
- `sql/installation.sql`
- `scripts/testerLibrairies.php`
- Configuration Docker locale
- Déploiement sur le serveur webinfo

### Utilisation de l'intelligence artificielle

J'ai utilisé principalement ChatGPT pour m'accompagner dans certaines étapes du projet, notamment pour comprendre l'architecture MVC, les repositories, les sessions, les requêtes SQL, les tests PHP et les problèmes rencontrés pendant le déploiement.

L'IA m'a également aidé à structurer certaines parties du code, à expliquer les erreurs et à proposer des corrections.

Je me suis appuyé sur les TD pour comprendre les fonctionnalités intégrées, et j'ai effectué des vérifications et des tests afin de m'assurer du fonctionnement du projet.
