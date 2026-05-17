<?php

namespace App\Controller\Admin;

use App\Entity\Visionado;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class VisionadoCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Visionado::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield AssociationField::new('usuario');
        yield AssociationField::new('pelicula');
        yield DateTimeField::new('fecha');
        yield BooleanField::new('terminada');
        yield IntegerField::new('marcaTiempoMin', 'Minuto');
        yield IntegerField::new('valoracion')->hideOnIndex();
        yield TextField::new('origen');
    }
}
