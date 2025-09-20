<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AuthControllerTest extends WebTestCase
{
    private const email = 'testRegister@email.com';
    private const pwd = 'passwordStrong@34';

    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/health');

        self::assertResponseIsSuccessful();
    }

    public function testRegister(): void
    {
        $client = static::createClient();
        $client->request(
            'POST', '/auth/register', [], [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'email' => $this::email, 'password' => $this::pwd,
            ]));

        $this->assertEquals(201, $client->getResponse()->getStatusCode());
    }

    public function testLogin(): void
    {
        $client = static::createClient();
        $client->request('POST', '/auth/login', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'email' => $this::email, 'password' => $this::pwd]));

        $this->assertEquals(200, $client->getResponse()->getStatusCode());
    }
}
