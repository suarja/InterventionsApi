<?php

namespace App\Tests\Repository;

use App\Repository\InterventionRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class InterventionRepositoryTest extends KernelTestCase
{
   public function testInterventionList() {
       $container = static::getContainer();
      $interventions = $container->get(InterventionRepository::class)->findAll();

       $this->assertEquals(10, count($interventions));

   }

}
