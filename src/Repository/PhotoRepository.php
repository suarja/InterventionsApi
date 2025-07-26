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
     * Find all photos with their associated intervention eagerly loaded
     *
     * @param UploaderHelper $helper
     * @param string $baseUrl
     * @return Photo[]
     */
    public function findAllWithUrl(UploaderHelper $helper, string $baseUrl): array
    {
      $photos=  $this->createQueryBuilder('p')
            ->leftJoin('p.intervention', 'i')
            ->addSelect('i')
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        for ($i = 0; $i < count($photos); $i++) {
            # Override the filePath with the right URL
            $this->overrideFilePath($helper, $photos[$i], $baseUrl);
        }

      return $photos;
    }

    /**
     * Find a photo with their associated intervention eagerly loaded and Url
     *
     * @param UploaderHelper $helper
     * @param string $baseUrl
     * @return ?Photo
     */
    public function findOneWithUrl(UploaderHelper $helper, string $baseUrl, int $id): ?Photo
    {
      $photo= $this->find($id);
      if ($photo){
      $this->overrideFilePath($helper, $photo, $baseUrl);
      }
      return $photo;
    }

    /**
     * Find photos by intervention with the intervention eagerly loaded
     *
     * @param int $interventionId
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
     * Find photos by reference prestation
     *
     * @param string $referencePrestation
     * @return Photo[]
     */
    public function findByReferencePrestation(string $referencePrestation): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.intervention', 'i')
            ->addSelect('i')
            ->where('i.referencePrestation = :ref')
            ->setParameter('ref', $referencePrestation)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find photos by commande interne
     *
     * @param string $commandeInterne
     * @return Photo[]
     */
    public function findByCommandeInterne(string $commandeInterne): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.intervention', 'i')
            ->addSelect('i')
            ->where('i.commandeInterne = :cmd')
            ->setParameter('cmd', $commandeInterne)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }


    /**
     * Save a photo entity to the database
     *
     * @param Photo $photo The photo entity to save
     * @param bool $flush Whether to flush changes immediately
     * @return void
     */
    public function save(Photo $photo, bool $flush = false): void
    {
        $this->getEntityManager()->persist($photo);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Remove a photo entity from the database
     *
     * @param Photo $photo The photo entity to remove
     * @param bool $flush Whether to flush changes immediately
     * @return void
     */
    public function remove(Photo $photo, bool $flush = false): void
    {
        $this->getEntityManager()->remove($photo);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Overrides the `filePath` of a database `retrieved` entity with the serving url
     *
     * @param UploaderHelper $helper
     * @param Photo $photo
     * @param string $baseUrl
     * @return Photo
     */
    public function overrideFilePath( UploaderHelper $helper, Photo $photo, string $baseUrl)
    {
        $path = $helper->asset($photo, 'imageFile');
        # Remove the last character from the baseUrl
        $baseUrlArr = str_split($baseUrl);
        $baseUrlArr = array_splice($baseUrlArr, 0, count($baseUrlArr) - 1);
        $baseUrl = implode( $baseUrlArr);
        $photo->setFilePath($baseUrl . $path);
        return $photo;
    }

}
