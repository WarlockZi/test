<?php

namespace app\service\Sync;

use app\service\Fs\FS;
use app\service\Logger\SyncLogger;
use app\service\Storage\Storage;
use app\service\Sync\Load\LoadService;
use app\service\Zip\ZipErrorMessages;
use JetBrains\PhpStorm\NoReturn;


class SyncService
{
    public string $archiveDir = '';
    public string $unzippedDir = '';
    public string $importFile = '';
    public string $offerFile = '';
    public string $zipFileFullPath = '';

    use ZipErrorMessages;

    public function __construct(
        protected LoadService $loadService,
        protected SyncLogger  $logger,
        private SyncActions   $actions,
        private string        $storagePath = '/storage/app/sync/',
        private string        $unzippedPath = 'unzipped/',
        private string        $loadedPath = 'loaded/',
    )
    {
        $this->actions = new SyncActions($this->logger);

        $this->archiveDir  = $this->storagePath;
        $this->unzippedDir = FS::ensureDir($this->storagePath, $this->unzippedPath);;

        $this->importFile = $this->unzippedDir . env("SYNC_IMPORT_FILE");
        $this->offerFile  = $this->unzippedDir . env("SYNC_OFFER_FILE");
    }

    #[NoReturn]
    public function requestFrom1s(): void
    {
        $this->actions->setCORS();

        $this->actions->checkJson();

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->logger->write('начата синхронизация request is get !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!');
            if (isset($_GET['type']) && $_GET['type'] === 'catalog') {

                if (isset($_GET['mode']) && $_GET['mode'] === 'checkauth') {
                    $this->actions->checkAuth();
                }

                if (isset($_GET['mode']) && $_GET['mode'] === 'init') {
                    $this->actions->init();
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->actions->createDirIfNotExist($this->archiveDir);
            $this->actions->createDirIfNotExist($this->unzippedDir);
            $this->actions->createDirIfNotExist($this->unzippedDir . 'loaded');
            $this->saveUnzip();
        }
        if ($this->actions->allFilesUnzipped($this->importFile, $this->offerFile)) {
            $this->actions->respondAndContinue();
            $this->logger->write('Load started');

            $loadedFiles      = $this->actions->moveUnzippedToLoaded($this->unzippedDir);
            $this->importFile = $loadedFiles['importFile'];
            $this->offerFile  = $loadedFiles['offerFile'];
            $this->loadService->run();

            $this->actions->clearSyncDir($this->archiveDir);
        }
    }

    #[NoReturn]
    private function saveUnzip(): void
    {
        if (!isset($_GET['mode']) || $_GET['mode'] !== 'file') {
            $this->logger->write('$_GET[mode] is not file');
        }
        $this->zipFileFullPath = $this->actions->saveFiles($this->archiveDir);
        $this->actions->unzip($this);
    }

    public function deleteAllFiles(): void
    {
        $dir = FS::ensureDir($this->storagePath, $this->unzippedPath);
//        $dir   = $store::getUnzippedDir();
//        $files = $store->getFiles($dir);
        $files = FS::files($dir);
//        getFiles($dir);
        foreach ($files as $file) {
            unlink($file);
        }
    }

    public function logLines(): array
    {

        $logs = Storage::disk('logs')->get('sync\success.txt');
        if ($logs) {
            return explode("\n", trim($logs));
        }
        return [];
    }

    public function loadFiles(): array
    {
        $loadFiles = Storage::disk('sync')->files('unzipped', 'xml');
        $files     = [];
        foreach ($loadFiles as $file) {
            $filename = str_replace('unzipped/', '', $file);
            if ($filename === env('SYNC_IMPORT_FILE')) {
                $files['import'] = 0;
            }
            if ($filename === env('SYNC_OFFER_FILE')) {
                $files['offer'] = 0;
            }
        }
        return $files;
    }

}

