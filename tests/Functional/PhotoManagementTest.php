<?php

namespace App\Tests\Functional;

use App\Tests\DatabaseTestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class PhotoManagementTest extends DatabaseTestCase
{
    private function getValidToken(): string
    {
        $entityManager = self::getContainer()->get('doctrine')->getManager();
        $userRepository = $entityManager->getRepository(\App\Entity\User::class);
        $user = $userRepository->findOneBy(['email' => 'api@example.com']);

        return $user->getApiToken();
    }

    public function testListPhotos(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/photos', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
        $this->assertIsArray($data['data']);

        // Now we can be precise - we know exactly 5 photos from fixtures
        $this->assertEquals(5, $data['meta']['total'], 'Should have exactly 5 photos from fixtures');
        $this->assertCount(5, $data['data'], 'Should return all 5 photos');

        // Test first photo structure
        $photo = $data['data'][0];
        $this->assertArrayHasKey('id', $photo);
        $this->assertArrayHasKey('filePath', $photo);
        $this->assertArrayHasKey('format', $photo);
    }

    public function testGetSinglePhoto(): void
    {
        $client = static::createClient();

        // First get the list to find a real photo ID
        $client->request('GET', '/api/photos', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);
        $listData = json_decode($client->getResponse()->getContent(), true);
        $photoId = $listData['data'][0]['id'];

        // Now test getting that specific photo
        $client->request('GET', '/api/photos/'.$photoId, [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
        $this->assertEquals($photoId, $data['data']['id']);
    }

    public function testGetNonExistentPhoto(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/photos/999', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(404, $client->getResponse()->getStatusCode());
    }

    public function testUploadPhotoWithoutFile(): void
    {
        $client = static::createClient();

        // First get the list to find a real intervention ID
        $client->request('GET', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);
        $listData = json_decode($client->getResponse()->getContent(), true);
        $interventionId = $listData['data'][0]['id'];

        $client->request('POST', '/api/interventions/'.$interventionId.'/photos', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        // API returns 400 for missing file
        $this->assertEquals(400, $client->getResponse()->getStatusCode());
    }

    public function testUploadPhotoToNonExistentIntervention(): void
    {
        $client = static::createClient();

        // Create a simple test file
        $testFilePath = tempnam(sys_get_temp_dir(), 'test');
        file_put_contents($testFilePath, 'test');

        $uploadedFile = new UploadedFile(
            $testFilePath,
            'test.jpg',
            'image/jpeg',
            null,
            true
        );

        $client->request('POST', '/api/interventions/999/photos', [], [
            'photo' => $uploadedFile,
        ], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$this->getValidToken(),
        ]);

        $this->assertEquals(404, $client->getResponse()->getStatusCode());

        @unlink($testFilePath);
    }
}
