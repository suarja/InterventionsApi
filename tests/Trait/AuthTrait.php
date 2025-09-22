<?php

namespace App\Tests\Trait;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;

trait AuthTrait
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

    protected function _getRandomEmail(): string
    {
        return 'user'.bin2hex(random_bytes(5)).'@example.com';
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
}
