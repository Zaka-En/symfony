<?php

namespace App\Controller;

use App\Entity\Pelicula;
use App\Entity\Visionado;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class PeliculaController extends AbstractController
{
    #[Route('/pelicula/{id}', name: 'app_pelicula_ver')]
    public function ver(Pelicula $pelicula): Response
    {
        return $this->render('pelicula/ver.html.twig', [
            'pelicula' => $pelicula,
        ]);
    }

    #[Route('/pelicula/{id}/archivo', name: 'app_pelicula_stream')]
    public function archivo(Pelicula $pelicula, EntityManagerInterface $em): BinaryFileResponse
    {
        $ruta = $this->getParameter('kernel.project_dir') . '/peliculas/' . $pelicula->getRutaArchivo();

        $visionado = new Visionado();
        $visionado->setUsuario($this->getUser());
        $visionado->setPelicula($pelicula);
        $visionado->setOrigen('FueraLista');
        $em->persist($visionado);
        $em->flush();

        return new BinaryFileResponse($ruta);
    }
}
