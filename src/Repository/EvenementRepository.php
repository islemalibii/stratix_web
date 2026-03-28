<?php

namespace App\Repository;

use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evenement>
 */
class EvenementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evenement::class);
    }

    public function findByArchiveStatus(bool $isArchived): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.isArchived = :val')
            ->setParameter('val', $isArchived)
            ->orderBy('e.date', 'DESC') 
            ->getQuery()
            ->getResult();
    }

    public function findAllActive(): array
    {
        return $this->findByArchiveStatus(false);
    }

    public function findAllArchived(): array
    {
        return $this->findByArchiveStatus(true);
    }
    
    public function searchByTitle(string $query): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.titre LIKE :query')
            ->setParameter('query', '%'.$query.'%')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Evenement[] Returns an array of Evenement objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('e.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Evenement
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
