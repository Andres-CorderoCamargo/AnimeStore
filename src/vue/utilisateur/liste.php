<h2>Administration des comptes</h2>
<p><a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireCreation">Créer un utilisateur</a></p>
<ul>
  <?php foreach ($utilisateurs as $utilisateur): ?>
    <li><a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherDetail&amp;login=<?= rawurlencode($utilisateur->getLogin()) ?>"><?= htmlspecialchars($utilisateur->getLogin(), ENT_QUOTES, 'UTF-8') ?></a>
      <?= $utilisateur->getEstAdmin() ? '(admin)' : '' ?>
      — <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireMiseAJour&amp;login=<?= rawurlencode($utilisateur->getLogin()) ?>">Modifier</a>
    </li>
  <?php endforeach; ?>
</ul>
