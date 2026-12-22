<?php
use App\Manga\Lib\ConnexionUtilisateur;
use App\Manga\Modele\DataObject\Produit;

/** @var Produit $produit */
?>
<h2><?= htmlspecialchars($produit->getTitre(), ENT_QUOTES, 'UTF-8') ?></h2>
<?php $couvertureManga = \App\Manga\Lib\CouvertureManga::cheminPourTitre($produit->getTitre()); ?>
<?php if ($couvertureManga !== null): ?>
  <img class="couverture-detail" src="<?= htmlspecialchars($couvertureManga, ENT_QUOTES, 'UTF-8') ?>" alt="Couverture de <?= htmlspecialchars($produit->getTitre(), ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>

<p>
    <strong>Auteur :</strong>
    <?= htmlspecialchars($produit->getAuteur(), ENT_QUOTES, 'UTF-8') ?>
</p>
<p>
    <strong>Description :</strong>
    <?= nl2br(htmlspecialchars($produit->getDescription(), ENT_QUOTES, 'UTF-8')) ?>
</p>
<p>
    <strong>Prix :</strong>
    <?= number_format((float)$produit->getPrix(), 2, ',', ' ') ?> €
</p>
<form method="post" action="controleurFrontal.php">
  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
  <input type="hidden" name="controleur" value="panier">
  <input type="hidden" name="action" value="ajouter">
  <input type="hidden" name="idProduit" value="<?= $produit->getIdProduit() ?>">
  <button>Ajouter au panier</button>
</form>
<?php if (ConnexionUtilisateur::estAdministrateur()): ?>
  <p>
      <a href="controleurFrontal.php?controleur=produit&amp;action=afficherFormulaireMiseAJour&amp;idProduit=<?= $produit->getIdProduit() ?>">Modifier ce manga</a>
  </p>
  <form method="post" action="controleurFrontal.php">
  <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="controleur" value="produit">
    <input type="hidden" name="action" value="supprimer">
    <input type="hidden" name="idProduit" value="<?= $produit->getIdProduit() ?>">
    <button type="submit" class="danger">Supprimer ce manga</button>
  </form>
<?php endif; ?>
<p>
    <a href="controleurFrontal.php">Retour au catalogue</a>
</p>
