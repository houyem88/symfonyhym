<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HOomeController extends AbstractController
{
    #[Route('/h/oome', name: 'app_h_oome')]
    public function index(): Response
    {
        return $this->render('h_oome/index.html.twig', [
            'controller_name' => 'HOomeController',
        ]);
    }
    #[Route('/bonjour', name: 'bonjour')]
    public function show()
    {
        return new  response(content:"bonjour mes etudiants");
    }
        
}
