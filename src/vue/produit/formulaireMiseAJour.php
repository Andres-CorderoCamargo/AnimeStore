<h2>Modifier un manga</h2>
<form method="post" action="controleurFrontal.php">
  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
  <input type="hidden" name="controleur" value="produit">
  <input type="hidden" name="action" value="mettreAJour">
  <input type="hidden" name="idProduit" value="<?= $produit->getIdProduit() ?>">
  <label for="titre">Titre *</label>
    <input id="titre" name="titre" type="text" maxlength="150" value="<?= htmlspecialchars($produit->getTitre(), ENT_QUOTES, 'UTF-8') ?>" required>
  <label for="auteur">Auteur *</label>
    <input id="auteur" name="auteur" type="text" maxlength="120" value="<?= htmlspecialchars($produit->getAuteur(), ENT_QUOTES, 'UTF-8') ?>" required>
  <label for="description">Description *</label>
    <textarea id="description" name="description" required><?= htmlspecialchars($produit->getDescription(), ENT_QUOTES, 'UTF-8') ?></textarea>
  <label for="prix">Prix (€) *</label>
    <input id="prix" name="prix" type="number" min="0" max="999999.99" step="0.01" value="<?= htmlspecialchars($produit->getPrix(), ENT_QUOTES, 'UTF-8') ?>" required>
  <button type="submit">Enregistrer</button>
</form>
