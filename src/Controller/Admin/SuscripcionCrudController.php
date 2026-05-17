<?php

namespace App\Controller\Admin;

use App\Entity\Suscripcion;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SuscripcionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Suscripcion::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield AssociationField::new('usuario');
        yield TextField::new('tipoPlan', 'Plan');
        yield TextField::new('estado');
        yield DateField::new('fechaInicio');
        yield DateField::new('fechaFin');
        yield MoneyField::new('precioMensual', 'Precio/mes')->setCurrency('EUR');
    }
}
