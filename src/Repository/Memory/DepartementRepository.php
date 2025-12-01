<?php
namespace App\Repository\Memory;

use App\Entity\Departement;
use App\Repository\DepartementRepositoryInterface;

class DepartementRepository implements DepartementRepositoryInterface
{
    /** @var Departement[] */
    private array $departements = [];

    private int $autoIncrement = 1;

    public function add(Departement $departement): void
    {
        $this->departements[] = $departement;
    }

    public function create(string $nom): Departement
    {
        $departement = new Departement($this->autoIncrement++, $nom);
        $this->add($departement);
        return $departement;
    }

    public function findAll(): array
    {
        return $this->departements;
    }

    public function findById(int $id): ?Departement
    {
        foreach ($this->departements as $d) {
            if ($d->getId() === $id) {
                return $d;
            }
        }
        return null;
    }
}
