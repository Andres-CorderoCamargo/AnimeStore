<?php
namespace App\Manga\Controleur;
use App\Manga\Lib\ConnexionUtilisateur;
use App\Manga\Lib\MessageFlash;
use App\Manga\Lib\MotDePasse;
use App\Manga\Lib\VerificationEmail;
use App\Manga\Modele\DataObject\Utilisateur;
use App\Manga\Modele\Repository\UtilisateurRepository;

class ControleurUtilisateur extends ControleurGenerique
{
    private static function verifierAdministration(): void
    {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter('danger', 'Action réservée à un administrateur.');
            self::rediriger();
        }
    }
    private static function peutModifier(string $login): bool
    {
        return ConnexionUtilisateur::estUtilisateur($login) || ConnexionUtilisateur::estAdministrateur();
    }
    public static function afficherListe(): void
    {
        self::verifierAdministration();
        $utilisateurs = (new UtilisateurRepository())->recuperer();
        self::afficherVue('utilisateur/liste.php', ['utilisateurs'=>$utilisateurs, 'titrePage'=>'Utilisateurs']);
    }
    public static function afficherDetail(): void
    {
        $login = $_REQUEST['login'] ?? ConnexionUtilisateur::getLoginUtilisateurConnecte();
        if (!is_string($login) || $login === '' || !self::peutModifier($login)) {
            MessageFlash::ajouter('danger', 'Accès à ce compte interdit.');
            self::rediriger();
        }
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire($login);
        if ($utilisateur === null) {
            MessageFlash::ajouter('danger', 'Utilisateur inexistant.');
            self::rediriger();
        }
        self::afficherVue('utilisateur/detail.php', ['utilisateur'=>$utilisateur, 'titrePage'=>'Mon compte']);
    }
    public static function afficherFormulaireCreation(): void
    {
        self::afficherVue('utilisateur/formulaireCreation.php', ['titrePage'=>'Inscription']);
    }
    public static function creerDepuisFormulaire(): void
    {
        $login = trim((string)($_REQUEST['login'] ?? ''));
        $nom = trim((string)($_REQUEST['nom'] ?? ''));
        $prenom = trim((string)($_REQUEST['prenom'] ?? ''));
        $email = trim((string)($_REQUEST['email'] ?? ''));
        $mdp = $_REQUEST['mdp'] ?? null;
        $mdp2 = $_REQUEST['mdp2'] ?? null;
        if ($login === '' || $nom === '' || $prenom === '' || $email === '' || !is_string($mdp) || $mdp === '' || !is_string($mdp2)
            || strlen($login) > 50 || strlen($nom) > 100 || strlen($prenom) > 100) {
            MessageFlash::ajouter('danger', 'Données manquantes ou invalides.');
            self::rediriger('utilisateur', 'afficherFormulaireCreation');
        }
        if ($mdp !== $mdp2) {
            MessageFlash::ajouter('warning', 'Mots de passe distincts.');
            self::rediriger('utilisateur', 'afficherFormulaireCreation');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            MessageFlash::ajouter('warning', 'Adresse email invalide.');
            self::rediriger('utilisateur', 'afficherFormulaireCreation');
        }
        $estAdmin = ConnexionUtilisateur::estAdministrateur() && isset($_REQUEST['estAdmin']);
        $utilisateur = new Utilisateur($login, $nom, $prenom, MotDePasse::hacher($mdp), $estAdmin, null, $email, VerificationEmail::genererNonce());
        if (!(new UtilisateurRepository())->ajouter($utilisateur)) {
            MessageFlash::ajouter('warning', 'Échec de la sauvegarde (login déjà utilisé ?).');
            self::rediriger('utilisateur', 'afficherFormulaireCreation');
        }
        if (!VerificationEmail::envoiEmailValidation($utilisateur)) {
            MessageFlash::ajouter('warning', 'Compte créé, mais email non envoyé : vérifier la configuration mail.');
        } else {
            MessageFlash::ajouter('success', 'Compte créé. Validez votre email avant de vous connecter.');
        }
        self::rediriger('utilisateur', 'afficherFormulaireConnexion');
    }
    public static function validerEmail(): void
    {
        $login = $_GET['login'] ?? null;
        $nonce = $_GET['nonce'] ?? null;
        if (!is_string($login) || !is_string($nonce) || $login === '' || $nonce === '') {
            MessageFlash::ajouter('danger', 'Données de validation manquantes.');
            self::rediriger();
        }
        if (VerificationEmail::traiterEmailValidation($login, $nonce)) {
            MessageFlash::ajouter('success', 'Adresse email validée. Vous pouvez vous connecter.');
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }
        MessageFlash::ajouter('danger', 'Erreur lors de la validation de l’email.');
        self::rediriger();
    }
    public static function afficherFormulaireConnexion(): void
    {
        self::afficherVue('utilisateur/formulaireConnexion.php', ['titrePage'=>'Connexion']);
    }
    public static function connecter(): void
    {
        $login = $_REQUEST['login'] ?? null;
        $mdp = $_REQUEST['mdp'] ?? null;
        if (!is_string($login) || $login === '' || !is_string($mdp) || $mdp === '') {
            MessageFlash::ajouter('danger', 'Login et/ou mot de passe manquant.');
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire($login);
        if ($utilisateur === null || !MotDePasse::verifier($mdp, $utilisateur->getMdpHache())) {
            MessageFlash::ajouter('warning', 'Login et/ou mot de passe incorrect.');
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }
        if (!VerificationEmail::aValideEmail($utilisateur)) {
            MessageFlash::ajouter('warning', 'Votre adresse email n’est pas validée.');
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }
        ConnexionUtilisateur::connecter($login);
        MessageFlash::ajouter('success', 'Connexion réussie.');
        self::rediriger('utilisateur', 'afficherDetail', ['login'=>$login]);
    }
    public static function deconnecter(): void
    {
        ConnexionUtilisateur::deconnecter();
        MessageFlash::ajouter('success', 'Utilisateur déconnecté.');
        self::rediriger();
    }
    public static function afficherFormulaireMiseAJour(): void
    {
        $login = $_REQUEST['login'] ?? null;
        if (!is_string($login) || $login === '') {
            MessageFlash::ajouter('danger', 'Login manquant.');
            self::rediriger();
        }
        if (!self::peutModifier($login)) {
            MessageFlash::ajouter('danger', 'La mise à jour n’est possible que pour votre compte ou un administrateur.');
            self::rediriger();
        }
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire($login);
        if ($utilisateur === null) {
            MessageFlash::ajouter('danger', 'Utilisateur inexistant.');
            self::rediriger();
        }
        self::afficherVue('utilisateur/formulaireMiseAJour.php', ['utilisateur'=>$utilisateur, 'titrePage'=>'Modifier le compte']);
    }
    public static function mettreAJour(): void
    {
        $login = $_REQUEST['login'] ?? null;
        if (!is_string($login) || $login === '' || !self::peutModifier($login)) {
            MessageFlash::ajouter('danger', 'La mise à jour n’est possible que pour votre compte ou un administrateur.');
            self::rediriger();
        }
        $repo = new UtilisateurRepository();
        $utilisateur = $repo->recupererParClePrimaire($login);
        if ($utilisateur === null) {
            MessageFlash::ajouter('danger', 'Utilisateur inexistant.');
            self::rediriger();
        }
        $nom = trim((string)($_REQUEST['nom'] ?? ''));
        $prenom = trim((string)($_REQUEST['prenom'] ?? ''));
        $email = trim((string)($_REQUEST['email'] ?? ''));
        $mdp = $_REQUEST['mdp'] ?? '';
        $mdp2 = $_REQUEST['mdp2'] ?? '';
        $ancienMdp = $_REQUEST['ancienMdp'] ?? '';
        if ($nom === '' || $prenom === '' || $email === '' || strlen($nom) > 100 || strlen($prenom) > 100
            || !is_string($mdp) || !is_string($mdp2) || !is_string($ancienMdp)) {
            MessageFlash::ajouter('danger', 'Données manquantes.');
            self::rediriger('utilisateur', 'afficherFormulaireMiseAJour', ['login'=>$login]);
        }
        $admin = ConnexionUtilisateur::estAdministrateur();
        if (!$admin && !MotDePasse::verifier($ancienMdp, $utilisateur->getMdpHache())) {
            MessageFlash::ajouter('warning', 'Ancien mot de passe erroné.');
            self::rediriger('utilisateur', 'afficherFormulaireMiseAJour', ['login'=>$login]);
        }
        if ($mdp !== $mdp2) {
            MessageFlash::ajouter('warning', 'Mots de passe distincts.');
            self::rediriger('utilisateur', 'afficherFormulaireMiseAJour', ['login'=>$login]);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            MessageFlash::ajouter('warning', 'Adresse email invalide.');
            self::rediriger('utilisateur', 'afficherFormulaireMiseAJour', ['login'=>$login]);
        }
        $utilisateur->setNom($nom);
        $utilisateur->setPrenom($prenom);
        if ($mdp !== '') $utilisateur->setMdpHache(MotDePasse::hacher($mdp));
        if ($admin) $utilisateur->setEstAdmin(isset($_REQUEST['estAdmin']));
        $emailModifie = $email !== ($utilisateur->getEmail() ?? '');
        if ($emailModifie) {
            $utilisateur->setEmailAValider($email);
            $utilisateur->setNonce(VerificationEmail::genererNonce());
        }
        if (!$repo->mettreAJour($utilisateur)) {
            MessageFlash::ajouter('warning', 'Échec de la mise à jour.');
            self::rediriger('utilisateur', 'afficherFormulaireMiseAJour', ['login'=>$login]);
        }
        if ($emailModifie && !VerificationEmail::envoiEmailValidation($utilisateur)) {
            MessageFlash::ajouter('warning', 'Compte modifié, mais email de validation non envoyé.');
        }
        MessageFlash::ajouter('success', 'Le compte a bien été mis à jour.');
        self::rediriger('utilisateur', 'afficherDetail', ['login'=>$login]);
    }
    public static function supprimer(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            MessageFlash::ajouter('danger', 'La suppression doit être demandée par formulaire.');
            self::rediriger();
        }
        $login = $_POST['login'] ?? null;
        if (!is_string($login) || $login === '' || !self::peutModifier($login)) {
            MessageFlash::ajouter('danger', 'Suppression non autorisée.');
            self::rediriger();
        }
        if (!(new UtilisateurRepository())->supprimer($login)) {
            MessageFlash::ajouter('warning', 'Suppression impossible (commandes liées ou utilisateur inexistant).');
            self::rediriger('utilisateur', 'afficherDetail', ['login'=>$login]);
        }
        if (ConnexionUtilisateur::estUtilisateur($login)) ConnexionUtilisateur::deconnecter();
        MessageFlash::ajouter('success', 'Le compte a bien été supprimé.');
        self::rediriger();
    }
}
