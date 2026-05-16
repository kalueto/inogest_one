<?php

namespace Tests\Integration;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IndexUsageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testar se índice de invoices.created_at está sendo usado
     */
    public function test_invoices_created_at_index_is_used(): void
    {
        // Skip para SQLite (não suporta EXPLAIN da mesma forma)
        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->markTestSkipped('SQLite does not support EXPLAIN in the same way as MySQL');
        }

        $from = now()->startOfMonth()->toDateString();
        $to = now()->endOfMonth()->toDateString();

        $explain = DB::select(
            "EXPLAIN SELECT count(*) FROM invoices WHERE created_at BETWEEN ? AND ?",
            [$from, $to]
        );

        // Verificar se índice está sendo usado
        $usingIndex = false;
        foreach ($explain as $row) {
            if (isset($row->key) && str_contains($row->key, 'created_at')) {
                $usingIndex = true;
                break;
            }
        }

        $this->assertTrue(
            $usingIndex,
            'Índice invoices_created_at_index não está sendo usado. Performance pode estar comprometida.'
        );
    }

    /**
     * Testar se índice de movements.created_at está sendo usado
     */
    public function test_movements_created_at_index_is_used(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->markTestSkipped('SQLite does not support EXPLAIN in the same way as MySQL');
        }

        $from = now()->startOfMonth()->toDateString();
        $to = now()->endOfMonth()->toDateString();

        $explain = DB::select(
            "EXPLAIN SELECT count(*) FROM movements WHERE created_at BETWEEN ? AND ?",
            [$from, $to]
        );

        $usingIndex = false;
        foreach ($explain as $row) {
            if (isset($row->key) && str_contains($row->key, 'created_at')) {
                $usingIndex = true;
                break;
            }
        }

        $this->assertTrue(
            $usingIndex,
            'Índice movements_created_at_index não está sendo usado. Performance pode estar comprometida.'
        );
    }

    /**
     * Testar se índice de companies.deleted_at está sendo usado
     */
    public function test_companies_deleted_at_index_is_used(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->markTestSkipped('SQLite does not support EXPLAIN in the same way as MySQL');
        }

        $explain = DB::select(
            "EXPLAIN SELECT count(*) FROM companies WHERE deleted_at IS NULL"
        );

        $usingIndex = false;
        foreach ($explain as $row) {
            if (isset($row->key) && str_contains($row->key, 'deleted_at')) {
                $usingIndex = true;
                break;
            }
        }

        $this->assertTrue(
            $usingIndex,
            'Índice companies_deleted_at_index não está sendo usado. Performance pode estar comprometida.'
        );
    }

    /**
     * Testar performance de query com índice
     */
    public function test_dashboard_queries_are_fast(): void
    {
        $from = now()->startOfMonth()->toDateString();
        $to = now()->endOfMonth()->toDateString();

        $start = microtime(true);
        
        DB::table('invoices')
            ->whereBetween('created_at', [$from, $to])
            ->count();
        
        $invoiceTime = (microtime(true) - $start) * 1000;

        $start = microtime(true);
        
        DB::table('movements')
            ->whereBetween('created_at', [$from, $to])
            ->count();
        
        $movementTime = (microtime(true) - $start) * 1000;

        // Queries devem ser rápidas (< 100ms em ambiente de teste)
        $this->assertLessThan(
            100,
            $invoiceTime,
            "Query de invoices muito lenta: {$invoiceTime}ms"
        );

        $this->assertLessThan(
            100,
            $movementTime,
            "Query de movements muito lenta: {$movementTime}ms"
        );
    }
}
