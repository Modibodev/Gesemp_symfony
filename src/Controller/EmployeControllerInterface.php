<?php
namespace App\Controller;

use App\Entity\Employe;
use App\Entity\Specialite;

interface EmployeControllerInterface
{
    public function addEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $departementId
    ): ?Employe;

    /**
     * @return Employe[]
     */
    public function getByDepartement(int $departementId): array;
}
