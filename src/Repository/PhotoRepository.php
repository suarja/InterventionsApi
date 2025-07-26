<?php

namespace App\Repository;

use App\Entity\Photo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Vich\UploaderBundle\Templating\Helper\UploaderHelper;

/**
 * @extends ServiceEntityRepository<Photo>
 */
class PhotoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Photo::class);
    }

    /**
     * Find all photos with their associated intervention eagerly loaded.
     *
     * @return Photo[]
     */
    public function findAllWithUrl(UploaderHelper $helper, string $baseUrl): array
    {
        $photos = $this->createQueryBuilder('p')
              ->leftJoin('p.intervention', 'i')
              ->addSelect('i')
              ->orderBy('p.createdAt', 'DESC')
              ->getQuery()
              ->getResult();

        for ($i = 0; $i < count($photos); ++$i) {
            // Override the filePath with the right URL
            $this->overrideFilePath($helper, $photos[$i], $baseUrl);
        }

        return $photos;
    }

    /**
     * Find a photo with their associated intervention eagerly loaded and Url.
     */
    public function findOneWithUrl(UploaderHelper $helper, string $baseUrl, int $id): ?Photo
    {
        $photo = $this->find($id);
        if ($photo) {
            $this->overrideFilePath($helper, $photo, $baseUrl);
        }

        return $photo;
    }

    /**
     * Find photos by intervention with the intervention eagerly loaded.
     *
     * @return Photo[]
     */
    public function findByInterventionWithIntervention(int $interventionId): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.intervention', 'i')
            ->addSelect('i')
            ->where('i.id = :interventionId')
            ->setParameter('interventionId', $interventionId)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find all photos paginated.
     *
     * @return Photo[]
     */
    public function findAllPaginated(int $limit, int $offset): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.intervention', 'i')
            ->addSelect('i')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->setFirstResult($offset)
            ->getQuery()
            ->getResult();
    }

    /**
     * Find photos by reference prestation with pagination.
     *
     * @return Photo[]
     */
    public function findByServiceReference(string $referencePrestation, ?int $limit = null, ?int $offset = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->innerJoin('p.intervention', 'i')
            ->addSelect('i')
            ->where('i.serviceReference = :ref')
            ->setParameter('ref', $referencePrestation)
            ->orderBy('p.createdAt', 'DESC');

        if (null !== $limit) {
            $qb->setMaxResults($limit);
        }
        if (null !== $offset) {
            $qb->setFirstResult($offset);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Count photos by service reference.
     */
    public function countByServiceReference(string $referencePrestation): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->innerJoin('p.intervention', 'i')
            ->where('i.serviceReference = :ref')
            ->setParameter('ref', $referencePrestation)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Find photos by commande interne with pagination.
     *
     * @return Photo[]
     */
    public function findByInternalOrder(string $commandeInterne, ?int $limit = null, ?int $offset = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->innerJoin('p.intervention', 'i')
            ->addSelect('i')
            ->where('i.internalOrder = :cmd')
            ->setParameter('cmd', $commandeInterne)
            ->orderBy('p.createdAt', 'DESC');

        if (null !== $limit) {
            $qb->setMaxResults($limit);
        }
        if (null !== $offset) {
            $qb->setFirstResult($offset);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Count photos by internal order.
     */
    public function countByInternalOrder(string $commandeInterne): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->innerJoin('p.intervention', 'i')
            ->where('i.internalOrder = :cmd')
            ->setParameter('cmd', $commandeInterne)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Find photos by format with pagination.
     *
     * @return Photo[]
     */
    public function findByFormat(string $format, ?int $limit = null, ?int $offset = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.intervention', 'i')
            ->addSelect('i')
            ->where('p.format = :format')
            ->setParameter('format', $format)
            ->orderBy('p.createdAt', 'DESC');

        if (null !== $limit) {
            $qb->setMaxResults($limit);
        }
        if (null !== $offset) {
            $qb->setFirstResult($offset);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Count photos by format.
     */
    public function countByFormat(string $format): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.format = :format')
            ->setParameter('format', $format)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Save a photo entity to the database.
     *
     * @param Photo $photo The photo entity to save
     * @param bool  $flush Whether to flush changes immediately
     */
    public function save(Photo $photo, bool $flush = false): void
    {
        $this->getEntityManager()->persist($photo);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Remove a photo entity from the database.
     *
     * @param Photo $photo The photo entity to remove
     * @param bool  $flush Whether to flush changes immediately
     */
    public function remove(Photo $photo, bool $flush = false): void
    {
        $this->getEntityManager()->remove($photo);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Overrides the `filePath` of a database `retrieved` entity with the serving url.
     *
     * @return Photo
     */
    public function overrideFilePath(UploaderHelper $helper, Photo $photo, string $baseUrl)
    {
        $path = $helper->asset($photo, 'imageFile');
        // Remove the last character from the baseUrl
        $baseUrlArr = str_split($baseUrl);
        $baseUrlArr = array_splice($baseUrlArr, 0, count($baseUrlArr) - 1);
        $baseUrl = implode($baseUrlArr);
        $photo->setFilePath($baseUrl.$path);

        return $photo;
    }
}
