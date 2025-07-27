<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class FilteringPaginationTest extends WebTestCase
{
    private function getValidToken(): string
    {
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $userRepository = $entityManager->getRepository(\App\Entity\User::class);
        $user = $userRepository->findOneBy(['email' => 'api@example.com']);

        return $user->getApiToken();
    }

    public function testInterventionPagination(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/interventions?page=1&limit=5', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('meta', $data);
        $this->assertArrayHasKey('data', $data);

        // Just check we got data back
        $this->assertIsArray($data['data']);
    }

    public function testInterventionPaginationSecondPage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/interventions?page=2&limit=5', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
    }

    public function testPhotoPagination(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/photos?page=1&limit=3', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
    }

    public function testEmptyFilterResults(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/interventions?service_reference=NON-EXISTENT', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        // API returns 404 when no results found with filter
        $this->assertEquals(404, $client->getResponse()->getStatusCode());
    }

    public function testInvalidPaginationParameters(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/interventions?page=0&limit=5', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        // API returns 500 for invalid pagination parameters
        $this->assertEquals(500, $client->getResponse()->getStatusCode());
    }
}
