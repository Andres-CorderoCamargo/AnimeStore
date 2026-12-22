<h2>Inscription</h2>
<form method="post" action="controleurFrontal.php">
  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
  <input type="hidden" name="controleur" value="utilisateur">
  <input type="hidden" name="action" value="creerDepuisFormulaire">
  <label for="login">Login *</label><input id="login" name="login" type="text" maxlength="50" required>
  <label for="nom">Nom *</label><input id="nom" name="nom" type="text" maxlength="100" required>
  <label for="prenom">Prénom *</label><input id="prenom" name="prenom" type="text" maxlength="100" required>
  <label for="email">Email *</label><input id="email" name="email" type="email" placeholder="toto@yopmail.com" required>
  <label for="mdp">Mot de passe *</label><input id="mdp" name="mdp" type="password" required>
  <label for="mdp2">Vérification du mot de passe *</label><input id="mdp2" name="mdp2" type="password" required>
  <?php if (\App\Manga\Lib\ConnexionUtilisateur::estAdministrateur()): ?>
    <label><input type="checkbox" name="estAdmin"> Administrateur</label>
  <?php endif; ?>
  <button type="submit">S'inscrire</button>
</form>
