<?php

namespace App\Enums;

enum WorldRole: string
{
    case Master = 'master';
    case Player = 'player';
    case Viewer = 'viewer';

    /**
     * Roles that may appear on an entity_permissions.role grant.
     * Master is excluded: masters already bypass every entity check.
     *
     * @return array<int, self>
     */
    public static function entityGrantable(): array
    {
        return [self::Player, self::Viewer];
    }
}
