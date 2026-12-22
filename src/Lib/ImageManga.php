<?php
namespace App\Manga\Lib;

/**
 * Images de couverture des mangas.
 * Le nom du fichier est déduit du titre : "Haikyu!! - Tome 1" => ressources/img/haikyu.png.
 * Ainsi, aucune liste à maintenir à la main.
 */
class ImageManga
{
    /** Dossier physique des images (src/Lib -> racine du projet). */
    private const DOSSIER = __DIR__ . '/../../ressources/img/';
    /** Extension => type MIME accepté. */
    private const FORMATS = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    private const TAILLE_MAX = 2 * 1024 * 1024; // 2 Mo

    /** "Haikyu!! - Tome 1" => "haikyu" ; "JoJo's Bizarre Adventure" => "jojos-bizarre-adventure". */
    public static function slugPourTitre(string $titre): string
    {
        $titre = preg_replace('/\s*-\s*Tome\s*\d+\s*$/iu', '', trim($titre)) ?? $titre;
        $titre = str_replace(["'", '’'], '', $titre);
        $sansAccents = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $titre);
        if ($sansAccents !== false) {
            $titre = $sansAccents;
        }
        $titre = strtolower($titre);
        return trim((string)preg_replace('/[^a-z0-9]+/', '-', $titre), '-');
    }

    /** Chemin utilisable dans une balise img (depuis web/), ou null si aucune image n'existe. */
    public static function cheminWebPourTitre(string $titre): ?string
    {
        $slug = self::slugPourTitre($titre);
        if ($slug === '') {
            return null;
        }
        foreach (array_keys(self::FORMATS) as $extension) {
            if (is_file(self::DOSSIER . $slug . '.' . $extension)) {
                return '../ressources/img/' . $slug . '.' . $extension;
            }
        }
        return null;
    }

    /**
     * Enregistre l'image envoyée sous le nom déduit du titre.
     * Retourne null si tout s'est bien passé, sinon un message d'erreur à afficher.
     */
    public static function enregistrerUpload(array $fichier, string $titre): ?string
    {
        if (($fichier['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return 'Le téléchargement de l\'image a échoué (2 Mo maximum).';
        }
        if (($fichier['size'] ?? 0) > self::TAILLE_MAX) {
            return 'L\'image dépasse 2 Mo.';
        }
        $temporaire = $fichier['tmp_name'] ?? '';
        if (!is_string($temporaire) || !is_uploaded_file($temporaire)) {
            return 'Fichier image invalide.';
        }
        // Le type est vérifié sur le contenu réel, pas sur le nom envoyé par le navigateur.
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($temporaire);
        $extension = is_string($mime) ? array_search($mime, self::FORMATS, true) : false;
        if ($extension === false) {
            return 'Format non accepté : JPG, PNG ou WebP uniquement.';
        }
        $slug = self::slugPourTitre($titre);
        if ($slug === '') {
            return 'Impossible de déduire un nom de fichier à partir du titre.';
        }
        if (self::cheminWebPourTitre($titre) !== null) {
            return 'Une image existe déjà pour ce titre. Renommez le manga ou changez l\'image à la main.';
        }
        if (!move_uploaded_file($temporaire, self::DOSSIER . $slug . '.' . $extension)) {
            return 'Enregistrement de l\'image impossible (droits du dossier ressources/img).';
        }
        return null;
    }

    /** Supprime l'image créée pour ce titre (utilisé pour annuler un ajout échoué). */
    public static function supprimerPourTitre(string $titre): void
    {
        $slug = self::slugPourTitre($titre);
        foreach (array_keys(self::FORMATS) as $extension) {
            $fichier = self::DOSSIER . $slug . '.' . $extension;
            if ($slug !== '' && is_file($fichier)) {
                unlink($fichier);
            }
        }
    }
}
