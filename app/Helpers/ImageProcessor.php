<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class ImageProcessor
{
    /**
     * Crop image to a square of given size (preserves quality)
     */
    public static function makeSquare($file, $size = 500)
    {
        return Image::read($file)
            ->cover($size, $size)
            ->toJpeg(quality: 85);
    }

    /**
     * Resize image to fixed dimensions (aspect ratio NOT preserved)
     */
    public static function resizeToFixed($file, $width = 300, $height = 300)
    {
        return Image::read($file)
            ->resize($width, $height)
            ->toJpeg(quality: 85);
    }



    /**
     * Compress image to a max size (in KB)
     */
    public static function compress($file, $maxSizeKB = 2000)
    {
        $img = Image::read($file);
        $quality = 90;

        do {
            $binary = (string) $img->toJpeg(quality: $quality);
            $sizeKB = strlen($binary) / 1024;
            $quality -= 5;
        } while ($sizeKB > $maxSizeKB && $quality > 10);

        return $img->toJpeg(quality: $quality);
    }

    /**
     * Add watermark to image (bottom-right by default)
     */
    public static function addWatermark($filePath, $watermarkPath, $position = 'center', $x = 10, $y = 20)
    {
        $fileContents = file_get_contents($filePath);
    
        return Image::read($fileContents)
            ->place($watermarkPath, $position, $x, $y, 30)
            ->toJpeg(quality: 100);
    }
    
    

    /**
     * Save processed image (binary or Image object) to disk
     */
    public static function save($imageBinary, $path, $disk = 'public')
    {
        if (method_exists($imageBinary, 'toJpeg')) {
            $imageBinary = (string) $imageBinary->toJpeg(quality: 85);
        }

        Storage::disk($disk)->put($path, $imageBinary);
        return $path;
    }

    /**
     * Simple chainable method for quick use (corp, compress, save)
     */
    public static function processAndSave($file, $path, $width = 300, $height = 300, $disk = 'public')
    {
        $processed = Image::read($file)
            ->cover($width, $height)
            ->toJpeg(quality: 85);

        self::save($processed, $path, $disk);
        return $path;
    }
}