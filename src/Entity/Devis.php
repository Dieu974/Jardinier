<?php

namespace App\Entity;

use App\Repository\DevisRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\User;

#[ORM\Entity(repositoryClass: DevisRepository::class)]
class Devis
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $date = null;

    /**
     * @var Collection<int, Tailler>
     */
    #[ORM\OneToMany(targetEntity: Tailler::class, mappedBy: 'devis')]
    private Collection $tailler;

    #[ORM\ManyToOne(inversedBy: 'devis')]
    private ?Client $client = null;

    public function __construct()
    {
        $this->tailler = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDate(): ?string
    {
        return $this->date;
    }

    public function setDate(string $date): static
    {
        $this->date = $date;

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
            $tailler->setDevis($this);
        }

        return $this;
    }

    public function removeTailler(Tailler $tailler): static
    {
        if ($this->tailler->removeElement($tailler)) {
            // set the owning side to null (unless already changed)
            if ($tailler->getDevis() === $this) {
                $tailler->setDevis(null);
            }
        }

        return $this;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getDiscountRate(): float
    {
        $client = $this->getClient();
        if (!$client) {
            return 0.0;
        }

        // si type_client true => entreprise/pro => remise 10%
        return $client->getTypeClient() ? 0.10 : 0.0;
    }

}
