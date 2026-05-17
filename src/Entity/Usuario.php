<?php

namespace App\Entity;

use App\Enum\RolEnum;
use App\Repository\UsuarioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: UsuarioRepository::class)]
#[ORM\Table(name: "usuario")]
class Usuario implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\Column(type: "uuid", unique: true)]
    #[ORM\GeneratedValue(strategy: "CUSTOM")]
    #[ORM\CustomIdGenerator(class: "doctrine.uuid_generator")]
    private ?Uuid $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    #[ORM\Column(length: 255)]
    private string $passwordHash;

    #[ORM\Column(length: 100)]
    private string $nombre;

    #[ORM\Column(type: "datetime")]
    private \DateTimeInterface $fechaRegistro;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $metodoPagoEnmascarado = null;

    #[ORM\Column(length: 50)]
    private string $estado;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $metodoPagoTipo = null;

    #[ORM\Column(length: 50)]
    private string $rol;

    #[ORM\OneToMany(
        targetEntity: ListaReproduccion::class,
        mappedBy: "usuario",
        cascade: ["persist", "remove"],
    )]
    private Collection $listasReproduccion;

    #[ORM\OneToMany(
        targetEntity: Suscripcion::class,
        mappedBy: "usuario",
        cascade: ["persist", "remove"],
    )]
    private Collection $suscripciones;

    #[ORM\OneToMany(
        targetEntity: Visionado::class,
        mappedBy: "usuario",
        cascade: ["persist", "remove"],
    )]
    private Collection $visionados;

    public function __construct()
    {
        $this->listasReproduccion = new ArrayCollection();
        $this->suscripciones = new ArrayCollection();
        $this->visionados = new ArrayCollection();
        $this->fechaRegistro = new \DateTime();
        $this->rol = RolEnum::USER->value;
        $this->estado = 'Activo';
    }

    public function __toString(): string
    {
        return $this->nombre . ' <' . $this->email . '>';
    }

    public function getId(): ?Uuid
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getRoles(): array
    {
        return $this->rol === RolEnum::ADMIN->value
            ? ['ROLE_ADMIN', 'ROLE_USER']
            : ['ROLE_USER'];
    }

    public function getPassword(): string
    {
        return $this->passwordHash;
    }

    public function eraseCredentials(): void {}

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function setPasswordHash(string $passwordHash): static
    {
        $this->passwordHash = $passwordHash;
        return $this;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getFechaRegistro(): \DateTimeInterface
    {
        return $this->fechaRegistro;
    }

    public function setFechaRegistro(\DateTimeInterface $fechaRegistro): static
    {
        $this->fechaRegistro = $fechaRegistro;
        return $this;
    }

    public function getMetodoPagoEnmascarado(): ?string
    {
        return $this->metodoPagoEnmascarado;
    }

    public function setMetodoPagoEnmascarado(?string $metodoPagoEnmascarado): static
    {
        $this->metodoPagoEnmascarado = $metodoPagoEnmascarado;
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

    public function getMetodoPagoTipo(): ?string
    {
        return $this->metodoPagoTipo;
    }

    public function setMetodoPagoTipo(?string $metodoPagoTipo): static
    {
        $this->metodoPagoTipo = $metodoPagoTipo;
        return $this;
    }

    public function getRol(): string
    {
        return $this->rol;
    }

    public function setRol(RolEnum $rol): static
    {
        $this->rol = $rol->value;
        return $this;
    }

    /** @return Collection<int, ListaReproduccion> */
    public function getListasReproduccion(): Collection
    {
        return $this->listasReproduccion;
    }

    public function addListaReproduccion(ListaReproduccion $lista): static
    {
        if (!$this->listasReproduccion->contains($lista)) {
            $this->listasReproduccion->add($lista);
            $lista->setUsuario($this);
        }
        return $this;
    }

    public function removeListaReproduccion(ListaReproduccion $lista): static
    {
        if ($this->listasReproduccion->removeElement($lista)) {
            if ($lista->getUsuario() === $this) {
                $lista->setUsuario(null);
            }
        }
        return $this;
    }

    /** @return Collection<int, Suscripcion> */
    public function getSuscripciones(): Collection
    {
        return $this->suscripciones;
    }

    public function addSuscripcion(Suscripcion $suscripcion): static
    {
        if (!$this->suscripciones->contains($suscripcion)) {
            $this->suscripciones->add($suscripcion);
            $suscripcion->setUsuario($this);
        }
        return $this;
    }

    public function removeSuscripcion(Suscripcion $suscripcion): static
    {
        if ($this->suscripciones->removeElement($suscripcion)) {
            if ($suscripcion->getUsuario() === $this) {
                $suscripcion->setUsuario(null);
            }
        }
        return $this;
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
            $visionado->setUsuario($this);
        }
        return $this;
    }

    public function removeVisionado(Visionado $visionado): static
    {
        if ($this->visionados->removeElement($visionado)) {
            if ($visionado->getUsuario() === $this) {
                $visionado->setUsuario(null);
            }
        }
        return $this;
    }
}
