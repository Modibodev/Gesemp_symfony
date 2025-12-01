<?php
namespace App\Entity;

class Departement
{
    private int $id;
    private string $nom;

    /** @var Employe[] */
    private array $employes = [];

    public function __construct(int $id, string $nom)
    {
        $this->id = $id;
        $this->nom = $nom;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    /**
     * @return Employe[]
     */
    public function getEmployes(): array
    {
        return $this->employes;
    }

    public function addEmploye(Employe $employe): void
    {
        $this->employes[] = $employe;
    }
}
