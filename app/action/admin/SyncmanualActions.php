<?php

namespace app\action\admin;

use app\service\Fs\FS;
use app\service\Storage\Storage;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Throwable;

class SyncmanualActions
{
    private static function loadedFiles(): array
    {
        $files = Storage::disk('sync')->files('unzipped', 'xml');
        $loaded      = [];

        foreach ($files as $file) {
            if (str_ends_with($file, env("SYNC_OFFER_FILE"))) {
                $loaded[] = 'offer';
            }
            if (str_ends_with($file, env("SYNC_IMPORT_FILE"))) {
                $loaded[] = 'import';
            }
        }

        return $loaded;
    }

    public static function unploadFile(UploadedFile $files): bool
    {
        [$file, $name, $path] = self::vars($files);

        try {
            $file->move(FS::platformSlashes(ROOT . $path), $name);
            $loadedFiles = self::loadedFiles();
            response()->json(['popup' => 'Файл загружен успешно',
                'bottom' => 'файл загружен',
                'loadedFiles' => $loadedFiles,]);
        } catch (Throwable $exception) {
            $exc = $exception->getMessage();
            response()->json(['popup' => 'Ошибка загрузки файла' . ' error: ' . $exc]);
        }
    }


    public static function vars(UploadedFile $file): array
    {
        $path        = env('SYNC_PATH') . 'unzipped/';
        $name  = $file->getClientOriginalName();

        return [ $file, $name, $path];
    }
}

