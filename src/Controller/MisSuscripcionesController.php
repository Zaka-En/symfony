<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class MisSuscripcionesController extends AbstractController
{
    #[Route('/mis-suscripciones', name: 'app_mis_suscripciones')]
    public function index(): Response
    {
        return $this->render('mis_suscripciones/index.html.twig', [
            'suscripciones' => $this->getUser()->getSuscripciones(),
        ]);
    }
}
