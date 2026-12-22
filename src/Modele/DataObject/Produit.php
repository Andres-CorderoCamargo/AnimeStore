<?php

namespace App\Manga\Modele\DataObject;

class Produit extends AbstractDataObject
{
    public function __construct(
        private ?int $idProduit,
        private string $titre,
        private string $auteur,
        private string $description,
        private string $prix
    ) {}

    public function getIdProduit(): ?int {
        return $this->idProduit;
    }

    public function getTitre(): string {
        return $this->titre;
    }

    public function getAuteur(): string {
        return $this->auteur;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getPrix(): string {
        return $this->prix; 
    }

    public function setTitre(string $titre): void { 
        $this->titre = $titre; 
    }

    public function setAuteur(string $auteur): void { 
        $this->auteur = $auteur;
    }

    public function setDescription(string $description): void {
        $this->description = $description;
    }

    public function setPrix(string $prix): void { 
        $this->prix = $prix; 
    }
}
