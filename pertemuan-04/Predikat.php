
<?php
declare(strict_types=1);

enum Predikat
{
    case Cumlaude;
    case SangatMemuaskan;
    case Memuaskan;

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }
}