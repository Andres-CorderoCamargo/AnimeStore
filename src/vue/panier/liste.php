<h2>Mon panier</h2>
<?php if ($produits === []): ?>
  <p>Votre panier est vide.</p>
<?php else: ?>
  <ul>
      <?php foreach ($produits as $ligne): $produitLigne = $ligne['produit']; ?>
          <li>
              <?= htmlspecialchars($produitLigne->getTitre(), ENT_QUOTES, 'UTF-8') ?> —
              <?= number_format((float)$produitLigne->getPrix(), 2, ',', ' ') ?> €
              <form class="form-quantite" method="post" action="controleurFrontal.php">
                  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="controleur" value="panier">
                  <input type="hidden" name="action" value="modifierQuantite">
                  <input type="hidden" name="idProduit" value="<?= $produitLigne->getIdProduit() ?>">
                  <label for="quantite-<?= $produitLigne->getIdProduit() ?>">Quantité :</label>
                  <input type="number" id="quantite-<?= $produitLigne->getIdProduit() ?>" class="quantite" name="quantite" value="<?= $ligne['quantite'] ?>" min="0" max="99">
                  <button type="submit">OK</button>
              </form>
              <form class="inline" method="post" action="controleurFrontal.php">
                  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="controleur" value="panier">
                  <input type="hidden" name="action" value="retirer">
                  <input type="hidden" name="idProduit" value="<?= $produitLigne->getIdProduit() ?>">
                  <button type="submit">Retirer</button>
              </form>
          </li>
      <?php endforeach; ?>
  </ul>
  <p><strong>Total : <?= number_format($total, 2, ',', ' ') ?> €</strong></p>
  <?php if (\App\Manga\Lib\ConnexionUtilisateur::estConnecte()): ?>
    <form method="post" action="controleurFrontal.php">
  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="controleur" value="commande">
      <input type="hidden" name="action" value="validerPanier">
      <button type="submit">Valider mon panier</button>
    </form>
  <?php else: ?>
    <p><a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireConnexion">Connectez-vous</a> pour valider votre panier.</p>
  <?php endif; ?>
<?php endif; ?>
<p><a href="controleurFrontal.php">Continuer mes achats</a></p>
