<?php

namespace App\Repository;

use App\Entity\Intervention;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Intervention>
 */
class InterventionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Intervention::class);
    }

    /**
     * Save an intervention entity to the database.
     *
     * @param Intervention $intervention The intervention entity to save
     * @param bool         $flush        Whether to flush changes immediately
     */
    public function save(Intervention $intervention, bool $flush = false): void
    {
        $this->getEntityManager()->persist($intervention);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Remove an intervention entity from the database.
     *
     * @param Intervention $intervention The intervention entity to remove
     * @param bool         $flush        Whether to flush changes immediately
     */
    public function remove(Intervention $intervention, bool $flush = false): void
    {
        $this->getEntityManager()->remove($intervention);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
