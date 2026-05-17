<?php

namespace App\Entity;

use App\Repository\PeliculaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: PeliculaRepository::class)]
#[ORM\Table(name: "pelicula")]
class Pelicula
{
    #[ORM\Id]
    #[ORM\Column(type: "uuid", unique: true)]
    #[ORM\GeneratedValue(strategy: "CUSTOM")]
    #[ORM\CustomIdGenerator(class: "doctrine.uuid_generator")]
    private ?Uuid $id = null;

    #[ORM\Column(length: 255)]
    private string $titulo;

    #[ORM\Column(type: "text")]
    private string $descripcion;

    #[ORM\Column(type: "integer")]
    private int $duracionMin;

    #[ORM\Column(type: "date")]
    private \DateTimeInterface $fechaEstreno;

    #[ORM\Column(length: 100)]
    private string $pais;

    #[ORM\Column(length: 50)]
    private string $clasificacionEdad;

    #[ORM\Column(length: 500)]
    private string $portadaURL;

    #[ORM\Column(type: "json")]
    private array $audios = [];

    #[ORM\Column(type: "json")]
    private array $subtitulos = [];

    #[ORM\Column(type: "json")]
    private array $generos = [];

    #[ORM\Column(length: 500)]
    private string $rutaArchivo;

    #[ORM\Column(length: 50)]
    private string $formatoVideo;

    #[ORM\ManyToOne(targetEntity: Suscripcion::class, inversedBy: "peliculas")]
    #[ORM\JoinColumn(nullable: true)]
    private ?Suscripcion $suscripcion = null;

    #[
        ORM\ManyToMany(
            targetEntity: ListaReproduccion::class,
            mappedBy: "peliculas",
        ),
    ]
    private Collection $listasReproduccion;

    #[ORM\OneToMany(targetEntity: Visionado::class, mappedBy: "pelicula")]
    private Collection $visionados;

    public function __construct()
    {
        $this->listasReproduccion = new ArrayCollection();
        $this->visionados = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->titulo;
    }

    public function getId(): ?Uuid
    {
        return $this->id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): static
    {
        $this->titulo = $titulo;
        return $this;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function getDuracionMin(): int
    {
        return $this->duracionMin;
    }

    public function setDuracionMin(int $duracionMin): static
    {
        $this->duracionMin = $duracionMin;
        return $this;
    }

    public function getFechaEstreno(): \DateTimeInterface
    {
        return $this->fechaEstreno;
    }

    public function setFechaEstreno(\DateTimeInterface $fechaEstreno): static
    {
        $this->fechaEstreno = $fechaEstreno;
        return $this;
    }

    public function getPais(): string
    {
        return $this->pais;
    }

    public function setPais(string $pais): static
    {
        $this->pais = $pais;
        return $this;
    }

    public function getClasificacionEdad(): string
    {
        return $this->clasificacionEdad;
    }

    public function setClasificacionEdad(string $clasificacionEdad): static
    {
        $this->clasificacionEdad = $clasificacionEdad;
        return $this;
    }

    public function getPortadaURL(): string
    {
        return $this->portadaURL;
    }

    public function setPortadaURL(string $portadaURL): static
    {
        $this->portadaURL = $portadaURL;
        return $this;
    }

    public function getAudios(): array
    {
        return $this->audios;
    }

    public function setAudios(array $audios): static
    {
        $this->audios = $audios;
        return $this;
    }

    public function getSubtitulos(): array
    {
        return $this->subtitulos;
    }

    public function setSubtitulos(array $subtitulos): static
    {
        $this->subtitulos = $subtitulos;
        return $this;
    }

    public function getGeneros(): array
    {
        return $this->generos;
    }

    public function setGeneros(array $generos): static
    {
        $this->generos = $generos;
        return $this;
    }

    public function getRutaArchivo(): string
    {
        return $this->rutaArchivo;
    }

    public function setRutaArchivo(string $rutaArchivo): static
    {
        $this->rutaArchivo = $rutaArchivo;
        return $this;
    }

    public function getFormatoVideo(): string
    {
        return $this->formatoVideo;
    }

    public function setFormatoVideo(string $formatoVideo): static
    {
        $this->formatoVideo = $formatoVideo;
        return $this;
    }

    public function getSuscripcion(): ?Suscripcion
    {
        return $this->suscripcion;
    }

    public function setSuscripcion(?Suscripcion $suscripcion): static
    {
        $this->suscripcion = $suscripcion;
        return $this;
    }

    /** @return Collection<int, ListaReproduccion> */
    public function getListasReproduccion(): Collection
    {
        return $this->listasReproduccion;
    }

    /** @return Collection<int, Visionado> */
    public function getVisionados(): Collection
    {
        return $this->visionados;
    }

    public function addVisionado(Visionado $visionado): static
    {
        if (!$this->visionados->contains($visionado)) {
            $this->visionados->add($visionado);
            $visionado->setPelicula($this);
        }
        return $this;
    }

    public function removeVisionado(Visionado $visionado): static
    {
        if ($this->visionados->removeElement($visionado)) {
            if ($visionado->getPelicula() === $this) {
                $visionado->setPelicula(null);
            }
        }
        return $this;
    }
}
