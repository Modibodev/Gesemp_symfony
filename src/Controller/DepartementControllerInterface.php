<?php
namespace App\Controller;

use App\Entity\Departement;

interface DepartementControllerInterface
{
    public function addDepartement(string $nom): Departement;

    /**
     * @return Departement[]
     */
    public function getAll(): array;

    public function findById(int $id): ?Departement;
}
