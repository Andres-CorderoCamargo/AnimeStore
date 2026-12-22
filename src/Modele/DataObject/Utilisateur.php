<?php
namespace App\Manga\Modele\DataObject;
class Utilisateur extends AbstractDataObject
{
    public function __construct(
        private string $login,
        private string $nom,
        private string $prenom,
        private string $mdpHache,
        private bool $estAdmin,
        private ?string $email,
        private ?string $emailAValider,
        private ?string $nonce
    ) {}
    public function getLogin(): string { return $this->login; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getMdpHache(): string { return $this->mdpHache; }
    public function getEstAdmin(): bool { return $this->estAdmin; }
    public function getEmail(): ?string { return $this->email; }
    public function getEmailAValider(): ?string { return $this->emailAValider; }
    public function getNonce(): ?string { return $this->nonce; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setPrenom(string $prenom): void { $this->prenom = $prenom; }
    public function setMdpHache(string $mdpHache): void { $this->mdpHache = $mdpHache; }
    public function setEstAdmin(bool $estAdmin): void { $this->estAdmin = $estAdmin; }
    public function setEmail(?string $email): void { $this->email = $email; }
    public function setEmailAValider(?string $emailAValider): void { $this->emailAValider = $emailAValider; }
    public function setNonce(?string $nonce): void { $this->nonce = $nonce; }
}
