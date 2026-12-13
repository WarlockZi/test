<?php


namespace app\repository;

class ImageRepository
{
    private static $noImage = PIC_SERVICE . "/nophoto-min.jpg";

    public static function getImg($path = "")
    {
        $file = ROOT . $path;
        return (is_readable($file) && $path && is_file($file))
            ? $path
            : self::$noImage;
    }

}
