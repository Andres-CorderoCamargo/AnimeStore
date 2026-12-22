<?php
namespace App\Manga\Lib;

/** Même principe de hachage / salage / poivrage que dans le TD8. */
class MotDePasse
{
    private static ?string $poivre = null;
    public static function getPoivre(): string
    {
        if (is_null(self::$poivre)) {
            $ini = parse_ini_file(__DIR__ . '/../Configuration/ConfigurationSite.ini', false, INI_SCANNER_RAW);
            self::$poivre = $ini['poivre'] ?? '';
            if (strlen(self::$poivre) < 16 || str_starts_with(self::$poivre, 'REMPLACER_')) {
                throw new \RuntimeException('Configurer un poivre secret dans ConfigurationSite.ini.');
            }
        }
        return self::$poivre;
    }
    public static function hacher(string $mdpClair): string
    {
        return password_hash(hash_hmac('sha256', $mdpClair, self::getPoivre()), PASSWORD_DEFAULT);
    }
    public static function verifier(string $mdpClair, string $mdpHache): bool
    {
        return password_verify(hash_hmac('sha256', $mdpClair, self::getPoivre()), $mdpHache);
    }
}
