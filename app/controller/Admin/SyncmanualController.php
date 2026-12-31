<?php

namespace app\controller\Admin;

use app\action\admin\SyncmanualActions;
use app\formRequest\SyncManualDownloadArchiviRequest;
use app\formRequest\SyncManualDownloadFileRequest;
use app\service\Archive\ArchiveService;
use app\service\Fs\FS;
use app\service\Storage\Storage;
use app\service\Sync\Load\LoadService;
use app\service\Sync\SyncService;
use app\service\Zip\ZipService;
use JetBrains\PhpStorm\NoReturn;
use Throwable;

class SyncmanualController extends AdminscController
{
    public function __construct(
        private readonly SyncService $service,
        private readonly ZipService  $zipService,
        private readonly bool        $doLoad = true,
    )
    {
        parent::__construct();
    }


    public function actionLoad(LoadService $service): void
    {
        try {
            $service->checkXMLFuncExist();
            $service->moveFilesLoaded();
            $service->logger->write('**************');

            if ($this->doLoad) {
                $service->loadCategories();
            }
            response()->json(['pupup' => 'категории успешно загружены',
                'loaded' => 'category',
                'bottom' => date('Y-m-d H:i:s') . ' - Категории загружены']);

        } catch (Throwable $exception) {
            response()->popup('Ошибка загрузки ' . $exception->getMessage());
        }
    }

    public function actionLoadcategories(LoadService $service): void
    {
        try {
            if ($this->doLoad) {
                $service->loadCategories();
            }
            response()->json(['popup' => 'категории успешно загружены',
                'loaded' => 'category',
                'bottom' => date('Y-m-d H:i:s') . ' - Категории загружены']);
        } catch (Throwable $exception) {
            response()->popup($exception->getMessage());
        }
    }

    public function actionLoadproducts(LoadService $service): void
    {
        try {
            if ($this->doLoad) {
                $service->loadProducts();
            }
            response()->json(['popup' => 'товары успешно загружены',
                'loaded' => 'product',
                'bottom' => date('Y-m-d H:i:s') . ' - Товары загружены']);
        } catch (Throwable $exception) {
            response()->popup($exception->getMessage());
        }
    }

    public function actionLoadprices(LoadService $service): void
    {
        try {
            if ($this->doLoad) {
                $service->loadPrices();
            }
            $message = date('Y-m-d H:i:s') . ' - Синхронизация прошла успешно';
            Storage::disk('logs')->put('sync/success.txt', $message);

            response()->json([
                'message' => $message,
                'popup' => 'цены успешно загружены',
                'loaded' => 'price',
                'bottom' => date('Y-m-d H:i:s') . ' - Цены загружены'],
            );
        } catch (Throwable $exception) {
            response()->popup($exception->getMessage());
        }
    }

    public function actionUploadFiles(SyncManualDownloadFileRequest $files, SyncmanualActions $actions)
    {
        $file = $files->validated()['file'];
        $actions::unploadFile($file);
    }


    #[NoReturn]
    public function actionIndex(): void
    {
        view('admin.sync.sync_manual');
    }

    public function actionApi(): void
    {
        $loadFiles = $this->service->loadFiles();
        $logLines  = $this->service->logLines();
        response()->json(compact('loadFiles', 'logLines'));
    }

    public function actionCleansuccesslog(): void
    {
        Storage::disk('logs')->clean('sync/success.txt');
        $logLines = $this->service->logLines();
        response()->json(['popup' => 'Логи очищены', 'logLines' => $logLines]);
    }

    public function actionDeletefiles(SyncmanualActions $actions): void
    {
        $this->service->deleteAllFiles();
        $loadFiles = $this->service->loadFiles();
        response()->json($loadFiles);
    }

    #[NoReturn]
    public function actionUploadextract(SyncManualDownloadArchiviRequest $req): void
    {
        $file = $req->safe()->only('file')['file'];
        $name = $file->getClientOriginalName();
        $path = env('SYNC_PATH');
        $file->move(FS::platformSlashes(ROOT . $path), $name);

        (new ArchiveService())->archiveFilePath(ROOT . $path . $name)
            ->toPath(ROOT . $path . 'unzipped/')
            ->extract();
    }
}


