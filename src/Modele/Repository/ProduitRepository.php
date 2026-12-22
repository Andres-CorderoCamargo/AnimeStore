<?php
namespace App\Manga\Modele\Repository;
use App\Manga\Modele\DataObject\AbstractDataObject;
use App\Manga\Modele\DataObject\Produit;
class ProduitRepository extends AbstractRepository
{
    protected function getNomTable(): string { return 'p_produit'; }
    protected function getNomClePrimaire(): string { return 'idProduit'; }
    protected function getNomsColonnes(): array { return ['idProduit', 'titre', 'auteur', 'description', 'prix']; }
    protected function construireDepuisTableauSQL(array $ligne): Produit
    {
        return new Produit((int)$ligne['idProduit'], $ligne['titre'], $ligne['auteur'], $ligne['description'], (string)$ligne['prix']);
    }
    /** Mots-clés cherchés dans le titre et l'auteur (insensible à la casse et aux accents). @return Produit[] */
    public function rechercher(string $motCle): array
    {
        $sql = 'SELECT * FROM ' . $this->getNomTable() . ' WHERE titre LIKE :motCle OR auteur LIKE :motCle ORDER BY titre';
        $statement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $statement->execute(['motCle' => '%' . addcslashes($motCle, '%_\\') . '%']);
        $objets = [];
        foreach ($statement->fetchAll() as $ligne) $objets[] = $this->construireDepuisTableauSQL($ligne);
        return $objets;
    }
    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Produit $objet */
        return ['idProduit'=>$objet->getIdProduit(), 'titre'=>$objet->getTitre(), 'auteur'=>$objet->getAuteur(), 'description'=>$objet->getDescription(), 'prix'=>$objet->getPrix()];
    }
}
