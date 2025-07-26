<?php

    namespace App\DataFixtures;


    use App\Entity\Intervention;
    use Doctrine\Bundle\FixturesBundle\Fixture;
    use Doctrine\Persistence\ObjectManager;

    class InterventionFixtures extends Fixture {
        public function load(ObjectManager $manager): void
        {

            for ($i = 0; $i < 10; $i++) {
                $intervention = new Intervention();
            $serviceRefence = 'serviceRefence' . $i;
            $internalOrder = 'internalOrder' . $i;
            $createdAt = new \DateTime();
            $intervention->setServiceReference($serviceRefence);
            $intervention->setInternalOrder($internalOrder);
            $intervention->setCreatedAt($createdAt);
            $manager->persist($intervention);

            }
            $manager->flush();

        }
    }
