<h2>Connexion</h2>
<form method="post" action="controleurFrontal.php">
  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
  <input type="hidden" name="controleur" value="utilisateur">
  <input type="hidden" name="action" value="connecter">
  <label for="login">Login *</label><input id="login" name="login" type="text" required>
  <label for="mdp">Mot de passe *</label><input id="mdp" name="mdp" type="password" required>
  <button type="submit">Se connecter</button>
</form>
