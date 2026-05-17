<?php

namespace App\Controller;

use App\Repository\PeliculaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class CatalogoController extends AbstractController
{
    #[Route('/catalogo', name: 'app_catalogo')]
    public function index(PeliculaRepository $repo): Response
    {
        return $this->render('catalogo/index.html.twig', [
            'peliculas' => $repo->findAll(),
        ]);
    }
}
