<h2>Ajouter un manga</h2>
<form method="post" action="controleurFrontal.php" enctype="multipart/form-data">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(\App\Manga\Lib\ProtectionCsrf::genererJeton(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="controleur" value="produit">
    <input type="hidden" name="action" value="creerDepuisFormulaire">
    <label for="titre">Titre *</label><input id="titre" name="titre" type="text" maxlength="150" required>
    <label for="auteur">Auteur *</label><input id="auteur" name="auteur" type="text" maxlength="120" required>
    <label for="description">Description *</label><textarea id="description" name="description" required></textarea>
    <label for="prix">Prix (€) *</label><input id="prix" name="prix" type="number" min="0" max="999999.99" step="0.01" required>
    <label for="image">Image de couverture (JPG, PNG ou WebP, 2 Mo max, facultatif)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
    <p>Le fichier est renommé automatiquement d'après le titre (ex. « Berserk » devient berserk.png).</p>
    <button type="submit">Créer le manga</button>
</form>
