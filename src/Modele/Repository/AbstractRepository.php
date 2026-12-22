<?php
namespace App\Manga\Modele\Repository;
use App\Manga\Modele\DataObject\AbstractDataObject;
use PDOException;

/** TD6 : requêtes SQL communes à tous les Repository. */
abstract class AbstractRepository
{
    abstract protected function getNomTable(): string;
    abstract protected function getNomClePrimaire(): string;
    abstract protected function getNomsColonnes(): array;
    abstract protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject;
    abstract protected function formatTableauSQL(AbstractDataObject $objet): array;

    public function recuperer(): array
    {
        $sql = 'SELECT * FROM ' . $this->getNomTable();
        $statement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        $objets = [];
        foreach ($statement->fetchAll() as $ligne) $objets[] = $this->construireDepuisTableauSQL($ligne);
        return $objets;
    }
    public function recupererParClePrimaire(string|int $valeurClePrimaire): ?AbstractDataObject
    {
        $sql = 'SELECT * FROM ' . $this->getNomTable() . ' WHERE ' . $this->getNomClePrimaire() . ' = :cle';
        $statement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $statement->execute(['cle' => $valeurClePrimaire]);
        $ligne = $statement->fetch();
        return $ligne === false ? null : $this->construireDepuisTableauSQL($ligne);
    }
    public function ajouter(AbstractDataObject $objet): bool
    {
        // Pour les produits, la clé primaire est AUTO_INCREMENT : elle est alors null.
        // Tous les autres champs utilisent bien la requête générique du TD6.
        $valeurs = $this->formatTableauSQL($objet);
        $cle = $this->getNomClePrimaire();
        if (array_key_exists($cle, $valeurs) && $valeurs[$cle] === null) {
            unset($valeurs[$cle]);
        }
        $colonnes = array_keys($valeurs);
        $sql = 'INSERT INTO ' . $this->getNomTable() . ' (' . implode(', ', $colonnes) . ') VALUES (:' . implode(', :', $colonnes) . ')';
        try {
            $requete = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
            return $requete->execute($valeurs);
        } catch (PDOException $e) {
            return false;
        }
    }
    public function mettreAJour(AbstractDataObject $objet): bool
    {
        $colonnes = $this->getNomsColonnes();
        $cle = $this->getNomClePrimaire();
        $parties = [];
        foreach ($colonnes as $colonne) if ($colonne !== $cle) $parties[] = "$colonne = :$colonne";
        $sql = 'UPDATE ' . $this->getNomTable() . ' SET ' . implode(', ', $parties) . ' WHERE ' . $cle . ' = :' . $cle;
        try {
            $requete = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
            return $requete->execute($this->formatTableauSQL($objet));
        } catch (PDOException $e) {
            return false;
        }
    }
    public function supprimer(string|int $cle): bool
    {
        $sql = 'DELETE FROM ' . $this->getNomTable() . ' WHERE ' . $this->getNomClePrimaire() . ' = :cle';
        try {
            $requete = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
            $requete->execute(['cle' => $cle]);
            return $requete->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
