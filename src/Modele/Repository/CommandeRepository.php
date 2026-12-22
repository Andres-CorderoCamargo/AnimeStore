<?php
namespace App\Manga\Modele\Repository;
use App\Manga\Modele\DataObject\AbstractDataObject;
use App\Manga\Modele\DataObject\Commande;
use App\Manga\Modele\DataObject\Produit;
use PDO;

class CommandeRepository extends AbstractRepository
{
    protected function getNomTable(): string { return 'p_commande'; }
    protected function getNomClePrimaire(): string { return 'idCommande'; }
    protected function getNomsColonnes(): array { return ['idCommande', 'loginUtilisateur', 'dateCommande']; }
    protected function construireDepuisTableauSQL(array $ligne): Commande
    {
        return new Commande((int)$ligne['idCommande'], $ligne['loginUtilisateur'], $ligne['dateCommande']);
    }
    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Commande $objet */
        return ['idCommande'=>$objet->getIdCommande(), 'loginUtilisateur'=>$objet->getLoginUtilisateur(), 'dateCommande'=>$objet->getDateCommande()];
    }
    public function recupererPourUtilisateur(string $login): array
    {
        $statement = ConnexionBaseDeDonnees::getPdo()->prepare('SELECT * FROM p_commande WHERE loginUtilisateur = :login ORDER BY dateCommande DESC, idCommande DESC');
        $statement->execute(['login'=>$login]);
        return array_map(fn (array $ligne): Commande => $this->construireDepuisTableauSQL($ligne), $statement->fetchAll());
    }
    public function recupererProduits(Commande $commande): array
    {
        // TD : table d'association + jointure avec le catalogue (produit éventuellement supprimé).
        $sql = 'SELECT cp.titreManga, cp.prixAchat, p.auteur FROM p_commande_produit cp LEFT JOIN p_produit p ON p.idProduit = cp.idProduit WHERE cp.idCommande = :id ORDER BY cp.idLigne';
        $statement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $statement->execute(['id'=>$commande->getIdCommande()]);
        return $statement->fetchAll();
    }
    /** @param Produit[] $produits */
    public function creerDepuisPanier(string $login, array $produits): bool
    {
        if (count($produits) === 0) return false;
        $pdo = ConnexionBaseDeDonnees::getPdo();
        try {
            $pdo->beginTransaction();
            $commande = $pdo->prepare('INSERT INTO p_commande (loginUtilisateur, dateCommande) VALUES (:login, NOW())');
            $commande->execute(['login'=>$login]);
            $idCommande = (int)$pdo->lastInsertId();
            $ligne = $pdo->prepare('INSERT INTO p_commande_produit (idCommande, idProduit, titreManga, prixAchat) VALUES (:idCommande, :idProduit, :titre, :prix)');
            foreach ($produits as $produit) {
                $ligne->execute(['idCommande'=>$idCommande, 'idProduit'=>$produit->getIdProduit(), 'titre'=>$produit->getTitre(), 'prix'=>$produit->getPrix()]);
            }
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            return false;
        }
    }
}
