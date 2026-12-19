<?php

namespace App\EventType\Exception;

/**
 * Действие нарушило правило основного типа встречи: он ровно один и активен.
 */
final class PrimaryEventTypeException extends \RuntimeException
{
    private function __construct(public readonly string $errorCode, string $message)
    {
        parent::__construct($message);
    }

    public static function cannotHide(): self
    {
        return new self('primary_event_type_required', 'Основной тип встречи нельзя скрыть. Сначала сделайте основным другой тип.');
    }

    public static function hidden(): self
    {
        return new self('event_type_hidden', 'Скрытый тип встречи нельзя сделать основным.');
    }
}
