<?php

namespace App\Entity;

use App\Repository\BoulangerieRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BoulangerieRepository::class)]
class Boulangerie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 35)]
    private ?string $nomEtab = null;

    #[ORM\Column(length: 40)]
    private ?string $adresse = null;

    #[ORM\Column(length: 20)]
    private ?string $ville = null;

    #[ORM\Column]
    private ?float $codePo = null;

    #[ORM\Column(length: 255)]
    private ?string $descr = null;

    #[ORM\Column(length: 3)]
    private ?string $consentement = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $heure = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(float $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNomEtab(): ?string
    {
        return $this->nomEtab;
    }

    public function setNomEtab(string $nomEtab): static
    {
        $this->nomEtab = $nomEtab;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getCodePo(): ?float
    {
        return $this->codePo;
    }

    public function setCodePo(float $codePo): static
    {
        $this->codePo = $codePo;

        return $this;
    }

    public function getDescr(): ?string
    {
        return $this->descr;
    }

    public function setDescr(string $descr): static
    {
        $this->descr = $descr;

        return $this;
    }

    public function getConsentement(): ?string
    {
        return $this->consentement;
    }

    public function setConsentement(string $consentement): static
    {
        $this->consentement = $consentement;

        return $this;
    }

    public function getHeure(): ?\DateTime
    {
        return $this->heure;
    }

    public function setHeure(\DateTime $heure): static
    {
        $this->heure = $heure;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }
}
