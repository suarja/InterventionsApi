<?php

namespace App\Entity;

use App\Repository\InterventionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InterventionRepository::class)]
class Intervention
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['interventions.index', 'photos.list', 'interventions.show'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['interventions.index', 'photos.list', 'interventions.show'])]
    #[Assert\NotBlank]
    private ?string $serviceReference = null;

    #[ORM\Column(length: 255)]
    #[Groups(['interventions.index', 'photos.list', 'interventions.show'])]
    #[Assert\NotBlank]
    private ?string $internalOrder = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['interventions.index', 'photos.list', 'interventions.show'])]
    private ?\DateTime $createdAt = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['interventions.show'])]
    private ?string $description = null;

    /**
     * @var Collection<int, Photo>
     */
    #[ORM\OneToMany(targetEntity: Photo::class, mappedBy: 'intervention', orphanRemoval: true)]
    #[Groups(['interventions.show'])]
    private Collection $photos;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Groups(['interventions.index', 'photos.list'])]
    private ?\DateTime $interventionDate = null;

    public function __construct()
    {
        $this->photos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getServiceReference(): ?string
    {
        return $this->serviceReference;
    }

    public function setServiceReference(string $serviceReference): static
    {
        $this->serviceReference = $serviceReference;

        return $this;
    }

    public function getInternalOrder(): ?string
    {
        return $this->internalOrder;
    }

    public function setInternalOrder(string $internalOrder): static
    {
        $this->internalOrder = $internalOrder;

        return $this;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTime $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, Photo>
     */
    public function getPhotos(): Collection
    {
        return $this->photos;
    }

    public function addPhoto(Photo $photo): static
    {
        if (!$this->photos->contains($photo)) {
            $this->photos->add($photo);
            $photo->setIntervention($this);
        }

        return $this;
    }

    public function removePhoto(Photo $photo): static
    {
        if ($this->photos->removeElement($photo)) {
            // set the owning side to null (unless already changed)
            if ($photo->getIntervention() === $this) {
                $photo->setIntervention(null);
            }
        }

        return $this;
    }

    public function getInterventionDate(): ?\DateTime
    {
        return $this->interventionDate;
    }

    public function setInterventionDate(?\DateTime $interventionDate): static
    {
        $this->interventionDate = $interventionDate;

        return $this;
    }
}
