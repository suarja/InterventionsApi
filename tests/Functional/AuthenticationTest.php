<?php

namespace App\Tests\Functional;

use App\Tests\DatabaseTestCase;

class AuthenticationTest extends DatabaseTestCase
{
    public function testApiAccessWithoutToken(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/interventions');

        $this->assertEquals(401, $client->getResponse()->getStatusCode());
    }

    public function testApiAccessWithInvalidToken(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer invalid-token-123',
        ]);

        $this->assertEquals(401, $client->getResponse()->getStatusCode());

        $content = $client->getResponse()->getContent();
        $data = json_decode($content, true);

        $this->assertIsArray($data);
        $this->assertArrayHasKey('error', $data);
        $this->assertEquals('AUTHENTICATION_FAILURE', $data['error']['code']);
    }

    public function testApiAccessWithValidToken(): void
    {
        $client = static::createClient();

        // Get valid token from fixtures
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $userRepository = $entityManager->getRepository(\App\Entity\User::class);
        $user = $userRepository->findOneBy(['email' => 'api@example.com']);
        $validToken = $user->getApiToken();

        $client->request('GET', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$validToken,
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $content = $client->getResponse()->getContent();
        $data = json_decode($content, true);

        $this->assertIsArray($data);
        $this->assertArrayHasKey('meta', $data);
        $this->assertArrayHasKey('data', $data);
        $this->assertTrue($data['meta']['success']);

        $this->assertEquals(10, $data['meta']['total'], 'Should have exactly 10 interventions from fixtures');
        $this->assertCount(10, $data['data'], 'Should return all 10 interventions');
    }

    public function testApiResponseFormat(): void
    {
        $client = static::createClient();

        // Get valid token from fixtures
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $userRepository = $entityManager->getRepository(\App\Entity\User::class);
        $user = $userRepository->findOneBy(['email' => 'api@example.com']);
        $validToken = $user->getApiToken();

        $client->request('GET', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$validToken,
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $content = $client->getResponse()->getContent();
        $data = json_decode($content, true);

        // Test meta structure
        $this->assertArrayHasKey('meta', $data);
        $this->assertArrayHasKey('timestamp', $data['meta']);
        $this->assertArrayHasKey('success', $data['meta']);
    }
}
