<?php

namespace App\Tests\Functional;

use App\Tests\DatabaseTestCase;

class InterventionCrudTest extends DatabaseTestCase
{
    private function getValidToken(): string
    {
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $userRepository = $entityManager->getRepository(\App\Entity\User::class);
        $user = $userRepository->findOneBy(['email' => 'api@example.com']);

        return $user->getApiToken();
    }

    public function testListInterventions(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
        $this->assertIsArray($data['data']);

        // Now we can be precise - we know exactly 10 interventions from fixtures
        $this->assertEquals(10, $data['meta']['total'], 'Should have exactly 10 interventions from fixtures');
        $this->assertCount(10, $data['data'], 'Should return all 10 interventions');

        // Test first intervention structure
        $intervention = $data['data'][0];
        $this->assertArrayHasKey('id', $intervention);
        $this->assertArrayHasKey('serviceReference', $intervention);
        $this->assertArrayHasKey('internalOrder', $intervention);
    }

    public function testCreateIntervention(): void
    {
        $client = static::createClient();
        $timestamp = time();
        $interventionData = [
            'serviceReference' => 'FTTH-2025-TEST-'.$timestamp,
            'internalOrder' => 'ORDER-TEST-'.$timestamp,
            'description' => 'Test intervention',
            'createdAt' => (new \DateTime())->format('Y-m-d'),
        ];

        $client->request('POST', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
            'CONTENT_TYPE' => 'application/json',
        ], json_encode($interventionData));

        $response = $client->getResponse();
        $content = $response->getContent();

        // If not 201, let's see what the error is
        if (201 !== $response->getStatusCode()) {
            $this->fail('Expected 201 but got '.$response->getStatusCode().': '.$content);
        }

        $data = json_decode($content, true);
        $this->assertArrayHasKey('data', $data);
        $this->assertEquals($interventionData['serviceReference'], $data['data']['serviceReference']);
    }

    public function testGetSingleIntervention(): void
    {
        $client = static::createClient();

        // First get the list to find a real intervention ID
        $client->request('GET', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);
        $listData = json_decode($client->getResponse()->getContent(), true);
        $interventionId = $listData['data'][0]['id'];

        // Now test getting that specific intervention
        $client->request('GET', '/api/interventions/'.$interventionId, [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
        $this->assertEquals($interventionId, $data['data']['id']);
    }

    public function testUpdateIntervention(): void
    {
        $client = static::createClient();

        // First get the list to find a real intervention ID
        $client->request('GET', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);
        $listData = json_decode($client->getResponse()->getContent(), true);
        $interventionId = $listData['data'][0]['id'];

        $updatedData = [
            'serviceReference' => 'FTTH-2025-UPDATED',
            'internalOrder' => 'ORDER-UPDATED',
            'description' => 'Updated',
        ];

        $client->request('PUT', '/api/interventions/'.$interventionId, [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
            'CONTENT_TYPE' => 'application/json',
        ], json_encode($updatedData));

        $this->assertEquals(200, $client->getResponse()->getStatusCode());
    }

    public function testDeleteIntervention(): void
    {
        $client = static::createClient();

        // Create one first
        $timestamp = time();
        $client->request('POST', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'serviceReference' => 'FTTH-DELETE-'.$timestamp,
            'internalOrder' => 'ORDER-DELETE-'.$timestamp,
            'createdAt' => (new \DateTime())->format('Y-m-d'),
        ]));

        $data = json_decode($client->getResponse()->getContent(), true);
        $id = $data['data']['id'];

        // Delete it
        $client->request('DELETE', '/api/interventions/'.$id, [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(204, $client->getResponse()->getStatusCode());
    }

    public function testCreateInterventionWithValidationErrors(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
            'CONTENT_TYPE' => 'application/json',
        ], json_encode(['description' => 'Missing required fields']));

        $this->assertEquals(422, $client->getResponse()->getStatusCode());
    }

    public function testGetNonExistentIntervention(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/interventions/999', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(404, $client->getResponse()->getStatusCode());
    }
}
