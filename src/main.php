<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Core\ControllerFactory;
use App\Entity\Specialite;

// Récupération des controllers
$departementController = ControllerFactory::getDepartementController();
$employeController = ControllerFactory::getEmployeController();

function menu(): void
{
    echo "\n===== MENU PRINCIPAL =====\n";
    echo "1. Ajouter un Département\n";
    echo "2. Lister les Départements\n";
    echo "3. Ajouter un Employé\n";
    echo "4. Lister les Employés d’un Département\n";
    echo "5. Quitter\n";
    echo "Votre choix : ";
}

while (true) {

    menu();
    $choix = trim(readline());

    switch ($choix) {

        case "1":
            echo "Nom du département : ";
            $nom = trim(readline());

            $d = $departementController->addDepartement($nom);

            echo "Département ajouté : {$d->getNom()} (ID = {$d->getId()})\n";
            break;

        case "2":
            $depts = $departementController->getAll();

            echo "\n=== Liste des Départements ===\n";

            if (empty($depts)) {
                echo "Aucun département enregistré.\n";
            } else {
                foreach ($depts as $d) {
                    echo "[{$d->getId()}] {$d->getNom()}\n";
                }
            }
            break;

        case "3":
            echo "Nom de l'employé : ";
            $nom = trim(readline());

            echo "Téléphone : ";
            $tel = trim(readline());

            echo "Salaire : ";
            $salaire = (float) trim(readline());

            echo "Spécialité (1=FULLSTACK, 2=BACKEND, 3=FRONTEND) : ";
            $specChoice = trim(readline());

            $specialite = match ($specChoice) {
                "1" => Specialite::FULLSTACK,
                "2" => Specialite::BACKEND,
                "3" => Specialite::FRONTEND,
                default => Specialite::FULLSTACK
            };

            echo "ID du département : ";
            $deptId = (int) trim(readline());

            $emp = $employeController->addEmploye(
                $nom,
                $tel,
                $salaire,
                $specialite,
                $deptId
            );

            if ($emp === null) {
                echo " Département introuvable\n";
            } else {
                echo " Employé ajouté : {$emp->getNom()} (ID={$emp->getId()})\n";
            }
            break;

        case "4":
            echo "ID du département : ";
            $deptId = (int) trim(readline());

            $emps = $employeController->getByDepartement($deptId);

            echo "\n Employés du Département $deptId ===\n";

            if (empty($emps)) {
                echo "Aucun employé trouvé.\n";
            } else {
                foreach ($emps as $e) {
                    echo "[{$e->getId()}] {$e->getNom()} | {$e->getTel()} | "
                        . "{$e->getSpecialite()->value} | {$e->getSalaire()}\n";
                }
            }
            break;

        case "5":
            echo "sortie!\n";
            exit;

        default:
            echo " Choix invalide \n";
    }
}
