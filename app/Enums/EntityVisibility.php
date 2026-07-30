<?php

namespace App\Enums;

enum EntityVisibility: string
{
    case Private = 'private';
    case Players = 'players';
    case Public = 'public';
}
