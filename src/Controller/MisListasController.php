<?php

namespace App\Controller;

use App\Entity\ListaReproduccion;
use App\Entity\Pelicula;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class MisListasController extends AbstractController
{
    #[Route('/mis-listas', name: 'app_mis_listas')]
    public function index(): Response
    {
        return $this->render('mis_listas/index.html.twig', [
            'listas' => $this->getUser()->getListasReproduccion(),
        ]);
    }

    #[Route('/lista/agregar/{id}', name: 'app_lista_agregar', methods: ['POST'])]
    public function agregar(Pelicula $pelicula, EntityManagerInterface $em): Response
    {
        $usuario = $this->getUser();
        $listas = $usuario->getListasReproduccion();

        if ($listas->isEmpty()) {
            $lista = new ListaReproduccion();
            $lista->setNombre('Mi lista');
            $lista->setUsuario($usuario);
            $em->persist($lista);
        } else {
            $lista = $listas->first();
        }

        if (!$lista->getPeliculas()->contains($pelicula)) {
            $lista->addPelicula($pelicula);
        }

        $em->flush();

        return $this->redirectToRoute('app_catalogo');
    }

    #[Route('/lista/eliminar/{listaId}/{peliculaId}', name: 'app_lista_eliminar', methods: ['POST'])]
    public function eliminar(
        string $listaId,
        string $peliculaId,
        EntityManagerInterface $em,
    ): Response {
        $lista = $em->find(ListaReproduccion::class, $listaId);
        $pelicula = $em->find(Pelicula::class, $peliculaId);

        if ($lista && $pelicula && $lista->getUsuario() === $this->getUser()) {
            $lista->removePelicula($pelicula);
            $em->flush();
        }

        return $this->redirectToRoute('app_mis_listas');
    }
}
