<?php
namespace App\Core;

use App\Repository\Memory\DepartementRepository;
use App\Repository\Memory\EmployeRepository;

class RepositoryFactory
{
    private static ?DepartementRepository $departementRepo = null;
    private static ?EmployeRepository $employeRepo = null;

    public static function getDepartementRepository(): DepartementRepository
    {
        if (self::$departementRepo === null) {
            self::$departementRepo = new DepartementRepository();
        }
        return self::$departementRepo;
    }

    public static function getEmployeRepository(): EmployeRepository
    {
        if (self::$employeRepo === null) {
            self::$employeRepo = new EmployeRepository();
        }
        return self::$employeRepo;
    }
}
