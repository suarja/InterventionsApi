<?php

namespace App\DataFixtures;

use App\Entity\Intervention;
use App\Entity\Photo;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\HttpFoundation\File\File;

class PhotoFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Get some interventions to add photos to
        $interventions = $manager->getRepository(Intervention::class)->findAll();

        if (count($interventions) < 3) {
            echo "Not enough interventions found. Please run InterventionFixtures first.\n";

            return;
        }

        // Define test photos with predictable data for automated testing
        $photosData = [
            // Photos for FTTH-2025-001 (intervention index 0)
            [
                'intervention_index' => 0,
                'filename' => 'box.jpg',
                'description' => 'Boîtier fibre optique installé',
                'format' => 'image/jpeg',
                'size' => 2048576, // 2MB
            ],
            [
                'intervention_index' => 0,
                'filename' => 'worker.jpeg',
                'description' => 'Technicien en intervention',
                'format' => 'image/jpeg',
                'size' => 1536000, // 1.5MB
            ],
            // Photos for FTTH-2025-002 (intervention index 1)
            [
                'intervention_index' => 1,
                'filename' => 'box2.jpg',
                'description' => 'Boîtier de raccordement FTTH',
                'format' => 'image/jpeg',
                'size' => 1024000, // 1MB
            ],
            // Photo for FTTH-2025-003 (intervention index 2)
            [
                'intervention_index' => 2,
                'filename' => 'worker2.jpeg',
                'description' => 'Installation en cours',
                'format' => 'image/jpeg',
                'size' => 2560000, // 2.5MB
            ],
            // Additional photo for testing (intervention index 3)
            [
                'intervention_index' => 3,
                'filename' => 'test-photo.jpg',
                'description' => 'Photo de test automatisé',
                'format' => 'image/jpeg',
                'size' => 1800000, // 1.8MB
            ],
        ];

        foreach ($photosData as $photoData) {
            $photo = new Photo();

            // Set the file path (simulating uploaded files)
            $photo->setFilePath('/uploads/photos/'.$photoData['filename']);

            // Set format (now from data instead of guessing)
            $photo->setFormat($photoData['format']);

            // Set predictable file size for testing
            $photo->setFileSize($photoData['size']);

            // Set metadata with predictable values for testing
            $photo->setMetadata([
                'description' => $photoData['description'],
                'width' => 1920 + ($photoData['intervention_index'] * 100), // Predictable width
                'height' => 1080 + ($photoData['intervention_index'] * 50),  // Predictable height
                'camera' => 'Test Camera Device',
                'takenAt' => (new \DateTime())->modify('-'.($photoData['intervention_index'] + 1).' days')->format('Y-m-d H:i:s'),
                'exif' => [
                    'iso' => 100 + ($photoData['intervention_index'] * 100),
                    'aperture' => 'f/2.8',
                    'shutter' => '1/60s',
                ],
            ]);

            // Set creation date
            $photo->setCreatedAt(new \DateTime());
            $photo->setUpdatedAt(new \DateTimeImmutable());

            // Set image name (required by VichUploader)
            $photo->setImageName($photoData['filename']);

            // Associate with intervention
            $photo->setIntervention($interventions[$photoData['intervention_index']]);

            $manager->persist($photo);
        }

        $manager->flush();

        echo "\nPhoto fixtures loaded:\n";
        echo "- 5 photos created with predictable data for testing\n";
        echo "- Photos distributed across first 4 interventions\n";
        echo "- Predictable metadata for automated testing\n\n";
    }

    public function getDependencies(): array
    {
        return [
            InterventionFixtures::class,
        ];
    }
}
