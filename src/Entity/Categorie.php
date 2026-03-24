<?php

namespace App\Entity;

use App\Repository\CategorieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategorieRepository::class)]
class Categorie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $lybelle = null;

    /**
     * @var Collection<int, Haie>
     */
    #[ORM\OneToMany(targetEntity: Haie::class, mappedBy: 'lacategorie')]
    private Collection $haies;

    public function __construct()
    {
        $this->haies = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLybelle(): ?string
    {
        return $this->lybelle;
    }

    public function setLybelle(string $lybelle): static
    {
        $this->lybelle = $lybelle;

        return $this;
    }

    /**
     * @return Collection<int, Haie>
     */
    public function getHaies(): Collection
    {
        return $this->haies;
    }

    public function addHaie(Haie $haie): static
    {
        if (!$this->haies->contains($haie)) {
            $this->haies->add($haie);
            $haie->setLacategorie($this);
        }

        return $this;
    }

    public function removeHaie(Haie $haie): static
    {
        if ($this->haies->removeElement($haie)) {
            // set the owning side to null (unless already changed)
            if ($haie->getLacategorie() === $this) {
                $haie->setLacategorie(null);
            }
        }

        return $this;
    }
}
