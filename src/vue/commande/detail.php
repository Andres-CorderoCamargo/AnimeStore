<h2>Commande n° <?= $commande->getIdCommande() ?></h2>
<p>Date : <?= htmlspecialchars($commande->getDateCommande(), ENT_QUOTES, 'UTF-8') ?></p>
<?php $total = 0.0; ?>
<ul>
  <?php foreach ($lignes as $ligne): ?>
    <?php $total += (float)$ligne['prixAchat']; ?>
    <li><?= htmlspecialchars($ligne['titreManga'], ENT_QUOTES, 'UTF-8') ?> — <?= number_format((float)$ligne['prixAchat'], 2, ',', ' ') ?> €</li>
  <?php endforeach; ?>
</ul>
<p><strong>Total : <?= number_format($total, 2, ',', ' ') ?> €</strong></p>
<p><a href="controleurFrontal.php?controleur=commande&amp;action=afficherListe">Retour aux commandes</a></p>
