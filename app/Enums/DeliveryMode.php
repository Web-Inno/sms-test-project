<?php

namespace App\Enums;

enum DeliveryMode: string
{
    case InCampus = 'in_campus';
    case Online = 'online';
    case Video = 'video';
}
