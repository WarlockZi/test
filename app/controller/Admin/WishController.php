<?php

namespace app\controller\Admin;

use app\service\Storage\Storage;
use app\service\Storage\StorageProd;
use JetBrains\PhpStorm\NoReturn;

class WishController extends AdminscController
{
    public function __construct()
    {
        parent::__construct();
    }

    #[NoReturn]
    public function actionIndex(): void
    {
        $content = Storage::disk('app')->get('userData\wish.txt');
        view('admin.wish.wish', ['content' => $content]);
    }

    public function actionSave(): void
    {
        if (isset($_POST['content'])) {
            $content = $_POST['content'];
            StorageProd::putFileContent('wish', $content);
            header('Location:/adminsc/wish');
        }
    }
}
