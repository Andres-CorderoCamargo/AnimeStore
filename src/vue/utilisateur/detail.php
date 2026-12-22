<h2>Compte : <?= htmlspecialchars($utilisateur->getLogin(), ENT_QUOTES, 'UTF-8') ?></h2>
<p>Nom : <?= htmlspecialchars($utilisateur->getNom(), ENT_QUOTES, 'UTF-8') ?></p>
<p>Prénom : <?= htmlspecialchars($utilisateur->getPrenom(), ENT_QUOTES, 'UTF-8') ?></p>
<p>Email validé : <?= htmlspecialchars($utilisateur->getEmail() ?? 'En attente de validation', ENT_QUOTES, 'UTF-8') ?></p>
<p>Rôle : <?= $utilisateur->getEstAdmin() ? 'Administrateur' : 'Utilisateur' ?></p>
<p><a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireMiseAJour&amp;login=<?= rawurlencode($utilisateur->getLogin()) ?>">Modifier ce compte</a></p>
<form method="post" action="controleurFrontal.php">
  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
  <input type="hidden" name="controleur" value="utilisateur">
  <input type="hidden" name="action" value="supprimer">
  <input type="hidden" name="login" value="<?= htmlspecialchars($utilisateur->getLogin(), ENT_QUOTES, 'UTF-8') ?>">
  <button type="submit" class="danger">Supprimer ce compte</button>
</form>
