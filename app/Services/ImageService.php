<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Upload and process image
     */
    public function upload(
        UploadedFile $file,
        string $path = 'uploads',
        ?int $width = null,
        ?int $height = null,
        int $quality = 85
    ): string {
        $filename = $this->generateFilename($file);
        $fullPath = $path . '/' . $filename;

        // If resize is needed
        if ($width || $height) {
            $image = $this->manager->read($file);

            if ($width && $height) {
                $image->cover($width, $height);
            } elseif ($width) {
                $image->scale(width: $width);
            } else {
                $image->scale(height: $height);
            }

            Storage::disk('public')->put(
                $fullPath,
                $image->toJpeg($quality)
            );
        } else {
            Storage::disk('public')->putFileAs($path, $file, $filename);
        }

        return $fullPath;
    }

    /**
     * Upload image with multiple sizes
     */
    public function uploadWithSizes(
        UploadedFile $file,
        string $path = 'uploads',
        array $sizes = []
    ): array {
        $paths = [];
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $timestamp = time();

        // Upload original
        $originalPath = $this->upload($file, $path);
        $paths['original'] = $originalPath;

        // Create resized versions
        foreach ($sizes as $sizeName => $dimensions) {
            $filename = Str::slug($originalFilename) . "_{$sizeName}_{$timestamp}.{$extension}";
            $fullPath = $path . '/' . $filename;

            $image = $this->manager->read($file);

            if (isset($dimensions['width']) && isset($dimensions['height'])) {
                $image->cover($dimensions['width'], $dimensions['height']);
            } elseif (isset($dimensions['width'])) {
                $image->scale(width: $dimensions['width']);
            } elseif (isset($dimensions['height'])) {
                $image->scale(height: $dimensions['height']);
            }

            Storage::disk('public')->put(
                $fullPath,
                $image->toJpeg($dimensions['quality'] ?? 85)
            );

            $paths[$sizeName] = $fullPath;
        }

        return $paths;
    }

    /**
     * Delete image
     */
    public function delete(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        return Storage::disk('public')->delete($path);
    }

    /**
     * Delete multiple images
     */
    public function deleteMultiple(array $paths): void
    {
        foreach ($paths as $path) {
            $this->delete($path);
        }
    }

    /**
     * Generate unique filename
     */
    protected function generateFilename(UploadedFile $file): string
    {
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $timestamp = time();

        return Str::slug($originalName) . "_{$timestamp}.{$extension}";
    }

    /**
     * Get image URL
     */
    public function getUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return Storage::url($path);
    }

    /**
     * Check if file is valid image
     */
    public function isValidImage(UploadedFile $file): bool
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        return in_array($file->getMimeType(), $allowedMimes);
    }
}
