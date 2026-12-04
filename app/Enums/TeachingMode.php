<?php

namespace App\Enums;

enum TeachingMode: string
{
    case InPerson = 'in_person';
    case Online = 'online';
    case Both = 'both';

    /**
     * Class types shown under the teacher on the public site.
     */
    public function label(): string
    {
        return match ($this) {
            self::InPerson => __('Presencial'),
            self::Online => __('En línea'),
            self::Both => __('Presencial y en línea'),
        };
    }

    /**
     * Admin-panel wording, always in Spanish.
     */
    public function adminLabel(): string
    {
        return match ($this) {
            self::InPerson => 'Solo presencial',
            self::Online => 'Solo en línea',
            self::Both => 'Presencial y en línea',
        };
    }
}
