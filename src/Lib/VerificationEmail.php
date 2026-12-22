<?php
namespace App\Manga\Lib;
use App\Manga\Modele\DataObject\Utilisateur;
use App\Manga\Modele\Repository\UtilisateurRepository;

class VerificationEmail
{
    public static function envoiEmailValidation(Utilisateur $utilisateur): bool
    {
        $config = parse_ini_file(__DIR__ . '/../Configuration/ConfigurationSite.ini', false, INI_SCANNER_RAW);
        $url = $config['url_absolue'] ?? '';
        if (!filter_var($url, FILTER_VALIDATE_URL)) return false;
        $loginURL = rawurlencode($utilisateur->getLogin());
        $nonceURL = rawurlencode($utilisateur->getNonce() ?? '');
        $lien = "$url?controleur=utilisateur&action=validerEmail&login=$loginURL&nonce=$nonceURL";
        $destinataire = $utilisateur->getEmailAValider();
        if ($destinataire === null) return false;
        $sujet = "Validation de votre adresse email - Anime Store";
        $entete = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\n";
        $corps = '<p>Pour valider votre adresse email, cliquez sur ce lien :</p><a href="'
            . htmlspecialchars($lien, ENT_QUOTES, 'UTF-8') . '">Valider mon email</a>';
        return mail($destinataire, $sujet, $corps, $entete);
    }
    public static function genererNonce(int $nbCaracteres = 32): string
    {
        return substr(base64_encode(random_bytes((int)ceil($nbCaracteres * 6 / 8))), 0, $nbCaracteres);
    }
    public static function aValideEmail(Utilisateur $utilisateur): bool
    {
        return $utilisateur->getEmail() !== null;
    }
    public static function traiterEmailValidation(string $login, string $nonce): bool
    {
        $repo = new UtilisateurRepository();
        /** @var ?Utilisateur $utilisateur */
        $utilisateur = $repo->recupererParClePrimaire($login);
        if ($utilisateur === null || $utilisateur->getNonce() === null || $nonce === ''
            || $utilisateur->getNonce() !== $nonce || $utilisateur->getEmailAValider() === null) return false;
        $utilisateur->setEmail($utilisateur->getEmailAValider());
        $utilisateur->setEmailAValider(null);
        $utilisateur->setNonce(null);
        return $repo->mettreAJour($utilisateur);
    }
}
