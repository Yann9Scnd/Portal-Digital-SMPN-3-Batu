<?php

namespace App\Support;

use App\Models\Ebook;
use App\Models\Facility;
use App\Models\LaboratoryItem;
use App\Models\SchoolEvent;

class PortalStats
{
    public static function counts(): array
    {
        return [
            'jadwal' => SchoolEvent::published()->count(),
            'ebook' => Ebook::published()->count(),
            'sarpras' => Facility::published()->count(),
            'labipa' => LaboratoryItem::published()->count(),
        ];
    }
}
