<?php

namespace App\Controller;

use App\Repository\HaieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class MesureController extends AbstractController
{
    #[Route('/mesure', name: 'app_mesure')]
    public function index(Request $request, Session $session, HaieRepository $haieRepository): Response
    {
        $choix = $request->get('choix');
        $session->set('choix' , $choix);
        $meshaies = $haieRepository->findAll();
        return $this->render('mesure/index.html.twig', [
            'controller_name' => 'MesureController',
            'mesHaies' => $meshaies,
        ]);
    }
}