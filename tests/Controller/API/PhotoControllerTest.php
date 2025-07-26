<?php

namespace App\Tests\Controller\API;

use App\Controller\API\PhotoController;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class PhotoControllerTest extends KernelTestCase
{
    public function testPhotoListReturnsOkResponse() {
        $container = static::getContainer();
        $sut = $container->get(PhotoController::class);
        $response = $sut->index();
        $this->assertEquals(200, $response->getStatusCode());
    }

}
