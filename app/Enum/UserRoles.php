<?php

namespace App\Enum;

enum UserRoles: string
{
    case SUPERVISOR    = 'supervisor';
    case LABO_DIRECTOR = 'labo_director';
    case LABO_ASSISTANT = 'labo_assistant';
    case ADMIN         = 'admin';
}
