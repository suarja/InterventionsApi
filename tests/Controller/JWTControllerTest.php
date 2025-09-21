<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class JWTControllerTest extends WebTestCase
{
    private const email = 'testRegister@email.com';
    private const pwd = 'passwordStrong@34';

    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/.well-known/jwks.json');

        self::assertResponseIsSuccessful();
    }

    public function testRequest(): void
    {
        [$client, $tokens] = $this->_registerLoginAndRequestToken($this->_getRandomEmail());
        self::assertResponseIsSuccessful();
        self::assertJson($tokens);
        // Tokens should contain token and refresh_token
        self::assertStringContainsString('token', $tokens);
        self::assertStringContainsString('refresh_token', $tokens);

        // Refresh token expiry date shold be in the future
        self::assertGreaterThan(time(), json_decode($tokens, true)['refresh_expires']);
    }

    public function testRefreshToken(): void
    {
        [$client, $tokens] = $this->_registerLoginAndRequestToken($this->_getRandomEmail());
        $refreshToken = json_decode($tokens, true)['refresh_token'];

        $client->request('POST', '/api/refresh', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'refresh_token' => $refreshToken,
        ]));

        self::assertResponseIsSuccessful();
        $newTokens = $client->getResponse()->getContent();
        self::assertJson($newTokens);
        // Tokens should contain token and refresh_token
        self::assertStringContainsString('token', $newTokens);
        self::assertStringContainsString('refresh_token', $newTokens);

        // New Refresh token expiry date shold be in the future
        self::assertGreaterThan(time(), json_decode($newTokens, true)['refresh_expires']);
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
