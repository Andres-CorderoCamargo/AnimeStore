<h2>Historique de mes commandes</h2>
<?php if ($commandes === []): ?>
  <p>Vous n'avez pas encore passé de commande.</p>
<?php else: ?>
  <ul>
    <?php foreach ($commandes as $commande): ?>
      <li>Commande n° <?= $commande->getIdCommande() ?> du <?= htmlspecialchars($commande->getDateCommande(), ENT_QUOTES, 'UTF-8') ?>
        — <a href="controleurFrontal.php?controleur=commande&amp;action=afficherDetail&amp;idCommande=<?= $commande->getIdCommande() ?>">Voir le contenu</a>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
