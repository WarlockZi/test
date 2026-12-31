<?php


namespace app\service\Storage;


use app\service\Fs\FS;

class Storage
{
    protected string $file;
    protected array|false $files;
    protected string $diskRoot;


    public function __construct(string $rootPath)
    {
        $this->diskRoot    = rtrim(FS::resolve($rootPath), '/\\') . DIRECTORY_SEPARATOR;
    }

    public static function disk(string $name = 'product'): self
    {
        $root = match ($name) {
            'app' => FS::resolve(storage_path(), 'app'),

            'sync' => FS::resolve(storage_path(), 'app', 'sync'),
            'userData' => FS::resolve(storage_path(), 'app', 'userData'),

            'product' => FS::resolve(storage_path(), 'app', 'pic', 'product'),
            'blog' => FS::resolve(storage_path(), 'app', 'pic', 'blog'),

            'logs' => FS::resolve(storage_path(), 'logs'),
            default => storage_path(),
        };

        return new self($root);
    }

    public function get(string $path): string|false
    {
        $fullPath = $this->getFullPath($path);

        if (!file_exists($fullPath)) {
            response(status: 500)->popup("Файл не найден: {$fullPath}");
        }
        if (!is_readable($fullPath)) {
            response(status: 500)->popup("нет прав читать файл: {$fullPath}");
        }

        return file_get_contents($fullPath);
    }

    public function put(string $path, string $content): bool
    {
        $fullPath = $this->getFullPath($path);
        $dir      = dirname($fullPath);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return file_put_contents($fullPath, "\n".$content, FILE_APPEND) !== false;
    }
    public function clean(string $path): bool
    {
        $fullPath = $this->getFullPath($path);
        $dir      = dirname($fullPath);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return file_put_contents($fullPath, "") !== false;
    }

    public function delete(string $path): bool {
        $fullPath = rtrim($this->diskRoot, '/') . '/' . ltrim($path, '/');

        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }

    public function deleteMany(array $paths): void {
        foreach ($paths as $path) {
            $this->delete($path);
        }
    }

    public function exists(string $path): bool
    {
        return file_exists($this->getFullPath($path));
    }

    protected function getFullPath(string $path): string
    {
        $cleanPath = ltrim($path, '/\\');
        return FS::platformSlashes($this->diskRoot.$cleanPath);
    }

    public function files(?string $directory = null, ?string $extension = null): array
    {
        $path = $directory ? $this->getFullPath($directory) : $this->diskRoot;

        if (!is_dir($path)) {
            return [];
        }

        $items = scandir($path);
        $files = [];

        $targetExt = $extension ? strtolower(ltrim($extension, '.')) : null;

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $fullItemPath = $path . DIRECTORY_SEPARATOR . $item;

            if (is_file($fullItemPath)) {

                if ($targetExt !== null) {
                    $fileExt = pathinfo($item, PATHINFO_EXTENSION);

                    if (strtolower($fileExt) !== $targetExt) {
                        continue;
                    }
                }

                $relPath = $directory
                    ? rtrim($directory, '/\\') . '/' . $item
                    : $item;

                $files[] = str_replace('\\', '/', $relPath);
            }
        }

        return $files;
    }
}