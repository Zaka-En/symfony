<?php

namespace App\Controller\Admin;

use App\Entity\Pelicula;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class PeliculaCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Pelicula::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('titulo');
        yield TextareaField::new('descripcion')->hideOnIndex();
        yield IntegerField::new('duracionMin', 'Duración (min)');
        yield DateField::new('fechaEstreno');
        yield TextField::new('pais');
        yield TextField::new('clasificacionEdad', 'Clasificación');
        yield TextField::new('formatoVideo', 'Formato');
        yield ArrayField::new('generos')->hideOnIndex();
        yield ArrayField::new('audios')->hideOnIndex();
        yield ArrayField::new('subtitulos')->hideOnIndex();
        yield TextField::new('portadaURL', 'Portada URL')->hideOnIndex();
        yield TextField::new('rutaArchivo', 'Ruta Archivo')->hideOnIndex();
    }
}
