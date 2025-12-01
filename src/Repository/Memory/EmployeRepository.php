<?php
namespace App\Repository\Memory;

use App\Entity\Employe;
use App\Repository\EmployeRepositoryInterface;

class EmployeRepository implements EmployeRepositoryInterface
{
    /** @var Employe[] */
    private array $employes = [];

    private int $autoIncrement = 1;

    public function add(Employe $employe): void
    {
        $this->employes[] = $employe;
    }

    public function create(
        string $nom,
        string $tel,
        float $salaire,
        \App\Entity\Specialite $specialite,
        \App\Entity\Departement $departement
    ): Employe {
        $employe = new Employe(
            $this->autoIncrement++,
            $nom,
            $tel,
            $salaire,
            $specialite,
            $departement
        );

        $this->add($employe);

        // mise à jour relation bidirectionnelle
        $departement->addEmploye($employe);

        return $employe;
    }

    public function findAll(): array
    {
        return $this->employes;
    }

    public function findByDepartement(int $departementId): array
    {
        $result = [];

        foreach ($this->employes as $e) {
            if ($e->getDepartement()->getId() === $departementId) {
                $result[] = $e;
            }
        }

        return $result;
    }
}
