<?php

namespace App\Http\Controllers;

use App\Models\Ebook;
use App\Models\Facility;
use App\Models\LaboratoryItem;
use App\Models\MediaFile;
use App\Models\SchoolEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function show(Request $request, MediaFile $mediaFile): StreamedResponse|BinaryFileResponse
    {
        $disposition = $request->query('download') === '1' ? 'attachment' : 'inline';

        $isBackendUser = auth()->check() && auth()->user()->is_active;

        if (! $isBackendUser) {
            $this->authorizePublicAccess($mediaFile, $disposition);
        }

        if (! Storage::disk($mediaFile->disk)->exists($mediaFile->path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk($mediaFile->disk)->response(
            $mediaFile->path,
            $mediaFile->original_name,
            [
                'Content-Type' => $mediaFile->mime_type,
                'X-Content-Type-Options' => 'nosniff',
            ],
            $disposition
        );
    }

    private function authorizePublicAccess(MediaFile $mediaFile, string $disposition): void
    {
        if ($mediaFile->purpose === 'ebook_file') {
            $ebook = Ebook::published()->where('document_file_id', $mediaFile->id)->first();
            if (! $ebook) {
                abort(403, 'Dokumen tidak tersedia untuk publik.');
            }
            if ($disposition === 'inline' && ! $ebook->allowsPreview()) {
                abort(403, 'Mode akses buku hanya mengizinkan unduhan.');
            }
            if ($disposition === 'attachment' && ! $ebook->allowsDownload()) {
                abort(403, 'Mode akses buku hanya mengizinkan preview.');
            }

            return;
        }

        if ($mediaFile->purpose === 'ebook_cover') {
            $exists = Ebook::published()->where('cover_file_id', $mediaFile->id)->exists();
            abort_unless($exists, 403);

            return;
        }

        if ($mediaFile->purpose === 'event_attachment') {
            $exists = SchoolEvent::published()->where('attachment_id', $mediaFile->id)->exists();
            abort_unless($exists, 403);

            return;
        }

        if ($mediaFile->purpose === 'facility_photo') {
            $exists = Facility::published()->where('photo_file_id', $mediaFile->id)->exists();
            abort_unless($exists, 403);

            return;
        }

        if ($mediaFile->purpose === 'lab_photo') {
            $exists = LaboratoryItem::published()->where('photo_file_id', $mediaFile->id)->exists();
            abort_unless($exists, 403);

            return;
        }

        abort(403);
    }
}
