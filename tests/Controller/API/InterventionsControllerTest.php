<?php

namespace App\Tests\Controller\API;

use App\Controller\API\InterventionsController;
use App\Entity\Intervention;
use App\Repository\InterventionRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Doctrine\ORM\EntityManagerInterface;

class InterventionsControllerTest extends KernelTestCase
{
    private InterventionRepository $repository;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        $this->repository = $container->get('doctrine')->getRepository(Intervention::class);
        $this->entityManager = $container->get('doctrine')->getManager();
    }

    /**
     * @return JsonResponse
     */
    private function callInterventionList(): JsonResponse
    {
        $container = static::getContainer();
        $sut = $container->get(InterventionsController::class);
        return $sut->index($this->repository);
    }

    private function decodedInterventionListCall(): array
    {
        $response = $this->callInterventionList();
        return json_decode($response->getContent(), true);
    }

    public function testIndex(): void
    {
        $response = $this->callInterventionList();
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testReturnDataShouldBeArray(): void
    {
        $interventions = $this->decodedInterventionListCall();
        $this->assertIsArray($interventions);

        if (!empty($interventions)) {
            $intervention = $interventions[0];
            $this->assertArrayHasKey('id', $intervention);
            $this->assertArrayHasKey('serviceReference', $intervention);
            $this->assertArrayHasKey('internalOrder', $intervention);

        }
    }

    public function testControllerShouldReturnInterventions(): void
    {
        // Create known test data
        $interventions = $this->decodedInterventionListCall();
        $this->assertIsArray($interventions);
        $this->assertCount(10, $interventions);
    }


}
