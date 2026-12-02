<?php

namespace App\Services;

use App\Models\MediaFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaUploadService
{
    public const ALLOWED_DOCUMENT_MIMES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    public const ALLOWED_IMAGE_MIMES = [
        'image/jpeg',
        'image/png',
    ];

    public const ALLOWED_DOCUMENT_EXTS = ['pdf', 'doc', 'docx'];

    public const ALLOWED_IMAGE_EXTS = ['jpg', 'jpeg', 'png'];

    public function store(UploadedFile $file, string $purpose, bool $isPublic = false): MediaFile
    {
        $maxKb = config('estiba.max_upload_kb', 10240);
        if (($file->getSize() / 1024) > $maxKb) {
            throw ValidationException::withMessages([
                'file' => 'Ukuran file melebihi batas maksimal 10 MB.',
            ]);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        $mime = (string) $file->getMimeType();

        $isImagePurpose = in_array($purpose, ['ebook_cover', 'facility_photo', 'lab_photo'], true);

        if ($isImagePurpose) {
            if (! in_array($ext, self::ALLOWED_IMAGE_EXTS, true) || ! in_array($mime, self::ALLOWED_IMAGE_MIMES, true)) {
                throw ValidationException::withMessages([
                    'file' => 'Format gambar harus JPG, JPEG, atau PNG.',
                ]);
            }
        } else {
            $allowedExts = array_merge(self::ALLOWED_DOCUMENT_EXTS, self::ALLOWED_IMAGE_EXTS);
            $allowedMimes = array_merge(self::ALLOWED_DOCUMENT_MIMES, self::ALLOWED_IMAGE_MIMES);
            if (! in_array($ext, $allowedExts, true) || ! in_array($mime, $allowedMimes, true)) {
                throw ValidationException::withMessages([
                    'file' => 'Format file harus PDF, DOC, DOCX, JPG, JPEG, atau PNG.',
                ]);
            }
        }

        $safeName = Str::uuid()->toString().'.'.$ext;
        $folder = 'estiba/'.$purpose.'/'.now()->format('Y/m');
        $path = $file->storeAs($folder, $safeName, 'local');

        return MediaFile::create([
            'disk' => 'local',
            'path' => $path,
            'original_name' => basename((string) $file->getClientOriginalName()),
            'mime_type' => $mime,
            'size_bytes' => $file->getSize(),
            'purpose' => $purpose,
            'is_public' => $isPublic,
            'uploaded_by' => auth()->id(),
        ]);
    }
}
