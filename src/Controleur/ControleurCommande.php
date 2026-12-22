<?php
namespace App\Manga\Controleur;
use App\Manga\Lib\ConnexionUtilisateur;
use App\Manga\Lib\MessageFlash;
use App\Manga\Lib\Panier;
use App\Manga\Modele\Repository\CommandeRepository;
use App\Manga\Modele\Repository\ProduitRepository;

class ControleurCommande extends ControleurGenerique
{
    private static function verifierConnexion(): string
    {
        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();
        if ($login === null) {
            MessageFlash::ajouter('warning', 'Connectez-vous pour passer ou consulter vos commandes.');
            self::rediriger('utilisateur', 'afficherFormulaireConnexion');
        }
        return $login;
    }
    public static function afficherListe(): void
    {
        $login = self::verifierConnexion();
        $commandes = (new CommandeRepository())->recupererPourUtilisateur($login);
        self::afficherVue('commande/liste.php', ['commandes'=>$commandes, 'titrePage'=>'Mes commandes']);
    }
    public static function afficherDetail(): void
    {
        $login = self::verifierConnexion();
        $id = filter_var($_REQUEST['idCommande'] ?? null, FILTER_VALIDATE_INT);
        $repo = new CommandeRepository();
        $commande = $id !== false && $id !== null ? $repo->recupererParClePrimaire($id) : null;
        if ($commande === null || ($commande->getLoginUtilisateur() !== $login && !ConnexionUtilisateur::estAdministrateur())) {
            MessageFlash::ajouter('danger', 'Commande inaccessible.');
            self::rediriger('commande', 'afficherListe');
        }
        $lignes = $repo->recupererProduits($commande);
        self::afficherVue('commande/detail.php', ['commande'=>$commande, 'lignes'=>$lignes, 'titrePage'=>'Détail de commande']);
    }
    public static function validerPanier(): void
    {
        $login = self::verifierConnexion();
        $ids = Panier::lire();
        if ($ids === []) {
            MessageFlash::ajouter('warning', 'Votre panier est vide.');
            self::rediriger('panier', 'afficherListe');
        }
        $produits = [];
        $repo = new ProduitRepository();
        foreach ($ids as $id) {
            $produit = $repo->recupererParClePrimaire($id);
            if ($produit === null) {
                MessageFlash::ajouter('warning', 'Un manga du panier n’existe plus. Retirez-le du panier.');
                self::rediriger('panier', 'afficherListe');
            }
            $produits[] = $produit;
        }
        if (!(new CommandeRepository())->creerDepuisPanier($login, $produits)) {
            MessageFlash::ajouter('danger', 'Échec de la création de la commande.');
            self::rediriger('panier', 'afficherListe');
        }
        Panier::vider();
        MessageFlash::ajouter('success', 'Commande enregistrée, votre panier a été vidé.');
        self::rediriger('commande', 'afficherListe');
    }
}
