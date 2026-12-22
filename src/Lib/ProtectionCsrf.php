<?php

namespace App\Manga\Lib;

use App\Manga\Modele\HTTP\Session;

class ProtectionCsrf
{
    private const CLE_SESSION = '_jeton_csrf';

    public static function genererJeton(): string
    {
        $session = Session::getInstance();
        $jeton = $session->lire(self::CLE_SESSION);

        if (!is_string($jeton) || $jeton === '') {
            $jeton = bin2hex(random_bytes(32));
            $session->enregistrer(self::CLE_SESSION, $jeton);
        }

        return $jeton;
    }

    public static function verifierJeton(mixed $jeton): bool
    {
        $attendu = Session::getInstance()->lire(self::CLE_SESSION);

        return is_string($attendu)
            && is_string($jeton)
            && hash_equals($attendu, $jeton);
    }
}
