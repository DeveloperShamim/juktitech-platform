<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Saves images uploaded from the admin panel into public/uploads/{folder}.
 *
 * The returned path is relative to public/ (for example "uploads/projects/abc.webp"),
 * the same shape as the bundled images in public/images, so views keep using asset($path).
 */
class ImageUpload
{
    public const DISK = 'uploads';

    /** Validation rules for photos and screenshots. */
    public const RULES = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

    /** Logos, favicons and tool icons may also be SVG or ICO. Only signed-in admins can upload. */
    public const ICON_RULES = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,ico', 'max:1024'];

    public static function store(UploadedFile $file, string $folder): string
    {
        $path = Storage::disk(self::DISK)->putFile($folder, $file);

        return 'uploads/'.$path;
    }

    /**
     * Store a new upload when one was sent and delete the image it replaces.
     * Returns the path to keep: the new upload, the current one, or null when removed.
     */
    public static function replace(?UploadedFile $file, ?string $current, string $folder, bool $remove = false): ?string
    {
        if ($file) {
            self::delete($current);

            return self::store($file, $folder);
        }

        if ($remove) {
            self::delete($current);

            return null;
        }

        return $current;
    }

    /** Deletes an earlier upload. Bundled images outside public/uploads are never touched. */
    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            Storage::disk(self::DISK)->delete(substr($path, strlen('uploads/')));
        }
    }
}
