<?php

namespace App\Enums;

enum EventTypeEnum: string
{
    case Seminar = 'seminar';
    case Workshop = 'workshop';
    case Lecture = 'lecture';
    case Conference = 'conference';
}
