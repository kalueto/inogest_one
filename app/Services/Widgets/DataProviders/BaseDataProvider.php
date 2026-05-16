<?php

namespace App\Services\Widgets\DataProviders;

abstract class BaseDataProvider
{
    protected $user;

    public function __construct()
    {
    }

    abstract public function provide($user): array;

    protected function resolveCompanyId($user)
    {
        return $user?->tenant_id ?? null;
    }

    protected function formatNumber($value, int $decimals = 2): string
    {
        return number_format($value, $decimals, ',', '.');
    }

    protected function formatCurrency($value): string
    {
        return 'AOA ' . $this->formatNumber($value);
    }

    protected function formatPercentage($value, int $decimals = 1): string
    {
        return $this->formatNumber($value, $decimals) . '%';
    }
}
