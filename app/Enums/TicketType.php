<?php

namespace App\Enums;

enum TicketType: string
{
    case Student = 'student';
    case Regular = 'regular';
    case Vip = 'vip';
}
