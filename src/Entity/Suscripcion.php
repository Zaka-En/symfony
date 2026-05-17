<?php

namespace App\Entity;

use App\Repository\SuscripcionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: SuscripcionRepository::class)]
#[ORM\Table(name: 'suscripcion')]
class Suscripcion
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
    private ?Uuid $id = null;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $fechaInicio;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $fechaFin;

    #[ORM\Column(type: 'decimal', precision: 8, scale: 2)]
    private string $precioMensual;

    #[ORM\Column(length: 50)]
    private string $tipoPlan;

    #[ORM\Column(length: 50)]
    private string $estado;

    #[ORM\ManyToOne(targetEntity: Usuario::class, inversedBy: 'suscripciones')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuario $usuario = null;

    #[ORM\OneToMany(targetEntity: Pelicula::class, mappedBy: 'suscripcion')]
    private Collection $peliculas;

    public function __construct()
    {
        $this->peliculas = new ArrayCollection();
    }

    public function getId(): ?Uuid
    {
        return $this->id;
    }

    public function getFechaInicio(): \DateTimeInterface
    {
        return $this->fechaInicio;
    }

    public function setFechaInicio(\DateTimeInterface $fechaInicio): static
    {
        $this->fechaInicio = $fechaInicio;
        return $this;
    }

    public function getFechaFin(): \DateTimeInterface
    {
        return $this->fechaFin;
    }

    public function setFechaFin(\DateTimeInterface $fechaFin): static
    {
        $this->fechaFin = $fechaFin;
        return $this;
    }

    public function getPrecioMensual(): string
    {
        return $this->precioMensual;
    }

    public function setPrecioMensual(string $precioMensual): static
    {
        $this->precioMensual = $precioMensual;
        return $this;
    }

    public function getTipoPlan(): string
    {
        return $this->tipoPlan;
    }

    public function setTipoPlan(string $tipoPlan): static
    {
        $this->tipoPlan = $tipoPlan;
        return $this;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function setEstado(string $estado): static
    {
        $this->estado = $estado;
        return $this;
    }

    public function getUsuario(): ?Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(?Usuario $usuario): static
    {
        $this->usuario = $usuario;
        return $this;
    }

    /** @return Collection<int, Pelicula> */
    public function getPeliculas(): Collection
    {
        return $this->peliculas;
    }

    public function addPelicula(Pelicula $pelicula): static
    {
        if (!$this->peliculas->contains($pelicula)) {
            $this->peliculas->add($pelicula);
            $pelicula->setSuscripcion($this);
        }
        return $this;
    }

    public function removePelicula(Pelicula $pelicula): static
    {
        if ($this->peliculas->removeElement($pelicula)) {
            if ($pelicula->getSuscripcion() === $this) {
                $pelicula->setSuscripcion(null);
            }
        }
        return $this;
    }
}
