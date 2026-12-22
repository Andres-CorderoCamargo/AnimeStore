-- Projet R3.01 : boutique de mangas. Importer dans votre base MySQL de l'IUT.
-- ATTENTION : ce script recrée les tables et supprime les données précédentes.
-- Les mots de passe ci-dessous ne seront utilisables qu'après avoir exécuté
-- scripts/initialiserComptesDemo.php (le poivre doit être celui de votre .ini).
SET NAMES utf8mb4;

DROP TABLE IF EXISTS p_commande_produit;
DROP TABLE IF EXISTS p_commande;
DROP TABLE IF EXISTS p_produit;
DROP TABLE IF EXISTS p_utilisateur;

CREATE TABLE p_utilisateur (
    login VARCHAR(50) PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    mdpHache VARCHAR(256) NOT NULL,
    estAdmin BOOLEAN NOT NULL DEFAULT FALSE,
    email VARCHAR(256) UNIQUE DEFAULT NULL,
    emailAValider VARCHAR(256) DEFAULT NULL,
    nonce VARCHAR(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE p_produit (
    idProduit INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    auteur VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    prix DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE p_commande (
    idCommande INT AUTO_INCREMENT PRIMARY KEY,
    loginUtilisateur VARCHAR(50) DEFAULT NULL,
    dateCommande DATETIME NOT NULL,
    FOREIGN KEY (loginUtilisateur) REFERENCES p_utilisateur(login) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Association entre commande et manga ; on conserve le titre et le prix
-- d'achat pour pouvoir consulter l'historique même après suppression d'un manga.
CREATE TABLE p_commande_produit (
    idLigne INT AUTO_INCREMENT PRIMARY KEY,
    idCommande INT NOT NULL,
    idProduit INT DEFAULT NULL,
    titreManga VARCHAR(150) NOT NULL,
    prixAchat DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (idCommande) REFERENCES p_commande(idCommande) ON DELETE CASCADE,
    FOREIGN KEY (idProduit) REFERENCES p_produit(idProduit) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO p_produit (idProduit, titre, auteur, description, prix) VALUES
INSERT INTO p_produit (idProduit, titre, auteur, description, prix) VALUES
    (1, 'One Piece - Tome 1', 'Eiichiro Oda', 'Depuis son enfance, Monkey D. Luffy rêve de devenir le Roi des Pirates et de découvrir le légendaire trésor appelé « One Piece ». Inspiré par Shanks, un pirate qui lui a transmis le goût de l''aventure et le fameux chapeau de paille qu''il porte fièrement, Luffy décide de prendre la mer pour réaliser son rêve. Mais devenir pirate n''est pas une tâche facile ! Entre rencontres inattendues, dangers et premiers compagnons, son incroyable voyage à travers les océans ne fait que commencer. Une aventure pleine d''humour, d''amitié et de liberté !', 7.20),
    (2, 'Naruto - Tome 1', 'Masashi Kishimoto', 'Au village caché de Konoha, Naruto Uzumaki est un jeune ninja turbulent qui rêve de devenir Hokage, le plus puissant et respecté des ninjas de son village. Pourtant, derrière ses plaisanteries et son comportement provocateur se cache un garçon rejeté par les autres, qui cherche simplement à être reconnu. Malgré les difficultés et les nombreux obstacles qui se dressent devant lui, Naruto refuse d''abandonner son rêve. Entre apprentissage du ninjutsu, premières épreuves et rencontres marquantes, découvrez les débuts d''un jeune ninja déterminé à prouver sa valeur !', 7.30),
    (3, 'Dragon Ball - Tome 1', 'Akira Toriyama', 'Dans un monde où les aventures extraordinaires côtoient les situations les plus inattendues, Son Goku, un garçon doté d''une force étonnante et d''une queue de singe, mène une vie paisible au milieu des montagnes. Sa rencontre avec Bulma, une jeune fille à la recherche des mystérieuses Dragon Balls, va bouleverser son quotidien. Selon la légende, celui qui réunira les sept boules magiques pourra invoquer le dragon Shenron et obtenir un vœu. Ensemble, ils se lancent dans une quête pleine de surprises, de combats et de personnages hauts en couleur. Le début d''une aventure devenue légendaire !', 7.20),
    (4, 'Death Note - Tome 1', 'Tsugumi Ohba', 'Light Yagami est un lycéen brillant qui possède une vision très particulière de la justice. Un jour, il découvre un mystérieux carnet abandonné : le Death Note. Ce cahier possède un pouvoir terrifiant : toute personne dont le nom y est inscrit peut perdre la vie. Fasciné par cette découverte, Light commence à imaginer un monde débarrassé des criminels, dans lequel il pourrait imposer sa propre conception de la justice. Mais son pouvoir attire rapidement l''attention des autorités et d''un mystérieux détective connu sous le nom de L. Une confrontation intellectuelle commence alors, où chaque décision peut devenir un piège.', 7.95),
    (5, 'Demon Slayer - Tome 1', 'Koyoharu Gotouge', 'Dans un Japon marqué par les légendes et les créatures surnaturelles, Tanjiro Kamado mène une vie modeste auprès de sa famille, jusqu''au jour où un terrible événement vient bouleverser son existence. Sa famille est victime d''une attaque de démons et sa jeune sœur Nezuko est transformée en l''une de ces créatures. Refusant de perdre le dernier membre de sa famille, Tanjiro décide de trouver un moyen de lui rendre son humanité. Pour y parvenir, il devra rejoindre les pourfendeurs de démons et affronter des ennemis redoutables. Une histoire touchante mêlant courage, détermination, combats spectaculaires et liens familiaux.', 7.29),
    (6, 'Jujutsu Kaisen - Tome 1', 'Gege Akutami', 'Yuji Itadori est un lycéen doté de capacités physiques extraordinaires qui mène une vie plutôt ordinaire, malgré son incroyable force. Tout change lorsqu''il découvre l''existence des fléaux, des créatures monstrueuses nées des émotions négatives des êtres humains. En voulant protéger ses amis, Yuji se retrouve impliqué dans un monde dangereux qu''il ne connaissait pas. Son destin prend alors une tournure inattendue lorsqu''l entre en contact avec un objet maudit d''une puissance exceptionnelle. Désormais plongé dans l''univers de l''exorcisme, il devra apprendre à maîtriser cette nouvelle réalité et faire face à des dangers qui dépassent largement son imagination.', 7.30),
    (7,'Brand New Animal','Nekise Ise','Au XXIè siècle, alors que leur existence avait toujours été cachée, surgissent de l''ombre des animaux anthropomorphiques. Michiru, une jeune humaine, se transforme un jour en tanuki : choquée par sa nouvelle forme, elle se réfugie à Anima City, un gigantesque complexe créé il y a 10 ans dans l''optique d''accueillir les animaux-humains. Là, elle fait la rencontre de Shirou, un homme-loup qui dit détester les humains. À son contact, Michiru commence doucement à comprendre tous les enjeux qui entourent le mystère des hommes-animaux. Mais une énigme persiste : pourquoi s''est-elle transformée en tanuki, alors qu''elle avait toujours été humaine jusqu''ici ? Michiru la femme-tanuki et Shirou l''homme-loup se retrouvent bientôt happés au cœur d''un incident de grande envergure...', 7.35),
    (8, 'Ranma ½', 'Rumiko Takahashi', 'Après avoir chuté dans une source maudite en Chine, Ranma Saotomé, un lycéen très doué en arts martiaux, est victime d''une métamorphose insolite : le simple contact avec de l''eau le change en homme... ou en femme, selon la température du liquide ! Une malédiction qui causera de nombreux gags, quiproquos et bouleversements échevelés ! Ranma ½ est une oeuvre incontournable de Rumiko Takahashi.', 7.50);

-- Hachés d'attente sécurisés au format bcrypt ; leur poivre n'est PAS celui de
-- votre site. Pour se connecter aux comptes de démo, exécuter le script CLI
-- scripts/initialiserComptesDemo.php après avoir configuré MySQL et le poivre.
INSERT INTO p_utilisateur (login, nom, prenom, mdpHache, estAdmin, email, emailAValider, nonce) VALUES
('demo_admin', 'Exemple', 'Admin', '$2y$12$UMweg/qi9Mw7ns4gQ9Dt.uG20XKDt1fDAXm7lRQI9oar17u.eCkFK', 1, 'admin@yopmail.com', NULL, NULL),
('demo_client', 'Exemple', 'Client', '$2y$12$Tzk5moPn0FDsO0Vk4qNTde9CN8y6rRkfgPmTGdmnhUVj5qFm68W3S', 0, 'client@yopmail.com', NULL, NULL);

INSERT INTO p_commande (idCommande, loginUtilisateur, dateCommande) VALUES
(1, 'demo_client', '2026-11-10 15:00:00'),
(2, 'demo_client', '2026-11-11 16:30:00');

INSERT INTO p_commande_produit (idCommande, idProduit, titreManga, prixAchat) VALUES
(1, 1, 'One Piece - Tome 1', 7.20),
(1, 2, 'Naruto - Tome 1', 7.30),
(2, 4, 'Death Note - Tome 1', 7.95);
