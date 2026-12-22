# Boutique Manga — Projet Web R3.01 (BUT2 Informatique)

**Boutique Manga** est un site de commerce électronique.

## Accès au projet

- **Site déployé sur webinfo :** https://webinfo.iutmontp.univ-montp2.fr/~abdourahimis/BoutiqueManga/web/controleurFrontal.php
- **Dépôt GitLab de l'équipe :** https://gitlabinfo.iutmontp.univ-montp2.fr/devwebprojet/projet-php
- **Membres du groupe :** Souhayb Abdourahimi, Zakaria Bousihmad et Andrés Cordero-Camargo.

## Fonctionnalités

- **Catalogue :** consultation des mangas et de leurs détails (titre, auteur, prix, description et couverture) ; recherche par titre ou auteur.
- **Panier :** ajout, retrait et modification de la quantité des mangas, sans connexion obligatoire ; conservation en session ; calcul du total.
- **Comptes :** inscription, confirmation de l'adresse électronique, connexion/déconnexion, consultation, mise à jour et suppression de son compte.
- **Commandes :** validation du panier par un utilisateur connecté, enregistrement des produits commandés, vidage du panier, consultation de l'historique et du détail des commandes.
- **Administration :** création, modification et suppression de mangas ; administration des utilisateurs et de leurs rôles.
- **Interface :** couvertures illustrées, mise en page CSS, messages flash et redirections.
- **Sécurité :** contrôle des rôles et des accès, jetons CSRF, mots de passe hachés, configurations sensibles non versionnées et restrictions HTTP sur les répertoires privés.

La gestion des quantités et la recherche sont des fonctionnalités ajoutées.

## Organisation technique

| Dossier ou fichier | Rôle |
| --- | --- |
| `web/controleurFrontal.php` | Point d'entrée et routage des actions |
| `src/Controleur/` | Contrôleurs Produit, Utilisateur, Panier et Commande |
| `src/Modele/DataObject/` | Entités métier et `AbstractDataObject` |
| `src/Modele/Repository/` | Requêtes PDO/MySQL et `AbstractRepository` |
| `src/Modele/HTTP/` | Sessions et cookies |
| `src/Lib/` | Authentification, protection CSRF, panier, e-mails, images et messages flash |
| `src/vue/` | Vues PHP et `vueGenerale.php` |
| `ressources/` | Feuilles de style, images et logos |
| `sql/installation.sql` | Création des tables et données initiales de démonstration |
| `scripts/` | Initialisation des comptes de démonstration et tests des bibliothèques |

Le site utilise PHP, PDO et la base MySQL de l'IUT.

## Installation et configuration

**Prérequis :** un serveur HTTP Apache avec PHP et `pdo_mysql`, une base MySQL accessible et un système d'envoi d'e-mails pour les validations de compte.

1. Récupérer les sources du dépôt GitLab ou de l'archive Moodle.
2. Copier `src/Configuration/ConfigurationBaseDeDonnees.ini.example` en `src/Configuration/ConfigurationBaseDeDonnees.ini`, puis renseigner l'hôte, le port, la base, le login et le mot de passe MySQL.
3. Copier `src/Configuration/ConfigurationSite.ini.example` en `src/Configuration/ConfigurationSite.ini`, puis renseigner `poivre`, `url_absolue` et `debug = false` pour le déploiement.
4. Initialiser les données de démonstration à partir de `sql/installation.sql`
5. Dans un environnement avec `pdo_mysql` et la configuration active, exécuter `php scripts/initialiserComptesDemo.php` pour configurer les comptes de démonstration avec le `poivre` choisi. Ne pas exécuter ce script si les comptes existants doivent être préservés.
6. Accéder au site depuis le dossier `web/`, par exemple via le lien webinfo indiqué plus haut.

Les fichiers `.ini` réels contiennent des secrets et **ne sont jamais publiés sur GitLab ni inclus dans le ZIP Moodle**. Seuls leurs modèles `.ini.example` sont fournis. Sur webinfo, les e-mails de test doivent être envoyés vers une adresse `@yopmail.com` ; en local, Mailpit peut être utilisé pour intercepter les e-mails.

## Tests et vérifications

Les parcours suivants ont été vérifiés sur la version webinfo avant l'intégration finale des dernières améliorations :

- Affichage du catalogue, des images et des fiches de mangas.
- Panier accessible sans connexion : ajouts, quantités, suppression et conservation après actualisation.
- Inscription, réception d'un e-mail de validation sur YOPmail, activation, connexion et accès au profil.
- Validation d'une commande, consultation de son historique et de son détail après reconnexion.
- Refus de l'accès HTTP direct aux fichiers sensibles (`403` pour un fichier `.ini` et pour `sql/installation.sql`).

Un test PHP vérifie également les classes de session, panier et messages flash :

```bash
php -d zend.assertions=1 -d assert.exception=1 scripts/testerLibrairies.php
```

Après chaque modification, la recette fonctionnelle doit être rejouée, notamment pour l'administration, la recherche et la gestion des couvertures.

## Répartition du travail de l'équipe

Les éléments ci-dessous correspondent aux principaux modules présents dans l'historique Git.

| Membre | Contributions principales | Part estimée |
| --- | --- | --- |
| **Souhayb Abdourahimi** | Mise en place et configuration du dépôt ; socle MVC ; contrôleur frontal et repositories génériques ; contrôleur/vues du panier et classes HTTP ; commandes et historique ; SQL, tests et déploiement webinfo | **À compléter : 36 %** |
| **Zakaria Bousihmad** | CSS, logos et couvertures ; classes utilitaires de `src/Lib` ; quantités du panier ; recherche des mangas et ajout de couvertures | **À compléter : 32 %** |
| **Andrés Cordero-Camargo** | Catalogue et CRUD produits ; modèles et repositories Produit/Utilisateur ; contrôleurs et formulaires des utilisateurs ; évolutions de la gestion du panier | **À compléter : 32 %** |


## Utilisation de l'intelligence artificielle

Des assistants d'intelligence artificielle ont été utilisés pendant le projet comme aide à la compréhension des TD(surtout les derniers) et à la réalisation de certaines tâches : aide à la rédaction et à la correction de portions de code, compréhension d'erreurs PHP/SQL, adaptation des tests et préparation de la documentation.



## Contenu du rendu Moodle

L'archive ZIP finale contient le code source, `sql/installation.sql`, ce `README.md`, les trois fichiers `Contributions/CONTRIBUTIONS_*.txt`, ainsi qu'un fichier **`IDENTIFIANTS.txt` contenant au moins un compte administrateur et un compte utilisateur normal fonctionnels sur webinfo**. Ce dernier fichier est fourni **dans le ZIP Moodle uniquement**, pas dans le dépôt GitLab.

