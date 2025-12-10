<?php

namespace App\DataFixtures;

use App\Entity\Departement;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class DepartementFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $dept = new Departement();
            
            // Colonne: name
            $dept->setName('Departement ' . $i);
            
            // Colonne: is_archived
            $dept->setIsArchived($i % 2 === 0);
            
            // Colonne: creat_at (OBLIGATOIRE selon ta migration)
            $dept->setCreatAt(new \DateTimeImmutable());
            
            // Colonne: update_at (Optionnel dans ta migration pour Departement, on peut laisser null ou mettre une date)
            // $dept->setUpdateAt(new \DateTimeImmutable());

            $manager->persist($dept);
        }

        $manager->flush();
    }
}