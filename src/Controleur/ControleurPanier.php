<?php
namespace App\Manga\Controleur;
use App\Manga\Lib\MessageFlash;
use App\Manga\Lib\Panier;
use App\Manga\Modele\Repository\ProduitRepository;

class ControleurPanier extends ControleurGenerique
{
    public static function afficherListe(): void
    {
        $repo = new ProduitRepository();
        $produits = [];
        $total = 0;
        foreach (Panier::lire() as $id => $quantite) { // On veut la quantité aussi...
            $produit = $repo->recupererParClePrimaire($id);
            if ($produit !== null) {
                $produits[] = ['produit' => $produit, 'quantite' => $quantite];
                $total += (float)$produit->getPrix() * $quantite;
            }
        }
        self::afficherVue('panier/liste.php', ['produits'=>$produits, 'total'=>$total, 'titrePage'=>'Mon panier']);
    }

    public static function modifierQuantite(): void
    {
        $id = filter_var($_REQUEST['idProduit'] ?? null, FILTER_VALIDATE_INT); // filter_var lance un int ou false, donc null.
        $q  = filter_var($_REQUEST['quantite'] ?? null, FILTER_VALIDATE_INT); // ça m'a paru compliqué mais c'est histoire de pas avoir l'un ou l'autre au moment de l'affichage
        if ($id !== false && $id !== null && $q !== false && $q !== null) {
            Panier::modifierQuantite($id, min($q, 99));
        }
        self::rediriger('panier', 'afficherListe');
    }
    public static function ajouter(): void
    {
        $id = filter_var($_REQUEST['idProduit'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id === null || (new ProduitRepository())->recupererParClePrimaire($id) === null) {
            MessageFlash::ajouter('warning', 'Ce manga est introuvable.');
        } else {
            Panier::ajouter($id);
            MessageFlash::ajouter('success', 'Manga ajouté au panier.');
        }
        self::rediriger('panier', 'afficherListe');
    }
    public static function retirer(): void
    {
        $id = filter_var($_REQUEST['idProduit'] ?? null, FILTER_VALIDATE_INT);
        if ($id !== false && $id !== null) Panier::retirer($id);
        MessageFlash::ajouter('info', 'Panier mis à jour.');
        self::rediriger('panier', 'afficherListe');
    }
}
