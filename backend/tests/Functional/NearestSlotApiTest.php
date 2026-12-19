<?php

namespace App\Tests\Functional;

use App\EventType\Entity\EventType;

/**
 * Ближайший свободный слот для быстрой записи с главной страницы.
 */
final class NearestSlotApiTest extends ApiTestCase
{
    public function testNearestSlotIsTheFirstFreeOneFromNow(): void
    {
        $this->book($this->short, '2026-12-14 09:00');

        $nearest = $this->nearest($this->long);

        self::assertSame('Europe/Moscow', $nearest['timeZone']);
        self::assertSame($this->utc('2026-12-14 09:30'), $nearest['slot']['startsAt']);
        self::assertSame($this->utc('2026-12-14 10:30'), $nearest['slot']['endsAt']);
    }

    public function testNextSlotAfterTheTakenOne(): void
    {
        $this->book($this->short, '2026-12-14 09:30');

        $nearest = $this->nearest($this->short, $this->utc('2026-12-14 09:00'));

        self::assertSame($this->utc('2026-12-14 10:00'), $nearest['slot']['startsAt']);
    }

    public function testNoSlotWhenTheWindowIsFull(): void
    {
        $this->loginAsOwner();
        $this->api('POST', '/api/owner/availability-rules', [
            'type' => 'day', 'startDate' => '2026-12-14', 'endDate' => '2026-12-27', 'comment' => 'отпуск',
        ], 201);

        self::assertArrayNotHasKey('slot', $this->nearest($this->short));
    }

    public function testInvalidAfterAndHiddenTypeAreRejected(): void
    {
        $url = sprintf('/api/calendars/owner/event-types/%d/nearest-slot', $this->short->getId());
        self::assertSame('bad_request', $this->api('GET', $url.'?after=вчера', expectedStatus: 400)['code']);

        $this->reload($this->long)->setActive(false);
        $this->entityManager()->flush();
        $this->api('GET', sprintf('/api/calendars/owner/event-types/%d/nearest-slot', $this->long->getId()), expectedStatus: 404);
    }

    /**
     * @return array<mixed>
     */
    private function nearest(EventType $type, ?string $after = null): array
    {
        $url = sprintf('/api/calendars/owner/event-types/%d/nearest-slot', $type->getId());

        return $this->api('GET', null === $after ? $url : $url.'?'.http_build_query(['after' => $after]));
    }
}
