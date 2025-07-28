<?php

namespace App\Entity;

use App\Repository\PhotoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: PhotoRepository::class)]
#[Vich\Uploadable]
class Photo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['upload',  'photos.list', 'photos.show', 'interventions.show'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['photos.list', 'photos.show', 'interventions.show'])]
    #[Assert\NotBlank]
    private ?string $filePath = null;

    #[ORM\Column(length: 255)]
    #[Groups(['photos.list'])]
    #[Assert\NotBlank]
    #[Assert\Choice(['image/jpeg', 'image/png', 'image/gif', 'image/webp'], )]
    private ?string $format = null;

    #[Vich\UploadableField(mapping: 'photos', fileNameProperty: 'imageName', size: 'fileSize')]
    private ?File $imageFile = null;

    #[ORM\Column]
    #[Groups(['photos.show'])]
    #[Assert\NotBlank]
    #[Assert\Positive]
    #[Assert\LessThanOrEqual(
        value: 5 * 1024 * 1024,
    )]
    private ?int $fileSize = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['upload', 'photos.list', 'photos.show', 'interventions.show'])]
    private ?array $metadata = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['upload', 'photos.list', 'photos.show', 'interventions.show'])]
    private ?\DateTime $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'photos', )]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['photos.list', 'photos.show'])]
    #[Assert\NotBlank]
    private ?Intervention $intervention = null;

    #[ORM\Column(length: 255)]
    #[Groups(['upload', 'photos.list', 'photos.show', 'interventions.show'])]
    private ?string $imageName = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFilePath(): ?string
    {
        return $this->filePath;
    }

    public function setFilePath(?string $filePath): static
    {
        $this->filePath = $filePath;

        return $this;
    }

    public function getFormat(): ?string
    {
        return $this->format;
    }

    public function setFormat(?string $format): static
    {
        $this->format = $format;

        return $this;
    }

    /**
     * If manually uploading a file (i.e. not using Symfony Form) ensure an instance
     * of 'UploadedFile' is injected into this setter to trigger the update. If this
     * bundle's configuration parameter 'inject_on_load' is set to 'true' this setter
     * must be able to accept an instance of 'File' as the bundle will inject one here
     * during Doctrine hydration.
     *
     * @param File|UploadedFile|null $imageFile
     */
    public function setImageFile(?File $imageFile = null): void
    {
        $this->imageFile = $imageFile;

        if (null !== $imageFile) {
            // It is required that at least one field changes if you are using doctrine
            // otherwise the event listeners won't be called and the file is lost
            $this->updatedAt = new \DateTimeImmutable();
        }
    }

    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function getFileSize(): ?int
    {
        return $this->fileSize;
    }

    public function setFileSize(?int $fileSize): static
    {
        $this->fileSize = $fileSize;

        return $this;
    }

    public function getMetadata(): ?array
    {
        return $this->metadata;
    }

    public function setMetadata(?array $metadata): static
    {
        $this->metadata = $metadata;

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

    public function getIntervention(): ?Intervention
    {
        return $this->intervention;
    }

    public function setIntervention(?Intervention $intervention): static
    {
        $this->intervention = $intervention;

        return $this;
    }

    public function getImageName(): ?string
    {
        return $this->imageName;
    }

    public function setImageName(?string $imageName): static
    {
        $this->imageName = $imageName;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}
