<?php

namespace app\service\Compare;

use app\repository\CompareRepository;
use app\service\AuthService\AuthService;
use app\strategy\CompareToggleStrategy\AccountCompareToggleStrategy;
use app\strategy\CompareToggleStrategy\GuestCompareToggleStrategy;
use app\strategy\CompareToggleStrategy\ICompareToggleStrategy;

class CompareService
{
    private string $session_key = 'compares';
    private CompareRepository $repo;
    private ICompareToggleStrategy $strategy;
    public function __construct()
    {
        $this->repo     = new CompareRepository();
        $this->strategy = $this->resolveStrategy();
    }
    public function index()
    {
        return $this->strategy->index();
    }
    public function toggle($req): bool
    {
        return $this->strategy->toggleCompare($req);
    }
    public function mergeCompares($account_id)
    {
        $compares = $_SESSION[$this->session_key] ?? [];
        if (!$compares) return;

        foreach ($compares as $product_id) {
            $this->repo->addCompare($account_id, $product_id);
        }
        session()->forget($this->session_key);

    }
    private function resolveStrategy()
    {
        if (AuthService::accountId()) {
            return new AccountCompareToggleStrategy();
        }
        return new GuestCompareToggleStrategy();
    }
}