<?php

namespace App\DataFixtures;

use App\Entity\Employe;
use App\Entity\Departement;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class EmployeFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $departements = $manager->getRepository(Departement::class)->findAll();

        if (count($departements) === 0) {
            return;
        }

        $faker = Factory::create('fr_FR');

        for ($i = 0; $i < 10; $i++) {
            $employe = new Employe();

            // --- Champs Obligatoires ---
            $employe->setNomComplet($faker->name());

            // Le téléphone doit être unique (contrainte SQL)
            $employe->setTelephone($faker->unique()->e164PhoneNumber());

            // Dates obligatoires (NOT NULL dans ta base)
            $employe->setCreatAt(new \DateTimeImmutable());
            $employe->setUpdateAt(new \DateTimeImmutable());

            // --- Champs Optionnels ou Booléens ---
            $employe->setEmbaucheAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-5 years', 'now')));
            $employe->setIsArchived($faker->boolean(10));

            // J'ai retiré setAdresse et setPhoto ici

            // --- Liaison Département ---
            $randomDept = $faker->randomElement($departements);
            $employe->setDepartement($randomDept);

            $manager->persist($employe);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            DepartementFixtures::class,
        ];
    }
}
