<?php

namespace App\Controller\Admin;

use App\Entity\ListaReproduccion;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ListaReproduccionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ListaReproduccion::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('nombre');
        yield TextareaField::new('descripcion')->hideOnIndex();
        yield DateTimeField::new('fechaCreacion')->hideOnForm();
        yield AssociationField::new('usuario');
        yield AssociationField::new('peliculas')->hideOnIndex();
    }
}
