<?php
namespace App\Manga\Modele\HTTP;

/** Les quatre opérations sur les cookies du TD7. */
class Cookie
{
    public static function enregistrer(string $cle, mixed $valeur, ?int $dureeExpiration = null): void
    {
        $chaine = serialize($valeur);
        if ($dureeExpiration === null) {
            setcookie($cle, $chaine);
        } else {
            setcookie($cle, $chaine, ['expires' => time() + $dureeExpiration]);
        }
    }

    public static function contient(string $cle): bool
    {
        return isset($_COOKIE[$cle]);
    }

    public static function lire(string $cle): mixed
    {
        // Comme dans le TD7 : n'appeler lire que si contient($cle) vaut true.
        return unserialize($_COOKIE[$cle]);
    }

    public static function supprimer(string $cle, string $path = ''): void
    {
        unset($_COOKIE[$cle]);
        setcookie($cle, '', ['expires' => 1, 'path' => $path]);
    }
}
