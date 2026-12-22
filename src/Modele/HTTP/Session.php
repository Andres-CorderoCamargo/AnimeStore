<?php
namespace App\Manga\Modele\HTTP;
use Exception;

class Session
{
    private static ?Session $instance = null;
    private function __construct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE && session_start() === false) {
            throw new Exception("La session n'a pas réussi à démarrer.");
        }
    }
    public static function getInstance(): Session
    {
        if (is_null(self::$instance)) self::$instance = new Session();
        return self::$instance;
    }
    public function contient(string $nom): bool { return isset($_SESSION[$nom]); }
    public function enregistrer(string $nom, mixed $valeur): void { $_SESSION[$nom] = $valeur; }
    public function lire(string $nom): mixed { return $_SESSION[$nom] ?? null; }
    public function supprimer(string $nom): void { unset($_SESSION[$nom]); }
    public function detruire(): void
    {
        Cookie::supprimer(session_name(), '/');
        session_unset();
        session_destroy();
        self::$instance = null;
    }
}
