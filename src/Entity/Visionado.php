<?php

namespace App\Entity;

use App\Repository\VisionadoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: VisionadoRepository::class)]
#[ORM\Table(name: 'visionado')]
class Visionado
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
    private ?Uuid $id = null;

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $fecha;

    #[ORM\Column(type: 'boolean')]
    private bool $terminada = false;

    #[ORM\Column(type: 'integer')]
    private int $marcaTiempoMin = 0;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $valoracion = null;

    #[ORM\Column(length: 50)]
    private string $origen;

    #[ORM\ManyToOne(targetEntity: Usuario::class, inversedBy: 'visionados')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuario $usuario = null;

    #[ORM\ManyToOne(targetEntity: Pelicula::class, inversedBy: 'visionados')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pelicula $pelicula = null;

    public function __construct()
    {
        $this->fecha = new \DateTime();
    }

    public function getId(): ?Uuid
    {
        return $this->id;
    }

    public function getFecha(): \DateTimeInterface
    {
        return $this->fecha;
    }

    public function setFecha(\DateTimeInterface $fecha): static
    {
        $this->fecha = $fecha;
        return $this;
    }

    public function isTerminada(): bool
    {
        return $this->terminada;
    }

    public function setTerminada(bool $terminada): static
    {
        $this->terminada = $terminada;
        return $this;
    }

    public function getMarcaTiempoMin(): int
    {
        return $this->marcaTiempoMin;
    }

    public function setMarcaTiempoMin(int $marcaTiempoMin): static
    {
        $this->marcaTiempoMin = $marcaTiempoMin;
        return $this;
    }

    public function getValoracion(): ?int
    {
        return $this->valoracion;
    }

    public function setValoracion(?int $valoracion): static
    {
        $this->valoracion = $valoracion;
        return $this;
    }

    public function getOrigen(): string
    {
        return $this->origen;
    }

    public function setOrigen(string $origen): static
    {
        $this->origen = $origen;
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

    public function getPelicula(): ?Pelicula
    {
        return $this->pelicula;
    }

    public function setPelicula(?Pelicula $pelicula): static
    {
        $this->pelicula = $pelicula;
        return $this;
    }
}
