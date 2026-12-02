<?php


namespace app\repository;


use app\model\Image;
use app\view\Image\ImageView;

class ImageRepository
{
    public static $size = 1000000;
    public static $model = Image::class;

    public static $acceptedTypes = [
        'jpg', 'jpeg', 'png', 'webp', 'gif'
    ];
    public static $types = [
        "image/png" => "png",
        "image/jpg" => "jpg",
        "image/jpeg" => "jpeg",
        "image/gif" => "gif",
        "image/webp" => "webp",
    ];

    public static function getImg($path = "")
    {
        $file = ROOT . $path;
        if (is_readable($file) && $path && is_file($file)) {
            return $path;
        } else {
            return ImageView::noImageSrc();
        }
    }

}
