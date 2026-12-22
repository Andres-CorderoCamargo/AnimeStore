<?php
namespace App\Manga\Lib;

/** Point d'entrée des vues : la couverture est trouvée automatiquement à partir du titre. */
class CouvertureManga
{
    public static function cheminPourTitre(string $titre): ?string
    {
        return ImageManga::cheminWebPourTitre($titre);
    }
}
