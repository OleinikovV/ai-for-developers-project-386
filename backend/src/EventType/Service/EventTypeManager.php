<?php

namespace App\EventType\Service;

use App\EventType\Dto\EventTypeData;
use App\EventType\Entity\EventType;
use App\User\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Операции с типами встреч. Ожидает уже проверенные валидатором данные.
 */
final class EventTypeManager
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function create(User $owner, EventTypeData $data): EventType
    {
        $eventType = new EventType($owner, trim((string) $data->title), trim((string) $data->description), (int) $data->durationMinutes);
        $eventType->setActive($data->active);
        $this->entityManager->persist($eventType);
        $this->entityManager->flush();

        return $eventType;
    }

    public function update(EventType $eventType, EventTypeData $data): void
    {
        $eventType->update(trim((string) $data->title), trim((string) $data->description), (int) $data->durationMinutes);
        $eventType->setActive($data->active);
        $this->entityManager->flush();
    }
}
