<?php use App\Manga\Lib\ConnexionUtilisateur; ?>
<h2>Catalogue de mangas</h2>
<form class="recherche" method="get" action="controleurFrontal.php" role="search">
    <input type="hidden" name="controleur" value="produit">
    <input type="hidden" name="action" value="afficherListe">
    <label for="recherche">Rechercher un manga ou un auteur</label>
    <input id="recherche" name="recherche" type="search" maxlength="100" placeholder="Ex. : naruto, Oda…" value="<?= htmlspecialchars($recherche ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Rechercher</button>
    <?php if (!empty($recherche)): ?>
        <a href="controleurFrontal.php?controleur=produit&amp;action=afficherListe">Tout afficher</a>
    <?php endif; ?>
</form>
<?php if (ConnexionUtilisateur::estAdministrateur()): ?>
    <p><a href="controleurFrontal.php?controleur=produit&amp;action=afficherFormulaireCreation">Ajouter un manga</a></p>
<?php endif; ?>
<?php if ($produits === []): ?>
    <?php if (!empty($recherche)): ?>
        <p>Aucun manga ne correspond à « <?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?> ».</p>
    <?php else: ?>
        <p>Aucun manga dans le catalogue.</p>
    <?php endif; ?>
<?php else: ?>
    <ul class="produits">
        <?php foreach ($produits as $produit): ?>
            <li>
                <?php $couvertureManga = \App\Manga\Lib\CouvertureManga::cheminPourTitre($produit->getTitre()); ?>
                <?php if ($couvertureManga !== null): ?>
                    <img class="couverture-manga" src="<?= htmlspecialchars($couvertureManga, ENT_QUOTES, 'UTF-8') ?>" alt="Couverture de <?= htmlspecialchars($produit->getTitre(), ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                <?php else: ?>
                    <div class="couverture-absente" aria-hidden="true"><?= htmlspecialchars(mb_substr($produit->getTitre(), 0, 1), ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <h3><?= htmlspecialchars($produit->getTitre(), ENT_QUOTES, 'UTF-8') ?></h3>
                <p>Auteur : <?= htmlspecialchars($produit->getAuteur(), ENT_QUOTES, 'UTF-8') ?></p>
                <p>Prix : <?= number_format((float)$produit->getPrix(), 2, ',', ' ') ?> €</p>
                <p><a href="controleurFrontal.php?controleur=produit&amp;action=afficherDetail&amp;idProduit=<?= $produit->getIdProduit() ?>">Détails</a></p>
                <form action="controleurFrontal.php" method="post">
                    <input type="hidden" name="jeton_csrf" value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="controleur" value="panier">
                    <input type="hidden" name="action" value="ajouter">
                    <input type="hidden" name="idProduit" value="<?= $produit->getIdProduit() ?>">
                    <button type="submit">Ajouter au panier</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
