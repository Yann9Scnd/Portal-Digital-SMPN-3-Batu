<?php

namespace App\Models;

use App\Models\Concerns\HasContentWorkflow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaboratoryItem extends Model
{
    use HasContentWorkflow;

    protected $fillable = [
        'inventory_code',
        'name',
        'category',
        'quantity',
        'unit',
        'condition',
        'public_location',
        'storage_location',
        'photo_file_id',
        'description',
        'maintenance_notes',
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
