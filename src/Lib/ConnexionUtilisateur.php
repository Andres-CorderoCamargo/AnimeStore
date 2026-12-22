<?php
namespace App\Manga\Lib;
use App\Manga\Modele\HTTP\Session;
use App\Manga\Modele\Repository\UtilisateurRepository;
class ConnexionUtilisateur
{
    private static string $cleConnexion = '_utilisateurConnecte';
    public static function connecter(string $loginUtilisateur): void
    {
        // Regénération de l'identifiant pour éviter la fixation de session.
        Session::getInstance();
        session_regenerate_id(true);
        Session::getInstance()->enregistrer(self::$cleConnexion, $loginUtilisateur);
    }
    public static function estConnecte(): bool
    {
        return Session::getInstance()->contient(self::$cleConnexion);
    }
    public static function deconnecter(): void
    {
        Session::getInstance()->supprimer(self::$cleConnexion);
    }
    public static function getLoginUtilisateurConnecte(): ?string
    {
        return self::estConnecte() ? Session::getInstance()->lire(self::$cleConnexion) : null;
    }
    public static function estUtilisateur(string $login): bool
    {
        return self::estConnecte() && self::getLoginUtilisateurConnecte() === $login;
    }
    public static function estAdministrateur(): bool
    {
        $login = self::getLoginUtilisateurConnecte();
        if ($login === null) return false;
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire($login);
        return $utilisateur !== null && $utilisateur->getEstAdmin();
    }
}
