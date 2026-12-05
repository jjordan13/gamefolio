<?php
declare(strict_types=1);

namespace App\Services;

class UploadService
{
    private string $uploadDir;
    private array $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private array $allowedVideoTypes = ['video/mp4', 'video/webm', 'video/ogg'];
    private int $maxImageSize = 5 * 1024 * 1024;   // 5 МБ для картинок
    private int $maxVideoSize = 50 * 1024 * 1024;  // 50 МБ для видео

    public function __construct()
    {
        $this->uploadDir = dirname(__DIR__, 2) . '/public/uploads/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function uploadFile(array $file, string $subdir = ''): ?array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $finfo = \finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = \finfo_file($finfo, $file['tmp_name']);
        \finfo_close($finfo);

        // Определяем тип и лимит размера
        $isVideo = in_array($mimeType, $this->allowedVideoTypes, true);
        $isImage = in_array($mimeType, $this->allowedImageTypes, true);

        if (!$isVideo && !$isImage) {
            return null;
        }

        $maxSize = $isVideo ? $this->maxVideoSize : $this->maxImageSize;
        if ($file['size'] > $maxSize) {
            return null;
        }

        $targetDir = $this->uploadDir . $subdir;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('media_', true) . '.' . $extension;
        $targetPath = $targetDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return [
                'url' => '/uploads/' . $subdir . '/' . $filename,
                'type' => $isVideo ? 'video' : 'image',
            ];
        }

        return null;
    }

    public function uploadMultipleFiles(array $files, string $subdir = ''): array
    {
        $uploadedPaths = [];
        foreach ($files['tmp_name'] as $index => $tmpName) {
            $file = [
                'name' => $files['name'][$index],
                'type' => $files['type'][$index],
                'tmp_name' => $tmpName,
                'error' => $files['error'][$index],
                'size' => $files['size'][$index],
            ];
            $result = $this->uploadFile($file, $subdir);
            if ($result !== null) {
                $uploadedPaths[] = $result;
            }
        }
        return $uploadedPaths;
    }

    public function deleteFile(string $path): void
    {
        $fullPath = dirname(__DIR__, 2) . $path;
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}