<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DepartementController extends AbstractController
{
    #[Route('/departement', name: 'app_departement', methods: ['GET'])]
    public function index(\App\Repository\DepartementRepository $departementRepository): Response
    {
        $departements = $departementRepository->findAll();

        return $this->render('departement/index.html.twig', [
            'controller_name' => 'DepartementController',
            'departements' => $departements,
        ]);
    }
}
