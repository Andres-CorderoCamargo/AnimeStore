<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
$chargeurDeClasse = new App\Manga\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
$chargeurDeClasse->addNamespace('App\Manga', __DIR__ . '/../src');

use App\Manga\Controleur\ControleurGenerique;
use App\Manga\Lib\MessageFlash;

$controleur = $_REQUEST['controleur'] ?? 'produit';
$action = $_REQUEST['action'] ?? 'afficherListe';

// Le nom du contrôleur et de l'action vient du visiteur : ne pas lui permettre
// d'appeler arbitrairement n'importe quelle classe ou méthode PHP.
$controleursAutorises = ['produit', 'utilisateur', 'panier', 'commande'];
$actionsAutorisees = [
    'produit' => ['afficherListe', 'afficherDetail', 'afficherFormulaireCreation', 'creerDepuisFormulaire', 'afficherFormulaireMiseAJour', 'mettreAJour', 'supprimer'],
    'utilisateur' => ['afficherListe', 'afficherDetail', 'afficherFormulaireCreation', 'creerDepuisFormulaire', 'afficherFormulaireConnexion', 'connecter', 'deconnecter', 'afficherFormulaireMiseAJour', 'mettreAJour', 'supprimer', 'validerEmail'],
    'panier' => ['afficherListe', 'ajouter', 'retirer','modifierQuantite'],
    'commande' => ['afficherListe', 'afficherDetail', 'validerPanier'],
];
if (!is_string($controleur) || !is_string($action)
    || !in_array($controleur, $controleursAutorises, true)
    || !in_array($action, $actionsAutorisees[$controleur], true)) {
    MessageFlash::ajouter('danger', 'Contrôleur ou action inconnue.');
    ControleurGenerique::rediriger();
}
// Protection CSRF centralisée.
$actionsProtegees = [
    'produit' => ['creerDepuisFormulaire', 'mettreAJour', 'supprimer'],
    'utilisateur' => ['creerDepuisFormulaire', 'connecter', 'deconnecter', 'mettreAJour', 'supprimer'],
    'panier' => ['ajouter', 'retirer', 'modifierQuantite'],
    'commande' => ['validerPanier'],
];

if (in_array($action, $actionsProtegees[$controleur] ?? [], true)) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        MessageFlash::ajouter('danger', 'Cette action nécessite un formulaire POST.');
        ControleurGenerique::rediriger();
    }

    if (!\App\Manga\Lib\ProtectionCsrf::verifierJeton($_POST['jeton_csrf'] ?? null)) {
        MessageFlash::ajouter('danger', 'Jeton de sécurité invalide ou absent. Rechargez le formulaire.');
        ControleurGenerique::rediriger();
    }
}

$nomClasse = 'App\\Manga\\Controleur\\Controleur' . ucfirst($controleur);
$nomClasse::$action();
