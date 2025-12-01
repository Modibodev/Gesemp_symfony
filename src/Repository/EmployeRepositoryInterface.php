<?php
namespace App\Repository;

use App\Entity\Employe;
use App\Entity\Specialite;
use App\Entity\Departement;

interface EmployeRepositoryInterface
{
    public function add(Employe $employe): void;

    public function create(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        Departement $departement
    ): Employe;

    /**
     * @return Employe[]
     */
    public function findAll(): array;

    /**
     * @return Employe[]
     */
    public function findByDepartement(int $departementId): array;
}
