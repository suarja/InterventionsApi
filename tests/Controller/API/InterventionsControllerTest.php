<?php

namespace App\Tests\Controller\API;

use App\Controller\API\InterventionsController;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class InterventionsControllerTest extends KernelTestCase
{
    public function testIndex() {
        $container = static::getContainer();
        $sut = $container->get(InterventionsController::class);
        $response = $sut->index();
        $this->assertEquals(200, $response->getStatusCode());
    }
 }
