<?php

namespace App\Models;

use App\Models\Concerns\HasContentWorkflow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ebook extends Model
{
    use HasContentWorkflow;

    protected $fillable = [
        'title',
        'author',
        'description',
        'category',
        'target_class',
        'page_count',
        'cover_file_id',
        'document_file_id',
        'external_url',
        'access_mode',
        'status',
        'published_at',
        'created_by',
        'updated_by',
        'published_by',
    ];

    protected function casts(): array
    {
        return [
            'page_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function coverFile(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'cover_file_id');
    }

    public function documentFile(): BelongsTo
    {
        return $this->belongsTo(MediaFile::class, 'document_file_id');
    }

    public function allowsPreview(): bool
    {
        return in_array($this->access_mode, ['preview_only', 'preview_and_download'], true);
    }

    public function allowsDownload(): bool
    {
        return in_array($this->access_mode, ['download_only', 'preview_and_download'], true);
    }
}
