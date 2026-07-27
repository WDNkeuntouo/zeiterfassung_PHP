<?php

namespace App\Helpers;

class TimeHelper
{
    public function minutesToClock(int $minutes): string
    {
        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }
}
