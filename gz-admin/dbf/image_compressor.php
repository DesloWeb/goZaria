<?php
/**
 * Image Optimizer
 * Reduces image size to 99KB or less
 * Supports JPG, PNG, WEBP
 */

function optimize_image(
    string $sourcePath,
    string $destinationPath,
    int $maxSizeKB = 99,
    int $maxWidth = 1200
): bool {

    if (!file_exists($sourcePath)) {
        return false;
    }

    [$width, $height, $type] = getimagesize($sourcePath);

    // Load image
    switch ($type) {
        case IMAGETYPE_JPEG:
            $image = imagecreatefromjpeg($sourcePath);
            break;
        case IMAGETYPE_PNG:
            $image = imagecreatefrompng($sourcePath);
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
            break;
        case IMAGETYPE_WEBP:
            $image = imagecreatefromwebp($sourcePath);
            break;
        default:
            return false;
    }

    // Resize if width is too large
    if ($width > $maxWidth) {
        $ratio = $height / $width;
        $newWidth  = $maxWidth;
        $newHeight = (int) ($maxWidth * $ratio);

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled(
            $resized,
            $image,
            0, 0, 0, 0,
            $newWidth,
            $newHeight,
            $width,
            $height
        );
        imagedestroy($image);
        $image = $resized;
    }

    // Compress iteratively
    $quality = 85;
    do {
        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($image, $destinationPath, $quality);
                break;
            case IMAGETYPE_PNG:
                $pngQuality = (int) round((100 - $quality) / 10);
                imagepng($image, $destinationPath, $pngQuality);
                break;
            case IMAGETYPE_WEBP:
                imagewebp($image, $destinationPath, $quality);
                break;
        }

        $quality -= 5;

    } while (filesize($destinationPath) > ($maxSizeKB * 1024) && $quality > 20);

    imagedestroy($image);

    return filesize($destinationPath) <= ($maxSizeKB * 1024);
}
