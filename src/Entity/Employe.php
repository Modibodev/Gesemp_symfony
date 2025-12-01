<?php
namespace App\Entity;

class Employe
{
    private int $id;
    private string $nom;
    private string $tel;
    private float $salaire;
    private Specialite $specialite;
    private Departement $departement;

    public function __construct(
        int $id,
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        Departement $departement
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->tel = $tel;
        $this->salaire = $salaire;
        $this->specialite = $specialite;
        $this->departement = $departement;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getTel(): string
    {
        return $this->tel;
    }

    public function getSalaire(): float
    {
        return $this->salaire;
    }

    public function getSpecialite(): Specialite
    {
        return $this->specialite;
    }

    public function getDepartement(): Departement
    {
        return $this->departement;
    }
}
