<?php

namespace App\Controller\Admin;

use App\Controller\Admin\ListaReproduccionCrudController;
use App\Controller\Admin\PeliculaCrudController;
use App\Controller\Admin\SuscripcionCrudController;
use App\Controller\Admin\UsuarioCrudController;
use App\Controller\Admin\VisionadoCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()->setTitle('MyNetflix Admin');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'internal:home');
        yield MenuItem::linkTo(UsuarioCrudController::class, 'Usuarios', 'internal:user')->setAction('index');
        yield MenuItem::linkTo(PeliculaCrudController::class, 'Películas')->setAction('index');
        yield MenuItem::linkTo(ListaReproduccionCrudController::class, 'Listas de Reproducción')->setAction('index');
        yield MenuItem::linkTo(SuscripcionCrudController::class, 'Suscripciones')->setAction('index');
        yield MenuItem::linkTo(VisionadoCrudController::class, 'Visionados')->setAction('index');
    }
}
