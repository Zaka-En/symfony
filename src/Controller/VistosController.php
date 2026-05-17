<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted("ROLE_USER")]
class VistosController extends AbstractController
{
    #[Route("/vistos", name: "app_vistos")]
    public function index(): Response
    {
        return $this->render("vistos/index.html.twig", [
            "visionados" => $this->getUser()->getVisionados(),
        ]);
    }
}
