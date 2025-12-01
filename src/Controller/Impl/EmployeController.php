<?php
namespace App\Controller\Impl;

use App\Entity\Employe;
use App\Entity\Specialite;
use App\Controller\EmployeControllerInterface;
use App\Repository\EmployeRepositoryInterface;
use App\Repository\DepartementRepositoryInterface;

class EmployeController implements EmployeControllerInterface
{
    private EmployeRepositoryInterface $employeRepository;
    private DepartementRepositoryInterface $departementRepository;

    public function __construct(
        EmployeRepositoryInterface $employeRepo,
        DepartementRepositoryInterface $deptRepo
    ) {
        $this->employeRepository = $employeRepo;
        $this->departementRepository = $deptRepo;
    }

    public function addEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $departementId
    ): ?Employe {
        $departement = $this->departementRepository->findById($departementId);

        if ($departement === null) {
            return null; // Département inexistant
        }

        return $this->employeRepository->create(
            $nom,
            $tel,
            $salaire,
            $specialite,
            $departement
        );
    }

    public function getByDepartement(int $departementId): array
    {
        return $this->employeRepository->findByDepartement($departementId);
    }
}
