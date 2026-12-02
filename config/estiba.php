<?php

return [
    'portal_domain' => env('PORTAL_DOMAIN', 'portal.localhost'),
    'admin_domain' => env('ADMIN_DOMAIN', 'admin.localhost'),
    'backup_disk' => env('ESTIBA_BACKUP_DISK', 's3'),
    'admin_password' => env('ESTIBA_ADMIN_PASSWORD'),
    'retention_days' => (int) env('ESTIBA_SOFT_DELETE_RETENTION_DAYS', 90),
    'max_upload_kb' => (int) env('ESTIBA_MAX_UPLOAD_KB', 10240),
    'invitation_ttl_hours' => (int) env('ESTIBA_INVITATION_TTL_HOURS', 24),

    'categories' => [
        'jadwal' => ['label' => 'Jadwal', 'title' => 'Jadwal Terbaru Sekolah', 'icon' => 'fa-calendar-alt', 'metaIcon' => 'fa-clock', 'route' => 'portal.jadwal'],
        'ebook' => ['label' => 'E-Book', 'title' => 'E-Book Perpustakaan', 'icon' => 'fa-book-open', 'metaIcon' => 'fa-file-pdf', 'route' => 'portal.ebook'],
        'sarpras' => ['label' => 'Sarpras', 'title' => 'Sarana Prasarana', 'icon' => 'fa-building', 'metaIcon' => 'fa-map-marker-alt', 'route' => 'portal.sarpras'],
        'labipa' => ['label' => 'Lab IPA', 'title' => 'Laboratorium IPA', 'icon' => 'fa-flask', 'metaIcon' => 'fa-vials', 'route' => 'portal.labipa'],
    ],

    'event_palette' => [
        ['dot' => 'bg-blue-500', 'pill' => 'bg-blue-100 text-blue-800'],
        ['dot' => 'bg-emerald-500', 'pill' => 'bg-emerald-100 text-emerald-800'],
        ['dot' => 'bg-purple-500', 'pill' => 'bg-purple-100 text-purple-800'],
        ['dot' => 'bg-amber-500', 'pill' => 'bg-amber-100 text-amber-900'],
        ['dot' => 'bg-rose-500', 'pill' => 'bg-rose-100 text-rose-800'],
        ['dot' => 'bg-cyan-500', 'pill' => 'bg-cyan-100 text-cyan-800'],
    ],

    'condition' => [
        'baik' => ['label' => 'Baik', 'icon' => 'fa-check-circle', 'class' => 'bg-emerald-100 text-emerald-800'],
        'rusak_ringan' => ['label' => 'Rusak Ringan', 'icon' => 'fa-exclamation-triangle', 'class' => 'bg-amber-100 text-amber-900'],
        'rusak_berat' => ['label' => 'Rusak Berat', 'icon' => 'fa-times-circle', 'class' => 'bg-red-100 text-red-800'],
    ],
];
