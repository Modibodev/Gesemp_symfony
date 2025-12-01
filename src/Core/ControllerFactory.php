<?php
namespace App\Core;

use App\Controller\Impl\DepartementController;
use App\Controller\Impl\EmployeController;

class ControllerFactory
{
    private static ?DepartementController $departementController = null;
    private static ?EmployeController $employeController = null;

    public static function getDepartementController(): DepartementController
    {
        if (self::$departementController === null) {
            self::$departementController = new DepartementController(
                RepositoryFactory::getDepartementRepository()
            );
        }

        return self::$departementController;
    }

    public static function getEmployeController(): EmployeController
    {
        if (self::$employeController === null) {
            self::$employeController = new EmployeController(
                RepositoryFactory::getEmployeRepository(),
                RepositoryFactory::getDepartementRepository()
            );
        }

        return self::$employeController;
    }
}
