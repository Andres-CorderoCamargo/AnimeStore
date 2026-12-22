<h2>Modifier le compte</h2>
<form method="post" action="controleurFrontal.php">
  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
  <input type="hidden" name="controleur" value="utilisateur">
  <input type="hidden" name="action" value="mettreAJour">
  <label for="login">Login</label><input id="login" name="login" type="text" value="<?= htmlspecialchars($utilisateur->getLogin(), ENT_QUOTES, 'UTF-8') ?>" readonly>
  <label for="nom">Nom *</label><input id="nom" name="nom" type="text" value="<?= htmlspecialchars($utilisateur->getNom(), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required>
  <label for="prenom">Prénom *</label><input id="prenom" name="prenom" type="text" value="<?= htmlspecialchars($utilisateur->getPrenom(), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required>
  <label for="email">Email *</label><input id="email" name="email" type="email" value="<?= htmlspecialchars($utilisateur->getEmail() ?? $utilisateur->getEmailAValider() ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
  <label for="ancienMdp">Ancien mot de passe</label><input id="ancienMdp" name="ancienMdp" type="password" <?= \App\Manga\Lib\ConnexionUtilisateur::estAdministrateur() ? '' : 'required' ?>>
  <label for="mdp">Nouveau mot de passe (vide = inchangé)</label><input id="mdp" name="mdp" type="password">
  <label for="mdp2">Répéter le nouveau mot de passe</label><input id="mdp2" name="mdp2" type="password">
  <?php if (\App\Manga\Lib\ConnexionUtilisateur::estAdministrateur()): ?>
    <label><input type="checkbox" name="estAdmin" <?= $utilisateur->getEstAdmin() ? 'checked' : '' ?>> Administrateur</label>
  <?php endif; ?>
  <button type="submit">Enregistrer</button>
</form>
