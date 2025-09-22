<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class FilteringPaginationTest extends WebTestCase
{
    private const email = 'testRegister@email.com';
    private const pwd = 'passwordStrong@34';

    private function getValidToken()
    {
        [$client, $payload] = $this->_registerAndLoginUser($this->_getRandomEmail());
        $url = '/api/request/'.json_decode($payload, true)['user']['id'];
        $accessToken = json_decode($payload, true)['token'];
        $client->request('GET', $url, [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$accessToken,
        ]);

        $tokens = $client->getResponse()->getContent();

        return [$client, json_decode($tokens, true)['token']];
    }

    public function testInterventionPagination(): void
    {
        [
            $client, $token,
        ] = $this->getValidToken();
        $client->request('GET', '/api/interventions?page=1&limit=5', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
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
        [
            $client, $token,
        ] = $this->getValidToken();

        $client->request('GET', '/api/interventions?page=2&limit=5', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
    }

    public function testPhotoPagination(): void
    {
        [
            $client, $token,
        ] = $this->getValidToken();

        $client->request('GET', '/api/photos?page=1&limit=3', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
    }

    public function testEmptyFilterResults(): void
    {
        [
            $client, $token,
        ] = $this->getValidToken();

        $client->request('GET', '/api/interventions?service_reference=NON-EXISTENT', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        // API returns 404 when no results found with filter
        $this->assertEquals(404, $client->getResponse()->getStatusCode());
    }

    public function testInvalidPaginationParameters(): void
    {
        [
            $client, $token,
        ] = $this->getValidToken();

        $client->request('GET', '/api/interventions?page=0&limit=5', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        // API returns 500 for invalid pagination parameters
        $this->assertEquals(500, $client->getResponse()->getStatusCode());
    }

    private function _registerAndLoginUser(
        string $email = self::email,
    ): array {
        $client = $this->_registerUser($email);
        $payload = $this->_loginUser($client, $email);

        return [$client, $payload];
    }

    private function _registerLoginAndRequestToken(
        string $email = self::email,
    ): array {
        [$client, $payload] = $this->_registerAndLoginUser($email);
        $url = '/api/request/'.json_decode($payload, true)['user']['id'];
        $accessToken = json_decode($payload, true)['token'];
        $client->request('GET', $url, [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$accessToken,
        ]);

        $tokens = $client->getResponse()->getContent();

        return [$client, $tokens];
    }

    private function _registerUser(
        string $email = self::email,
    ) {
        $client = static::createClient();
        $client->request(
            'POST', '/api/register', [], [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'email' => $email, 'password' => $this::pwd,
            ]));

        return $client;
    }

    private function _loginUser(KernelBrowser $client, $email = self::email): string
    {
        $client->request('POST', '/api/login', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'email' => $email, 'password' => $this::pwd]));

        return $client->getResponse()->getContent();
    }

    private function _getRandomEmail(): string
    {
        return 'user'.bin2hex(random_bytes(5)).'@example.com';
    }
}
