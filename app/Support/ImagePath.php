<?php

namespace App\Support;

class ImagePath
{
    public static function url(?string $filename, string $fallback = 'default.jpg'): string
    {
        $filename = trim((string) $filename);

        if ($filename === '') {
            return asset('img/' . $fallback);
        }

        if (filter_var($filename, FILTER_VALIDATE_URL)) {
            return $filename;
        }

        $paths = [
            'img/' . $filename,
            'uploads/' . $filename,
            'storage/' . $filename,
            $filename,
        ];

        foreach ($paths as $path) {
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return asset('img/' . $fallback);
    }

    public static function thumbUrl(?string $filename, int $width = 640, ?int $height = null, string $fallback = 'default.jpg'): string
    {
        $filename = trim((string) $filename);

        if ($filename === '') {
            return asset('img/' . $fallback);
        }

        if (filter_var($filename, FILTER_VALIDATE_URL)) {
            return $filename;
        }

        $localPath = self::findExistingLocalPath($filename);
        if ($localPath === null) {
            return asset('img/' . $fallback);
        }

        if (!function_exists('imagecreatetruecolor') || !function_exists('getimagesize')) {
            return self::assetFromLocalPath($localPath);
        }

        $thumbPath = self::thumbLocalPath($localPath, $width, $height);
        if (!file_exists($thumbPath)) {
            self::createThumbnail($localPath, $thumbPath, $width, $height);
        }

        if (file_exists($thumbPath)) {
            // prefer webp variant when client accepts it
            $webpPath = preg_replace('/\.[^.]+$/', '.webp', $thumbPath);
            try {
                $accept = null;
                if (function_exists('request')) {
                    $accept = request()->header('Accept');
                }
            } catch (\Throwable $e) {
                $accept = null;
            }

            if ($accept && stripos($accept, 'image/webp') !== false && file_exists($webpPath)) {
                return self::assetFromLocalPath($webpPath);
            }

            return self::assetFromLocalPath($thumbPath);
        }

        return self::assetFromLocalPath($localPath);
    }

    private static function findExistingLocalPath(string $filename): ?string
    {
        $paths = [
            public_path('img/' . $filename),
            public_path('uploads/' . $filename),
            public_path('storage/' . $filename),
            public_path($filename),
        ];

        foreach ($paths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    private static function thumbLocalPath(string $localPath, int $width, ?int $height): string
    {
        $directory = dirname($localPath);
        $basename = basename($localPath);
        $thumbDir = $directory . DIRECTORY_SEPARATOR . 'thumbs';

        if (!is_dir($thumbDir)) {
            @mkdir($thumbDir, 0755, true);
        }

        $sizeKey = $height ? $width . 'x' . $height : $width;
        return $thumbDir . DIRECTORY_SEPARATOR . $sizeKey . '_' . $basename;
    }

    private static function createThumbnail(string $sourcePath, string $thumbPath, int $width, ?int $height): void
    {
        if (!function_exists('imagecreatetruecolor') || !function_exists('getimagesize')) {
            return;
        }

        $imageInfo = @getimagesize($sourcePath);
        if ($imageInfo === false) {
            return;
        }

        [$origWidth, $origHeight, $imageType] = $imageInfo;
        if ($origWidth === 0 || $origHeight === 0) {
            return;
        }

        $ratio = $origWidth / $origHeight;
        if ($height === null) {
            $height = (int) round($width / max($ratio, 0.01));
        }

        if ($origWidth <= $width && $origHeight <= $height) {
            return;
        }

        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $source = @imagecreatefromjpeg($sourcePath);
                break;
            case IMAGETYPE_PNG:
                $source = @imagecreatefrompng($sourcePath);
                break;
            case IMAGETYPE_GIF:
                $source = @imagecreatefromgif($sourcePath);
                break;
            case IMAGETYPE_WEBP:
                $source = @imagecreatefromwebp($sourcePath);
                break;
            default:
                return;
        }

        if ($source === false) {
            return;
        }

        $thumb = imagecreatetruecolor($width, $height);
        if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_GIF || $imageType === IMAGETYPE_WEBP) {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            $transparent = imagecolorallocatealpha($thumb, 0, 0, 0, 127);
            imagefilledrectangle($thumb, 0, 0, $width, $height, $transparent);
        }

        imagecopyresampled($thumb, $source, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);

        switch ($imageType) {
            case IMAGETYPE_JPEG:
                imagejpeg($thumb, $thumbPath, 78);
                break;
            case IMAGETYPE_PNG:
                imagepng($thumb, $thumbPath, 6);
                break;
            case IMAGETYPE_GIF:
                imagegif($thumb, $thumbPath);
                break;
            case IMAGETYPE_WEBP:
                imagewebp($thumb, $thumbPath, 78);
                break;
        }

        imagedestroy($source);
        imagedestroy($thumb);

        // Also attempt to create a WebP variant of the thumbnail for smaller transfer sizes
        if (function_exists('imagewebp')) {
            $webpPath = preg_replace('/\.[^.]+$/', '.webp', $thumbPath);
            // Only create if not exists
            if (!file_exists($webpPath)) {
                // try to save webp from the created thumb resource
                $thumbForWebp = imagecreatetruecolor($width, $height);
                if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_GIF || $imageType === IMAGETYPE_WEBP) {
                    imagealphablending($thumbForWebp, false);
                    imagesavealpha($thumbForWebp, true);
                    $transparent = imagecolorallocatealpha($thumbForWebp, 0, 0, 0, 127);
                    imagefilledrectangle($thumbForWebp, 0, 0, $width, $height, $transparent);
                }
                // load from source again to resample into webp buffer
                $src2 = null;
                switch ($imageType) {
                    case IMAGETYPE_JPEG:
                        $src2 = @imagecreatefromjpeg($sourcePath);
                        break;
                    case IMAGETYPE_PNG:
                        $src2 = @imagecreatefrompng($sourcePath);
                        break;
                    case IMAGETYPE_GIF:
                        $src2 = @imagecreatefromgif($sourcePath);
                        break;
                    case IMAGETYPE_WEBP:
                        $src2 = @imagecreatefromwebp($sourcePath);
                        break;
                }
                if ($src2 !== false && $src2 !== null) {
                    imagecopyresampled($thumbForWebp, $src2, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);
                    @imagewebp($thumbForWebp, $webpPath, 78);
                    imagedestroy($src2);
                }
                imagedestroy($thumbForWebp);
            }
        }
    }

    private static function assetFromLocalPath(string $localPath): string
    {
        $relative = str_replace('\\', '/', str_replace(public_path(), '', $localPath));
        $relative = ltrim($relative, '/');

        return asset($relative);
    }
}
