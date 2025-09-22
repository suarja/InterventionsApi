<?php

namespace App\Tests\Functional;

use App\Tests\DatabaseTestCase;
use App\Tests\Trait\AuthTrait;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class PhotoManagementTest extends DatabaseTestCase
{
    use AuthTrait;

    public function testListPhotos(): void
    {
        [$client, $token] = $this->getValidToken();
        $client->request('GET', '/api/photos', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
        $this->assertIsArray($data['data']);

        // We know exactly 5 photos from fixtures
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
        [$client, $token] = $this->getValidToken();
        // First get the list to find a real photo ID
        $client->request('GET', '/api/photos', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);
        $listData = json_decode($client->getResponse()->getContent(), true);
        $photoId = $listData['data'][0]['id'];

        // Now test getting that specific photo
        $client->request('GET', '/api/photos/'.$photoId, [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        $this->assertEquals(200, $client->getResponse()->getStatusCode());

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $data);
        $this->assertEquals($photoId, $data['data']['id']);
    }

    public function testGetNonExistentPhoto(): void
    {
        [$client, $token] = $this->getValidToken();
        $client->request('GET', '/api/photos/999', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        $this->assertEquals(404, $client->getResponse()->getStatusCode());
    }

    public function testUploadPhotoWithoutFile(): void
    {
        [$client, $token] = $this->getValidToken();
        // First get the list to find a real intervention ID
        $client->request('GET', '/api/interventions', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);
        $listData = json_decode($client->getResponse()->getContent(), true);
        $interventionId = $listData['data'][0]['id'];

        $client->request('POST', '/api/interventions/'.$interventionId.'/photos', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        // API returns 400 for missing file
        $this->assertEquals(400, $client->getResponse()->getStatusCode());
    }

    public function testUploadPhotoToNonExistentIntervention(): void
    {
        [$client, $token] = $this->getValidToken();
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
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ]);

        $this->assertEquals(404, $client->getResponse()->getStatusCode());

        @unlink($testFilePath);
    }
}
