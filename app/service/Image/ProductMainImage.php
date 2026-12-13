<?php

namespace app\service\Image;

use app\model\Product;
use app\service\Fs\FS;
use Exception;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ProductMainImage extends BaseImage
{
    private ImageManager $optimizer;
    protected int $quality = 70;
    protected int $maxWidth = 550;
    protected string $productImageDir = 'product';
    private string $fileNameFromArt;
    private string $nameFromArt;
    private string $absDestinationPath;
    public string $destinationPath = '';

    private const INVALID_CHARS = ['/', '//', '\\', '\\\\', '.', '{', '}', '$'];
    private const PNG_MAX_COMPRESSION = 9;


    public function __construct(
        protected Product $product,
        protected UploadedFile $file
    )
    {
        parent::__construct();

        $this->optimizer       = new ImageManager(new Driver());
        $this->nameFromArt     = $this->sanitizeArt($this->product['art'] ?? '');
        $this->fileNameFromArt = $this->buildFileName();
    }


    public function save(): self
    {
//        $this->product = $product;
//        $this->file    = $file;
        $this->preparePaths();
        $this->deletePreviousFile();

        $image = $this->processImage();
        $this->saveImage($image);

        return $this;
    }


    private function preparePaths(): void
    {
        $this->absDestinationPath = $this->getAbsoluteDestinationPath();
        $this->destinationPath    = $this->getRelativeDestinationPath();
    }


    private function processImage(): \Intervention\Image\Image
    {
        $from = $this->file->getRealPath();

        if (!$from || !is_readable($from)) {
            throw new Exception("Файл изображения недоступен для чтения.");
        }

        $image = $this->optimizer->read($from);
        return $image->scaleDown(width: $this->maxWidth);
    }

    private function saveImage(\Intervention\Image\Image $image): void
    {
        $extension = strtolower($this->file->getClientOriginalExtension());

        match ($extension) {
            'jpg', 'jpeg' => $image->toJpeg($this->quality)->save($this->absDestinationPath),
            'png' => $this->savePng($image),
            'webp' => $image->toWebp(quality: $this->quality)->save($this->absDestinationPath),
        };
    }

    private function savePng(\Intervention\Image\Image $image): void
    {
        $compression = (int)round(self::PNG_MAX_COMPRESSION - ($this->quality / 100 * self::PNG_MAX_COMPRESSION));

        $image->save($this->absDestinationPath, [
            'interlaced' => true,
            'quality' => max(0, min(9, $compression)), // гарантируем диапазон 0-9
        ]);
    }

    public function getImageFileName(): string
    {
        return $this->fileNameFromArt;
    }

    private function sanitizeArt(string $art): string
    {
        $sanitized = str_replace(self::INVALID_CHARS, '_', $art);
        return trim(strip_tags($sanitized));
        // Дополнительно заменяем множественные подчеркивания на одно
//        return preg_replace('/_+/', '_', $sanitized);
    }


    public static function getFileNameFromArt(Product $product): string
    {
        $art       = $product['art'] ?? '';
        $sanitized = str_replace(['/', '//', '\\', '\\\\', '.'], '_', $art);
        $sanitized = trim(strip_tags($sanitized));

        // Конвертируем в ASCII для совместимости
        return mb_convert_encoding($sanitized, 'ASCII', 'UTF-8') ?: 'unknown';
    }

    private function buildFileName(): string
    {
        $extension = strtolower($this->file->getClientOriginalExtension());
        return "{$this->nameFromArt}.{$extension}";
    }

    public function getRelativeDestinationPath(): string
    {
        $dir  = FS::resolve($this->basePath . $this->productImageDir);
        $path = "{$dir}{$this->buildFileName()}";
        return FS::invertSlashes($path);
    }

    public function getAbsoluteDestinationPath(): string
    {
        $dir = FS::resolve(ROOT, $this->basePath . $this->productImageDir);
        $this->validateDirectory($dir);
        return "{$dir}{$this->buildFileName()}";
    }

    private function getAbsProductMainImageDir(): string
    {
        $dir = FS::resolve(ROOT . $this->basePath . $this->productImageDir);
        $this->validateDirectory($dir);
        return $dir;
    }

    private function validateDirectory(string $dir): void
    {
        if (!is_dir($dir) || !is_writable($dir)) {
            $error = "[ProductMainImage] Директория не существует или недоступна для записи";
            error_log($error . " : {$dir}");
            response()->json(['popup' => $error]);
        }
    }

    public function deletePreviousFile(): void
    {
        $previousImage = $this->product['own_properties']['main_image'] ?? null;

        if (empty($previousImage)) {
            return;
        }

        $dir  = $this->getAbsProductMainImageDir();
        $path = "{$dir}{$previousImage}";

        if (is_file($path) && is_writable($path)) {
            unlink($path);
        }
    }


    public function makeThumb(int $quality = 0, int $sideWidth = 0): self
    {
        // TODO: реализовать создание миниатюры
        return $this;
    }
    // private function decodeBase64Filename($filename): bool
    // {
    //     return json_decode('"' . $filename . '"');
    // }
}