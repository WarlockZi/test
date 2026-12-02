<?php


namespace app\view\Image;


use app\model\Image;


class ImageView
{
    public static $noPhotoRelative = PIC_SERVICE . "/nophoto-min.jpg";

    public string $model = Image::class;


    public static function noImageSrc()
    {
        return self::$noPhotoRelative;
    }

}