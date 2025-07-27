<?php

namespace App\DataFixtures;

use App\Entity\Intervention;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class InterventionFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Create predictable interventions for testing
        $testData = [
            ['serviceReference' => 'FTTH-2025-001', 'internalOrder' => 'ORDER-001', 'description' => 'Installation FTTH résidentiel'],
            ['serviceReference' => 'FTTH-2025-002', 'internalOrder' => 'ORDER-002', 'description' => 'Réparation fibre optique'],
            ['serviceReference' => 'FTTH-2025-003', 'internalOrder' => 'ORDER-003', 'description' => 'Maintenance préventive'],
            ['serviceReference' => 'FTTH-2025-004', 'internalOrder' => 'ORDER-004', 'description' => 'Installation entreprise'],
            ['serviceReference' => 'FTTH-2025-005', 'internalOrder' => 'ORDER-005', 'description' => 'Diagnostic technique'],
        ];

        // Add predictable test data
        foreach ($testData as $index => $data) {
            $intervention = new Intervention();
            $intervention->setServiceReference($data['serviceReference']);
            $intervention->setInternalOrder($data['internalOrder']);
            $intervention->setDescription($data['description']);
            $intervention->setCreatedAt(new \DateTime());
            
            // Set intervention date for some entries (for testing filtering)
            if ($index < 3) {
                $intervention->setInterventionDate(new \DateTime('2025-01-' . (20 + $index)));
            }

            $manager->persist($intervention);
        }

        // Add some legacy data with old format for backward compatibility
        for ($i = 0; $i < 5; $i++) {
            $intervention = new Intervention();
            $intervention->setServiceReference('serviceRefence'.$i);
            $intervention->setInternalOrder('internalOrder'.$i);
            $intervention->setDescription('Legacy intervention '.$i);
            $intervention->setCreatedAt(new \DateTime());

            $manager->persist($intervention);
        }

        $manager->flush();
        
        echo "\nIntervention fixtures loaded:\n";
        echo "- 5 test interventions with predictable data\n";
        echo "- 5 legacy interventions for compatibility\n";
        echo "- Ready for automated testing\n\n";
    }
}
