<?php

class Etudiant 
{
    /**
     * En PHP 8, déclarer 'private' dans le constructeur 
     * crée et initialise automatiquement la propriété.
     */
    public function __construct(
        private int $id,
        private string $nom,
        private string $prenom,
        private string $ville,
        private string $sexe
    ) {}

    // --- Getters ---

    public function getId(): int 
    {
        return $this->id;
    }

    public function getNom(): string 
    {
        return $this->nom;
    }

    public function getPrenom(): string 
    {
        return $this->prenom;
    }

    public function getVille(): string 
    {
        return $this->ville;
    }

    public function getSexe(): string 
    {
        return $this->sexe;
    }
}