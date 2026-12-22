<?php
namespace App\Manga\Modele\DataObject;
class Commande extends AbstractDataObject
{
    public function __construct(
        private int $idCommande,
        private ?string $loginUtilisateur,
        private string $dateCommande
    ) {}
    public function getIdCommande(): int { return $this->idCommande; }
    public function getLoginUtilisateur(): ?string { return $this->loginUtilisateur; }
    public function getDateCommande(): string { return $this->dateCommande; }
}
