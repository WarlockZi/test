<?php

namespace app\service\Image;


class BaseImage
{
    protected string $basePath;
    private string $noImage;
    protected int $maxHeight = 600;
    protected int $maxWidth = 600;
    protected int $quality = 60;
    protected int $maxThumbHeight = 300;
    protected int $maxThumbWidth = 300;

    public function __construct()
    {
        $this->basePath = env('PIC_BASE_PATH');
        $this->noImage  = env('PIC_SERVICE') . "nophoto-min.jpg";
    }
}
