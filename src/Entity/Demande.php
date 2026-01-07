<?php

namespace App\Entity;

use App\Enum\Prestation;
use App\Enum\Specialite;
use App\Enum\StatutDemande;
use App\Enum\TypeDemande;
use App\Repository\DemandeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeRepository::class)]
class Demande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ? int $id = null;

    #[ORM\Column(enumType: TypeDemande::class)]
    private ?TypeDemande $type = null;

    #[ORM\Column(enumType: StatutDemande::class)]
    private ?StatutDemande $statut = null;

    #[ORM\Column(enumType: Specialite::class, nullable: true)]
    private ?Specialite $specialite = null;

    #[ORM\Column(enumType: Prestation::class, nullable: true)]
    private ?Prestation $prestation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateSouhaitee = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaire = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateCreation = null;

    #[ORM\ManyToOne(inversedBy:  'demandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Patient $patient = null;

    public function __construct()
    {
        $this->dateCreation = new \DateTime();
        $this->statut = StatutDemande:: EN_ATTENTE;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?TypeDemande
    {
        return $this->type;
    }

    public function setType(TypeDemande $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getStatut(): ?StatutDemande
    {
        return $this->statut;
    }

    public function setStatut(StatutDemande $statut): static
    {
        $this->statut = $statut;
        return $this;
    }

    public function getSpecialite(): ?Specialite
    {
        return $this->specialite;
    }

    public function setSpecialite(?Specialite $specialite): static
    {
        $this->specialite = $specialite;
        return $this;
    }

    public function getPrestation(): ?Prestation
    {
        return $this->prestation;
    }

    public function setPrestation(?Prestation $prestation): static
    {
        $this->prestation = $prestation;
        return $this;
    }

    public function getDateSouhaitee(): ?\DateTimeInterface
    {
        return $this->dateSouhaitee;
    }

    public function setDateSouhaitee(\DateTimeInterface $dateSouhaitee): static
    {
        $this->dateSouhaitee = $dateSouhaitee;
        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(? string $commentaire): static
    {
        $this->commentaire = $commentaire;
        return $this;
    }

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeInterface $dateCreation): static
    {
        $this->dateCreation = $dateCreation;
        return $this;
    }

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(? Patient $patient): static
    {
        $this->patient = $patient;
        return $this;
    }
}