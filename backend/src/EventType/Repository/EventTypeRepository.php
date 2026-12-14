<?php

namespace App\EventType\Repository;

use App\EventType\Entity\EventType;
use App\User\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EventType>
 */
class EventTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EventType::class);
    }

    /**
     * @return list<EventType>
     */
    public function findByOwner(User $owner): array
    {
        return $this->findBy(['owner' => $owner], ['durationMinutes' => 'ASC', 'id' => 'ASC']);
    }

    /**
     * @return list<EventType>
     */
    public function findActiveByOwner(User $owner): array
    {
        return $this->findBy(['owner' => $owner, 'active' => true], ['durationMinutes' => 'ASC', 'id' => 'ASC']);
    }
}
