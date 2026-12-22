<?php
namespace App\Manga\Lib;
use App\Manga\Modele\HTTP\Session;

/** TD7 : panier accessible aux visiteurs anonymes, stocké en session. */
class Panier
{
    private static string $clePanier = '_panier';
    /** @return int[] */
    public static function lire(): array
    {
        return Session::getInstance()->lire(self::$clePanier) ?? [];
    }
    public static function ajouter(int $idProduit, int $quantite = 1): void
    {
        $panier = self::lire();
        $panier[$idProduit] = ($panier[$idProduit] ?? 0) + $quantite; // On ajoute 1 par défaut (pas avoir des pbs)
        Session::getInstance()->enregistrer(self::$clePanier, $panier);
    }
    public static function retirer(int $idProduit): void
    {
        $panier = self::lire();
        unset($panier[$idProduit]); // Plus simple comme ça qu'avant avec: $panier = array_values(array_filter(self::lire(), fn (int $id): bool => $id !== $idProduit));
        Session::getInstance()->enregistrer(self::$clePanier, $panier);
    }
    public static function vider(): void
    {
        Session::getInstance()->enregistrer(self::$clePanier, []);
    }

    // Je modifie pour qu'on puisse avoir plus d'un exemplaire par manga :
    public static function modifierQuantite(int $idProduit, int $quantite): void
    {
        $panier = self::lire();
        if ($quantite <= 0) {
            unset($panier[$idProduit]); // On enlève le produit si le nb seleccioné est inférieur à 0.
        } else {
            $panier[$idProduit] = $quantite;
        }
        Session::getInstance()->enregistrer(self::$clePanier, $panier);
    }

    public static function nombreArticles(): int // évident xd
    {
        return array_sum(self::lire());
    }
}
