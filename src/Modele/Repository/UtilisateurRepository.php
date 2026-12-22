<?php
namespace App\Manga\Modele\Repository;
use App\Manga\Modele\DataObject\AbstractDataObject;
use App\Manga\Modele\DataObject\Utilisateur;
class UtilisateurRepository extends AbstractRepository
{
    protected function getNomTable(): string { return 'p_utilisateur'; }
    protected function getNomClePrimaire(): string { return 'login'; }
    protected function getNomsColonnes(): array
    {
        return ['login', 'nom', 'prenom', 'mdpHache', 'estAdmin', 'email', 'emailAValider', 'nonce'];
    }
    protected function construireDepuisTableauSQL(array $ligne): Utilisateur
    {
        return new Utilisateur($ligne['login'], $ligne['nom'], $ligne['prenom'], $ligne['mdpHache'], (bool)$ligne['estAdmin'], $ligne['email'], $ligne['emailAValider'], $ligne['nonce']);
    }
    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Utilisateur $objet */
        return ['login'=>$objet->getLogin(), 'nom'=>$objet->getNom(), 'prenom'=>$objet->getPrenom(), 'mdpHache'=>$objet->getMdpHache(), 'estAdmin'=>$objet->getEstAdmin()?1:0, 'email'=>$objet->getEmail(), 'emailAValider'=>$objet->getEmailAValider(), 'nonce'=>$objet->getNonce()];
    }
}
