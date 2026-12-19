import { Link } from 'react-router';

import type { BookingConfirmation } from '../api/generated';
import { dateTime, time } from '../lib/format';

/** Подтверждение после записи: обычной и быстрой. */
export function BookingConfirmed({
  booking,
  timeZone,
  slug,
}: {
  booking: BookingConfirmation;
  timeZone: string;
  slug: string;
}) {
  return (
    <>
      <h1>{booking.guestName}, вы записаны</h1>
      <p>
        {booking.eventTypeTitle}: {dateTime(booking.startsAt, timeZone)}, {time(booking.startsAt, timeZone)}–
        {time(booking.endsAt, timeZone)} ({timeZone}).
      </p>
      <p>
        <Link to={`/book/${slug}`}>Записаться ещё раз</Link>
      </p>
    </>
  );
}
