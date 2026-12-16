<?php


namespace app\service\Storage;


use app\service\Fs\FS;

class Storage
{
    protected string $storagePath;
    protected string $file;
    protected string $relativePath;
    protected array|false $files;
    protected array $dirs;
    protected string $diskRoot;


    public function __construct(string $rootPath)
    {
        $this->storagePath = storage_path();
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
            response(null, 500)->popup("Файл не найден: {$path}");
        }
        if (!is_readable($fullPath)) {
            response(null, 500)->popup("нет прав читать файл: {$path}");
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
    public function delete(string $path): bool
    {
        $fullPath = $this->getFullPath($path);

        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }

    public function exists(string $path): bool
    {
        return file_exists($this->getFullPath($path));
    }

    protected function getFullPath(string $path): string
    {
        $cleanPath = ltrim($path, '/\\');
        response()->json(['popup'=>$this->diskRoot]);
        return $this->diskRoot . $cleanPath;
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




//    public static function getFile(string $file): string
//    {
//        $self = new static(storage_path()); // Передаем корень, иначе diskRoot будет пустым
//        return $self->storagePath . $file;
//    }


    public static function getFileContent(string $file): false|string
    {
        $self = new static(storage_path());
        $path = $self->storagePath . $file;
        if (is_file($path) && is_readable($path)) {
            return file_get_contents($path);
        }
        $path = FS::createFileIfNotExist($path);
        return file_get_contents($path);
    }

}