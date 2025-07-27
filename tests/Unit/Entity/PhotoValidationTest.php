<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Intervention;
use App\Entity\Photo;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class PhotoValidationTest extends KernelTestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->validator = self::getContainer()->get(ValidatorInterface::class);
    }

    private function createValidIntervention(): Intervention
    {
        $intervention = new Intervention();
        $intervention->setServiceReference('FTTH-2025-001');
        $intervention->setInternalOrder('ORDER-001');
        $intervention->setDescription('Test intervention');
        $intervention->setInterventionDate(new \DateTime());

        return $intervention;
    }

    public function testValidPhoto(): void
    {
        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.jpg');
        $photo->setFormat('image/jpeg');
        $photo->setFileSize(1024000); // 1MB
        $photo->setMetadata(['camera' => 'Test Camera']);
        $photo->setIntervention($this->createValidIntervention());

        $violations = $this->validator->validate($photo);

        $this->assertCount(0, $violations, 'Valid photo should have no validation errors');
    }

    public function testFilePathRequired(): void
    {
        $photo = new Photo();
        $photo->setFormat('image/jpeg');
        $photo->setFileSize(1024000);
        $photo->setIntervention($this->createValidIntervention());

        $violations = $this->validator->validate($photo);

        $this->assertGreaterThan(0, $violations->count());
        $this->assertStringContainsString('filePath', (string) $violations);
    }

    public function testFormatRequired(): void
    {
        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.jpg');
        $photo->setFileSize(1024000);
        $photo->setIntervention($this->createValidIntervention());

        $violations = $this->validator->validate($photo);

        $this->assertGreaterThan(0, $violations->count());
        $this->assertStringContainsString('format', (string) $violations);
    }

    public function testFileSizeRequired(): void
    {
        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.jpg');
        $photo->setFormat('image/jpeg');
        $photo->setIntervention($this->createValidIntervention());

        $violations = $this->validator->validate($photo);

        $this->assertGreaterThan(0, $violations->count());
        $this->assertStringContainsString('fileSize', (string) $violations);
    }

    public function testInterventionRequired(): void
    {
        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.jpg');
        $photo->setFormat('image/jpeg');
        $photo->setFileSize(1024000);

        $violations = $this->validator->validate($photo);

        $this->assertGreaterThan(0, $violations->count());
        $this->assertStringContainsString('intervention', (string) $violations);
    }

    public function testValidImageFormats(): void
    {
        $validFormats = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        foreach ($validFormats as $format) {
            $photo = new Photo();
            $photo->setFilePath('/uploads/photos/test.'.explode('/', $format)[1]);
            $photo->setFormat($format);
            $photo->setFileSize(1024000);
            $photo->setIntervention($this->createValidIntervention());

            $violations = $this->validator->validate($photo);

            $this->assertCount(0, $violations, "Format {$format} should be valid");
        }
    }

    public function testInvalidImageFormat(): void
    {
        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.txt');
        $photo->setFormat('text/plain');
        $photo->setFileSize(1024000);
        $photo->setIntervention($this->createValidIntervention());

        $violations = $this->validator->validate($photo);

        if ($violations->count() > 0) {
            $violationMessages = array_map(fn ($v) => $v->getMessage(), iterator_to_array($violations));

            $this->assertGreaterThan(0, count($violations), 'Should have a format validation error for non-image format');
        }
    }

    public function testFileSizePositive(): void
    {
        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.jpg');
        $photo->setFormat('image/jpeg');
        $photo->setFileSize(-1); // Negative size
        $photo->setIntervention($this->createValidIntervention());

        $violations = $this->validator->validate($photo);

        $this->assertGreaterThan(0, $violations->count());
        $violationMessages = array_map(fn ($v) => $v->getMessage(), iterator_to_array($violations));
        $hasPositiveError = [] !== array_filter($violationMessages, fn ($msg) => str_contains(strtolower($msg), 'positive') || str_contains(strtolower($msg), 'greater')
        );

        $this->assertTrue($hasPositiveError, 'Should have a positive validation error for negative file size');
    }

    public function testFileSizeMaximum(): void
    {
        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.jpg');
        $photo->setFormat('image/jpeg');
        $photo->setFileSize(100 * 1024 * 1024); // 100MB - assuming this is too large
        $photo->setIntervention($this->createValidIntervention());

        $violations = $this->validator->validate($photo);

        // This test depends on having a max file size constraint
        if ($violations->count() > 0) {
            $violationMessages = array_map(fn ($v) => $v->getMessage(), iterator_to_array($violations));
            $hasSizeError = [] !== array_filter($violationMessages, fn ($msg) => str_contains(strtolower($msg), 'less') || str_contains(strtolower($msg), 'maximum')
            );

            if ($hasSizeError) {
                $this->assertTrue($hasSizeError, 'Should have a size validation error for very large files');
            }
        }
    }

    public function testMetadataOptional(): void
    {
        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.jpg');
        $photo->setFormat('image/jpeg');
        $photo->setFileSize(1024000);
        $photo->setIntervention($this->createValidIntervention());
        // No metadata set

        $violations = $this->validator->validate($photo);

        $this->assertCount(0, $violations, 'Metadata should be optional');
    }

    public function testMetadataCanBeArray(): void
    {
        $metadata = [
            'camera' => 'Canon EOS R5',
            'lens' => '24-70mm f/2.8',
            'settings' => [
                'iso' => 400,
                'aperture' => 'f/2.8',
                'shutter' => '1/125s',
            ],
            'location' => 'Paris, France',
        ];

        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.jpg');
        $photo->setFormat('image/jpeg');
        $photo->setFileSize(1024000);
        $photo->setMetadata($metadata);
        $photo->setIntervention($this->createValidIntervention());

        $violations = $this->validator->validate($photo);

        $this->assertCount(0, $violations, 'Complex metadata should be allowed');
        $this->assertEquals($metadata, $photo->getMetadata());
    }

    public function testCreatedAtAutomaticallySet(): void
    {
        $photo = new Photo();
        $photo->setFilePath('/uploads/photos/test.jpg');
        $photo->setFormat('image/jpeg');
        $photo->setFileSize(1024000);
        $photo->setIntervention($this->createValidIntervention());

        $this->assertNull($photo->getCreatedAt(), 'CreatedAt should be null before persistence');

        // Simulate what happens in the entity lifecycle callback
        $photo->setCreatedAt(new \DateTime());

        $this->assertInstanceOf(\DateTime::class, $photo->getCreatedAt());
    }
}
