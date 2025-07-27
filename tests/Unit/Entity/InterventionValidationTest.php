<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Intervention;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class InterventionValidationTest extends KernelTestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->validator = self::getContainer()->get(ValidatorInterface::class);
    }

    public function testValidIntervention(): void
    {
        $intervention = new Intervention();
        $intervention->setServiceReference('FTTH-2025-001');
        $intervention->setInternalOrder('ORDER-001');
        $intervention->setDescription('Valid intervention description');
        $intervention->setInterventionDate(new \DateTime());

        $violations = $this->validator->validate($intervention);

        $this->assertCount(0, $violations, 'Valid intervention should have no validation errors');
    }

    public function testServiceReferenceRequired(): void
    {
        $intervention = new Intervention();
        $intervention->setInternalOrder('ORDER-001');
        $intervention->setDescription('Description');
        $intervention->setInterventionDate(new \DateTime());

        $violations = $this->validator->validate($intervention);

        $this->assertGreaterThan(0, $violations->count());
        $this->assertStringContainsString('serviceReference', (string) $violations);
    }

    public function testInternalOrderRequired(): void
    {
        $intervention = new Intervention();
        $intervention->setServiceReference('FTTH-2025-001');
        $intervention->setDescription('Description');
        $intervention->setInterventionDate(new \DateTime());

        $violations = $this->validator->validate($intervention);

        $this->assertGreaterThan(0, $violations->count());
        $this->assertStringContainsString('internalOrder', (string) $violations);
    }

    public function testDescriptionOptional(): void
    {
        $intervention = new Intervention();
        $intervention->setServiceReference('FTTH-2025-001');
        $intervention->setInternalOrder('ORDER-001');
        $intervention->setInterventionDate(new \DateTime());
        // No description set

        $violations = $this->validator->validate($intervention);

        $this->assertCount(0, $violations, 'Description should be optional');
    }

    public function testInterventionDateOptional(): void
    {
        $intervention = new Intervention();
        $intervention->setServiceReference('FTTH-2025-001');
        $intervention->setInternalOrder('ORDER-001');
        $intervention->setDescription('Description');
        // No intervention date set

        $violations = $this->validator->validate($intervention);

        $this->assertCount(0, $violations, 'Intervention date should be optional');
    }

    public function testCreatedAtAutomaticallySet(): void
    {
        $intervention = new Intervention();
        $intervention->setServiceReference('FTTH-2025-001');
        $intervention->setInternalOrder('ORDER-001');
        $intervention->setDescription('Description');

        $this->assertNull($intervention->getCreatedAt(), 'CreatedAt should be null before persistence');

        // Simulate what happens in the entity lifecycle callback
        $intervention->setCreatedAt(new \DateTime());

        $this->assertInstanceOf(\DateTime::class, $intervention->getCreatedAt());
    }

    public function testEntityProperties(): void
    {
        $intervention = new Intervention();
        $serviceRef = 'FTTH-2025-001';
        $internalOrder = 'ORDER-001';
        $description = 'Test intervention description';
        $date = new \DateTime();

        $intervention->setServiceReference($serviceRef);
        $intervention->setInternalOrder($internalOrder);
        $intervention->setDescription($description);
        $intervention->setInterventionDate($date);

        $this->assertEquals($serviceRef, $intervention->getServiceReference());
        $this->assertEquals($internalOrder, $intervention->getInternalOrder());
        $this->assertEquals($description, $intervention->getDescription());
        $this->assertEquals($date, $intervention->getInterventionDate());
    }

    public function testPhotosCollection(): void
    {
        $intervention = new Intervention();

        $this->assertInstanceOf(\Doctrine\Common\Collections\Collection::class, $intervention->getPhotos());
        $this->assertCount(0, $intervention->getPhotos(), 'New intervention should have no photos');
    }
}
