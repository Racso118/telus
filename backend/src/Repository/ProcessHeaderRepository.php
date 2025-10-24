<?php

namespace App\Repository;

use App\Entity\ProcessHeader;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ProcessHeader>
 *
 * @method ProcessHeader|null find($id, $lockMode = null, $lockVersion = null)
 * @method ProcessHeader|null findOneBy(array $criteria, array $orderBy = null)
 * @method ProcessHeader[]    findAll()
 * @method ProcessHeader[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProcessHeaderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProcessHeader::class);
    }
}