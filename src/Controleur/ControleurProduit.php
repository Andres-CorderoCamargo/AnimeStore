<?php
namespace App\Manga\Controleur;
use App\Manga\Lib\ConnexionUtilisateur;
use App\Manga\Lib\ImageManga;
use App\Manga\Lib\MessageFlash;
use App\Manga\Modele\DataObject\Produit;
use App\Manga\Modele\Repository\ProduitRepository;

class ControleurProduit extends ControleurGenerique
{
    public static function afficherListe(): void
    {
        $brut = $_GET['recherche'] ?? '';
        $recherche = is_string($brut) ? mb_substr(trim($brut), 0, 100) : '';
        $repository = new ProduitRepository();
        $produits = $recherche === '' ? $repository->recuperer() : $repository->rechercher($recherche);
        self::afficherVue('produit/liste.php', ['produits'=>$produits, 'titrePage'=>'Catalogue de mangas', 'recherche'=>$recherche]);
    }
    public static function afficherDetail(): void
    {
        $id = filter_var($_REQUEST['idProduit'] ?? null, FILTER_VALIDATE_INT);
        $produit = $id !== false && $id !== null ? (new ProduitRepository())->recupererParClePrimaire($id) : null;
        if ($produit === null) {
            MessageFlash::ajouter('danger', 'Manga introuvable.');
            self::rediriger('produit', 'afficherListe');
        }
        self::afficherVue('produit/detail.php', ['produit'=>$produit, 'titrePage'=>$produit->getTitre()]);
    }
    private static function verifierAdmin(): void
    {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter('danger', 'Action réservée aux administrateurs.');
            self::rediriger('produit', 'afficherListe');
        }
    }
    public static function afficherFormulaireCreation(): void
    {
        self::verifierAdmin();
        self::afficherVue('produit/formulaireCreation.php', ['titrePage'=>'Ajouter un manga']);
    }
    public static function creerDepuisFormulaire(): void
    {
        self::verifierAdmin();
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            MessageFlash::ajouter('danger', 'Création interdite depuis une URL GET.');
            self::rediriger('produit', 'afficherListe');
        }
        $produit = self::construireDepuisFormulaire();
        if ($produit === null) self::rediriger('produit', 'afficherFormulaireCreation');
        // L'image est facultative : sans elle, la vue affiche l'initiale du titre.
        $imageEnvoyee = ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if ($imageEnvoyee) {
            $erreurImage = ImageManga::enregistrerUpload($_FILES['image'], $produit->getTitre());
            if ($erreurImage !== null) {
                MessageFlash::ajouter('warning', $erreurImage);
                self::rediriger('produit', 'afficherFormulaireCreation');
            }
        }
        if (!(new ProduitRepository())->ajouter($produit)) {
            // Annule l'image déjà copiée pour ne pas laisser de fichier orphelin.
            if ($imageEnvoyee) ImageManga::supprimerPourTitre($produit->getTitre());
            MessageFlash::ajouter('warning', 'Échec de la création du manga.');
            self::rediriger('produit', 'afficherFormulaireCreation');
        }
        MessageFlash::ajouter('success', 'Le manga a bien été créé.');
        self::rediriger('produit', 'afficherListe');
    }
    public static function afficherFormulaireMiseAJour(): void
    {
        self::verifierAdmin();
        $id = filter_var($_REQUEST['idProduit'] ?? null, FILTER_VALIDATE_INT);
        $produit = $id !== false && $id !== null ? (new ProduitRepository())->recupererParClePrimaire($id) : null;
        if ($produit === null) {
            MessageFlash::ajouter('danger', 'Manga introuvable.');
            self::rediriger('produit', 'afficherListe');
        }
        self::afficherVue('produit/formulaireMiseAJour.php', ['produit'=>$produit, 'titrePage'=>'Modifier un manga']);
    }
    public static function mettreAJour(): void
    {
        self::verifierAdmin();
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            MessageFlash::ajouter('danger', 'Modification interdite depuis une URL GET.');
            self::rediriger('produit', 'afficherListe');
        }
        $id = filter_var($_REQUEST['idProduit'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id === null || (new ProduitRepository())->recupererParClePrimaire($id) === null) {
            MessageFlash::ajouter('danger', 'Manga introuvable.');
            self::rediriger('produit', 'afficherListe');
        }
        $produit = self::construireDepuisFormulaire($id);
        if ($produit === null) self::rediriger('produit', 'afficherFormulaireMiseAJour', ['idProduit'=>$id]);
        if (!(new ProduitRepository())->mettreAJour($produit)) {
            MessageFlash::ajouter('warning', 'Échec de la mise à jour du manga.');
            self::rediriger('produit', 'afficherFormulaireMiseAJour', ['idProduit'=>$id]);
        }
        MessageFlash::ajouter('success', 'Le manga a bien été modifié.');
        self::rediriger('produit', 'afficherDetail', ['idProduit'=>$id]);
    }
    public static function supprimer(): void
    {
        self::verifierAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            MessageFlash::ajouter('danger', 'Suppression interdite depuis un lien GET.');
            self::rediriger('produit', 'afficherListe');
        }
        $id = filter_var($_POST['idProduit'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id === null || !(new ProduitRepository())->supprimer($id)) {
            MessageFlash::ajouter('warning', 'Impossible de supprimer ce manga.');
        } else {
            MessageFlash::ajouter('success', 'Le manga a bien été supprimé.');
        }
        self::rediriger('produit', 'afficherListe');
    }
    private static function construireDepuisFormulaire(?int $id = null): ?Produit
    {
        $titre = trim((string)($_REQUEST['titre'] ?? ''));
        $auteur = trim((string)($_REQUEST['auteur'] ?? ''));
        $description = trim((string)($_REQUEST['description'] ?? ''));
        $prix = $_REQUEST['prix'] ?? null;
        if ($titre === '' || $auteur === '' || $description === '' || !is_scalar($prix)
            || !is_numeric((string)$prix) || (float)$prix < 0 || (float)$prix > 999999.99
            || strlen($titre) > 150 || strlen($auteur) > 120) {
            MessageFlash::ajouter('warning', 'Données du manga invalides ou manquantes.');
            return null;
        }
        return new Produit($id, $titre, $auteur, $description, number_format((float)$prix, 2, '.', ''));
    }
}
