<?php
namespace App\Repository;

use App\Entity\Departement;

interface DepartementRepositoryInterface
{
    public function add(Departement $departement): void;

    public function create(string $nom): Departement;

    /**
     * @return Departement[]
     */
    public function findAll(): array;

    public function findById(int $id): ?Departement;
}
