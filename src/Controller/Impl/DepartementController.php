<?php
namespace App\Controller\Impl;

use App\Entity\Departement;
use App\Controller\DepartementControllerInterface;
use App\Repository\DepartementRepositoryInterface;

class DepartementController implements DepartementControllerInterface
{
    private DepartementRepositoryInterface $departementRepository;

    public function __construct(DepartementRepositoryInterface $repo)
    {
        $this->departementRepository = $repo;
    }

    public function addDepartement(string $nom): Departement
    {
        return $this->departementRepository->create($nom);
    }

    public function getAll(): array
    {
        return $this->departementRepository->findAll();
    }

    public function findById(int $id): ?Departement
    {
        return $this->departementRepository->findById($id);
    }
}
