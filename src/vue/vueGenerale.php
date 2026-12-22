<?php
/** Vue commune TD6 / TD9. Variables : $titrePage, $cheminVue, $messagesFlash, $debug.
 * @var $messagesFlash / On n'a pas besoin mais pour ne pas avoir remarques rouges dans phpStorm haha.
 * @var $cheminVue
 */
use App\Manga\Lib\ConnexionUtilisateur;
use App\Manga\Lib\Panier;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="../../ressources/logos/logo2.png"/>
  <title><?= htmlspecialchars($titrePage ?? 'Anime Store', ENT_QUOTES, 'UTF-8') ?> - Anime Store </title>
  <link rel="stylesheet" href="../ressources/css/navstyle.css">
</head>
<body>
<header class="navbar">
    <a href="controleurFrontal.php" class="marque">
        <img src="../ressources/logos/logo1.png" alt="Logo Anime Store" class="brand-logo" width="100" height="100">
        <h1 class="titre">Boutique Manga</h1>
    </a>
    <nav>
    <a href="controleurFrontal.php?controleur=produit&amp;action=afficherListe">Catalogue</a>
    <a href="controleurFrontal.php?controleur=panier&amp;action=afficherListe">Panier (<?= Panier::nombreArticles() ?>)</a>
    <?php if (ConnexionUtilisateur::estConnecte()): ?>
      <a href="controleurFrontal.php?controleur=commande&amp;action=afficherListe">Mes commandes</a>
      <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherDetail">Mon compte</a>
      <?php if (ConnexionUtilisateur::estAdministrateur()): ?>
        <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherListe">Utilisateurs</a>
      <?php endif; ?>
      <form method="post" action="controleurFrontal.php" class="inline">
        <input type="hidden" name="controleur" value="utilisateur">
        <input type="hidden" name="action" value="deconnecter">
        <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Déconnexion</button>
      </form>
    <?php else: ?>
      <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireConnexion">Connexion</a>
      <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireCreation">Inscription</a>
    <?php endif; ?>
  </nav>
  <div class="messages">
    <?php foreach ($messagesFlash as $type => $messagesFlashPourUnType): ?>
      <?php foreach ($messagesFlashPourUnType as $messageFlash): ?>
        <div class="alert alert-<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($messageFlash, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </div>
</header>
<main>
  <?php require __DIR__ . '/' . $cheminVue; ?>
</main>
<footer>Projet PHP R3.01 - Anime Store</footer>
</body>
</html>
