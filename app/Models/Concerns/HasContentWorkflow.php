<?php

namespace App\Models\Concerns;

use App\Models\ContentRevision;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

trait HasContentWorkflow
{
    use SoftDeletes;

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function revisions(): MorphMany
    {
        return $this->morphMany(ContentRevision::class, 'revisable')->orderByDesc('version');
    }

    public function latestDraftRevision(): ?ContentRevision
    {
        return $this->revisions()->where('status', 'draft')->first();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', 'archived');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function saveWithWorkflow(array $attributes, int $userId, ?string $notes = null): string
    {
        if ($this->exists && $this->isPublished()) {
            $nextVersion = ((int) $this->revisions()->max('version')) + 1;
            $this->revisions()->where('status', 'draft')->update(['status' => 'archived']);
            $this->revisions()->create([
                'version' => $nextVersion,
                'payload' => $attributes,
                'status' => 'draft',
                'created_by' => $userId,
                'notes' => $notes,
            ]);

            return 'revision_draft';
        }

        $this->fill($attributes);
        $this->updated_by = $userId;
        if (! $this->exists) {
            $this->created_by = $userId;
            $this->status = $this->status ?: 'draft';
        }
        $this->save();

        return 'updated';
    }

    public function publish(?int $userId = null): void
    {
        $draftRevision = $this->latestDraftRevision();
        if ($draftRevision) {
            $this->fill($draftRevision->payload);
            $draftRevision->update([
                'status' => 'published',
                'published_by' => $userId,
                'published_at' => now(),
            ]);
        }

        $this->status = 'published';
        $this->published_by = $userId;
        $this->published_at = now();
        $this->updated_by = $userId;
        $this->save();
    }

    public function archive(?int $userId = null): void
    {
        $this->status = 'archived';
        $this->updated_by = $userId;
        $this->save();
    }
}
