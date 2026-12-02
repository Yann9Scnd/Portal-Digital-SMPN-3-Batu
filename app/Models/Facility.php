<?php

namespace App\Models;

use App\Models\Concerns\HasContentWorkflow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Facility extends Model
{
    use HasContentWorkflow;

    protected $fillable = [
        'inventory_code',
        'name',
        'category',
        'public_location',
        'specific_location',
        'quantity',
        'unit',
        'condition',
        'photo_file_id',
        'description',
        'internal_notes',
        'maintenance_history',
        'status',
        'published_at',
        'created_by',
        'updated_by',
        'published_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function photoFile(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'photo_file_id');
    }
}
