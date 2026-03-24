<?php

namespace App\Entity;

use App\Repository\HaieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Categorie;

#[ORM\Entity(repositoryClass: HaieRepository::class)]
class Haie
{
    #[ORM\Id]
    #[ORM\Column(length: 255)]
    private ?string $code = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 7, scale: 2)]
    private ?string $prix = null;

    #[ORM\ManyToOne(targetEntity: Categorie::class, inversedBy: 'haies')]
    #[ORM\JoinColumn(name: 'lacategorie_id', referencedColumnName: 'id', nullable: true)]
    private ?Categorie $categorie = null;

    /**
     * @var Collection<int, Tailler>
     */
    #[ORM\OneToMany(targetEntity: Tailler::class, mappedBy: 'haie')]
    private Collection $tailler;

    public function __construct()
    {
        $this->tailler = new ArrayCollection();
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix(string $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    /**
     * @return Collection<int, Tailler>
     */
    public function getTailler(): Collection
    {
        return $this->tailler;
    }

    public function addTailler(Tailler $tailler): static
    {
        if (!$this->tailler->contains($tailler)) {
            $this->tailler->add($tailler);
            $tailler->setHaie($this);
        }

        return $this;
    }

    public function removeTailler(Tailler $tailler): static
    {
        if ($this->tailler->removeElement($tailler)) {
            // set the owning side to null (unless already changed)
            if ($tailler->getHaie() === $this) {
                $tailler->setHaie(null);
            }
        }

        return $this;
    }
}
