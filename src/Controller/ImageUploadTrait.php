<?php
declare(strict_types=1);

namespace App\Controller;

trait ImageUploadTrait
{
    /**
     * Handles a single image upload, validates it, moves it to the target
     * directory, and sets the result path on the given entity field.
     *
     * Options:
     *   max_bytes     int     Max file size in bytes.       Default: 2MB
     *   allowed_mimes array   Allowed MIME types.           Default: jpeg, png, webp
     *   upload_dir    string  Absolute destination dir.     Default: WWW_ROOT/uploads/
     *   prefix        string  Filename prefix.              Default: 'upload_'
     *   leading_slash bool    Store path with leading /.    Default: false
     *   delete_field  string  Request data field name that, if truthy, clears
     *                         the entity field instead of uploading.
     *
     * @throws \RuntimeException on validation failure
     */
    private function handleImageUpload(object $entity, string $field, array $options = []): void
    {
        $maxBytes     = $options['max_bytes']     ?? 2 * 1024 * 1024;
        $allowedMimes = $options['allowed_mimes'] ?? ['image/jpeg', 'image/png', 'image/webp'];
        $uploadDir    = $options['upload_dir']    ?? (WWW_ROOT . 'uploads' . DS);
        $prefix       = $options['prefix']        ?? 'upload_';
        $leadingSlash = $options['leading_slash'] ?? false;
        $deleteField  = $options['delete_field']  ?? null;

        // Handle explicit delete request
        if ($deleteField && $this->request->getData($deleteField)) {
            $this->deleteImageFile($entity->$field);
            $entity->$field = null;
            $entity->setDirty($field, true);
            return;
        }

        $imageFile = $this->request->getUploadedFile($field);
        if (!$imageFile || $imageFile->getError() !== UPLOAD_ERR_OK) {
            return;
        }

        // Size check
        if ($imageFile->getSize() > $maxBytes) {
            $mb = round($maxBytes / 1024 / 1024, 1);
            throw new \RuntimeException("Image must be under {$mb}MB.");
        }

        // MIME check against actual file contents
        $finfo        = new \finfo(FILEINFO_MIME_TYPE);
        $tmpPath      = $imageFile->getStream()->getMetadata('uri');
        $detectedMime = $finfo->file($tmpPath);

        if (!in_array($detectedMime, $allowedMimes, true)) {
            $types = implode(', ', array_map(fn($m) => explode('/', $m)[1], $allowedMimes));
            throw new \RuntimeException("Only {$types} images are allowed.");
        }

        // Derive extension from MIME, never from client filename
        $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $ext    = $extMap[$detectedMime] ?? 'jpg';

        // Ensure upload directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = $prefix . uniqid() . '.' . $ext;

        // Delete old file if one exists
        $this->deleteImageFile($entity->$field);

        $imageFile->moveTo($uploadDir . $filename);

        // Build stored path — strip WWW_ROOT so it's relative to webroot
        $relativePath = str_replace(WWW_ROOT, '', $uploadDir) . $filename;
        $entity->$field = $leadingSlash ? '/' . ltrim($relativePath, '/') : $relativePath;
        $entity->setDirty($field, true);
    }

    /**
     * Deletes a stored image file if it exists on disk.
     */
    private function deleteImageFile(?string $storedPath): void
    {
        if (!$storedPath) {
            return;
        }

        $fullPath = WWW_ROOT . ltrim($storedPath, '/');
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}