<?php

namespace App\Services\Sales;

use App\Models\SalesImportLog;
use App\Models\SalesMirror;
use App\Services\Sales\SalesIntegrationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Services\AI\AIFileProcessor;
use Illuminate\Http\UploadedFile;

class SalesImportService
{
    protected SalesIntegrationService $integrationService;
    protected AIFileProcessor $aiProcessor;

    public function __construct(SalesIntegrationService $integrationService, AIFileProcessor $aiProcessor)
    {
        $this->integrationService = $integrationService;
        $this->aiProcessor = $aiProcessor;
    }

    /**
     * Importa um arquivo de vendas para o espelhamento
     */
    public function import(UploadedFile $file, string $companyId, string $userId, array $options = []): array
    {
        try {
            // Carregar arquivo CSV usando fgetcsv para evitar mime_content_type() deprecated
            $rows = [];
            $handle = fopen($file->getRealPath(), 'r');

            if (!$handle) {
                throw new \Exception("Não foi possível abrir o arquivo.");
            }

            // Detectar separador (vírgula ou ponto-e-vírgula)
            $firstLine = fgets($handle);
            rewind($handle);
            $separator = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

            while (($row = fgetcsv($handle, 0, $separator)) !== false) {
                $rows[] = $row;
            }
            fclose($handle);

            if (empty($rows)) {
                throw new \Exception("Arquivo CSV vazio.");
            }

            // Extrair cabeçalho e dados
            $headers = array_shift($rows);

            // Tentar mapeamento via IA (Gemini ou Groq)
            $aiMapping = null;
            try {
                $aiMapping = $this->aiProcessor->processSalesFile($file->getRealPath());
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("IA falhou no mapeamento: " . $e->getMessage());
            }

            $period = $this->detectPeriod($rows);

            // Aplicar overrides vindos das opções (ex: sale_date fornecida pelo utilizador)
            $overrideSaleDate = $options['sale_date'] ?? null;
            $areaId = $options['area_id'] ?? null;

            // Verificar duplicação
            $existingImport = SalesImportLog::where('company_id', $companyId)
                ->where('period_start', $period['start'])
                ->where('period_end', $period['end'])
                ->where('status', 'completed')
                ->first();

            if ($existingImport) {
                return [
                    'success' => false,
                    'message' => 'Já existe uma importação concluída para este período!',
                    'log_id' => $existingImport->id
                ];
            }

            // Criar log
            $log = SalesImportLog::create([
                'id' => (string) Str::uuid(),
                'company_id' => $companyId,
                'filename' => $file->getClientOriginalName(),
                'period_start' => $period['start'],
                'period_end' => $period['end'],
                'total_rows' => count($rows),
                'status' => 'processing',
                'imported_by' => $userId,
            ]);

            $successCount = 0;
            $failedCount = 0;
            $errors = [];

            DB::transaction(function () use ($rows, $headers, $companyId, $userId, &$successCount, &$failedCount, &$errors, $log, $period, $aiMapping, $overrideSaleDate, $areaId) {
                foreach ($rows as $index => $row) {
                    try {
                        if (empty(array_filter($row))) continue;

                        $defaultDate = $overrideSaleDate ?? $period['start'];
                        $data = $this->mapRowToSalesMirror($row, $headers, $companyId, $userId, $defaultDate, $log->id, $aiMapping);

                        // If controller provided an area_id, attach it to the import data
                        if ($areaId) $data['area_id'] = $areaId;

                        if ($this->validateRow($data)) {
                            $sale = SalesMirror::updateOrCreate(
                                [
                                    'company_id' => $companyId,
                                    'product_code' => $data['product_code'],
                                    'sale_date' => $data['sale_date'],
                                ],
                                $data
                            );

                            try {
                                $this->integrationService->processSale($sale);
                            } catch (\Exception $e) {
                                \Illuminate\Support\Facades\Log::error("Integração falhou: " . $e->getMessage());
                            }

                            $successCount++;
                        } else {
                            $failedCount++;
                            $errors[] = "Linha " . ($index + 2) . ": Dados obrigatórios em falta.";
                        }
                    } catch (\Exception $e) {
                        $failedCount++;
                        $errors[] = "Linha " . ($index + 2) . ": " . $e->getMessage();
                    }
                }

                $log->update([
                    'imported_rows' => $successCount,
                    'failed_rows' => $failedCount,
                    'errors' => $errors,
                    'status' => 'completed',
                ]);
            });

            return [
                'success' => true,
                'message' => "Importação concluída! {$successCount} importadas, {$failedCount} falhas.",
                'log_id' => $log->id,
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro crítico: ' . $e->getMessage()];
        }
    }

    protected function detectPeriod(array $rows): array
    {
        $dates = [];
        $rowCount = 0;
        foreach ($rows as $row) {
            $rowCount++;
            if ($rowCount > 100) break;

            foreach ($row as $cell) {
                if (!$cell || is_numeric($cell) || strlen($cell) < 8) continue;
                try {
                    $date = Carbon::parse($cell);
                    if ($date->year > 2000 && $date->year < 2100) $dates[] = $date;
                } catch (\Exception $e) {}
            }
        }

        if (!empty($dates)) {
            return ['start' => min($dates)->format('Y-m-d'), 'end' => max($dates)->format('Y-m-d')];
        }

        return ['start' => now()->startOfWeek()->format('Y-m-d'), 'end' => now()->endOfWeek()->format('Y-m-d')];
    }

    protected function mapRowToSalesMirror(array $row, array $headers, string $companyId, string $userId, string $defaultDate, string $logId, ?array $aiMapping = null): array
    {
        if ($aiMapping && isset($aiMapping['mapping'])) {
            $mapping = $aiMapping['mapping'];

            $resolveIndex = function($value) use ($headers) {
                if (is_numeric($value)) return (int) $value;
                // tentar encontrar por nome exato
                foreach ($headers as $i => $h) {
                    if (trim((string)$h) === trim((string)$value)) return $i;
                }
                // tentar por normalização (slug)
                $search = Str::slug((string)$value, '_');
                foreach ($headers as $i => $h) {
                    if (Str::slug((string)$h, '_') === $search) return $i;
                }
                return -1;
            };

            $quantity = $this->parseDecimal($row[$resolveIndex($mapping['quantity'] ?? -1)] ?? 0);
            $totalAmount = $this->parseDecimal($row[$resolveIndex($mapping['total_amount'] ?? -1)] ?? 0);

            $saleDateIdx = $mapping['sale_date'] ?? null;
            $saleDateValue = $saleDateIdx !== null ? ($row[$resolveIndex($saleDateIdx)] ?? $defaultDate) : $defaultDate;

            return [
                'company_id'       => $companyId,
                'sale_date'        => isset($mapping['sale_date']) ? Carbon::parse($saleDateValue ?? $defaultDate)->format('Y-m-d') : $defaultDate,
                'product_code'     => (string) ($row[$resolveIndex($mapping['product_code'] ?? -1)] ?? ''),
                'product_name_raw' => (string) ($row[$resolveIndex($mapping['product_name'] ?? -1)] ?? ''),
                'quantity_sold'    => $quantity,
                'unit_price'       => $quantity > 0 ? $totalAmount / $quantity : 0,
                'amount'           => $totalAmount,
                'discount_amount'  => $this->parseDecimal($row[$resolveIndex($mapping['discount_amount'] ?? -1)] ?? 0),
                'cost_amount'      => $this->parseDecimal($row[$resolveIndex($mapping['cost_amount'] ?? -1)] ?? 0),
                'profit_amount'    => $this->parseDecimal($row[$resolveIndex($mapping['profit_amount'] ?? -1)] ?? 0),
                'channel'          => 'AI processed',
                'import_source'    => 'AI Import',
                'import_log_id'    => $logId,
                'user_id'          => $userId,
                'inventory_processed' => false,
            ];
        }

        // Fallback Manual
        $headerMap = [];
        if (is_array($headers)) {
            foreach ($headers as $index => $header) {
                if ($header) $headerMap[Str::slug(trim($header), '_')] = $index;
            }
        }

        $getValue = function($keys, $defaultIndex) use ($row, $headerMap) {
            foreach ($keys as $key) if (isset($headerMap[$key])) return $row[$headerMap[$key]];
            return $row[$defaultIndex] ?? null;
        };

        $quantity = $this->parseDecimal($getValue(['quantity', 'quantidade'], 2));
        $totalAmount = $this->parseDecimal($getValue(['total_amount', 'total'], 3));

        return [
            'company_id'       => $companyId,
            'sale_date'        => $defaultDate,
            'product_code'     => (string) ($getValue(['product_code', 'artigo'], 0) ?? ''),
            'product_name_raw' => (string) ($getValue(['product_name', 'descricao'], 1) ?? ''),
            'quantity_sold'    => $quantity,
            'unit_price'       => $quantity > 0 ? $totalAmount / $quantity : 0,
            'amount'           => $totalAmount,
            'discount_amount'  => $this->parseDecimal($getValue(['discount_amount', 'desconto'], 4)),
            'cost_amount'      => $this->parseDecimal($getValue(['cost_amount', 'custo'], 5)),
            'profit_amount'    => $this->parseDecimal($getValue(['profit_amount', 'lucro'], 6)),
            'channel'          => 'Relatório Semanal',
            'import_source'    => 'Excel Import',
            'import_log_id'    => $logId,
            'user_id'          => $userId,
            'inventory_processed' => false,
        ];
    }

    protected function validateRow(array $data): bool
    {
        return !empty($data['product_code']) && !empty($data['product_name_raw']) && $data['quantity_sold'] > 0;
    }

    protected function parseDecimal(mixed $value): float
    {
        if (is_numeric($value)) return (float) $value;
        if (empty($value) || !is_string($value)) return 0;
        $value = trim(str_replace([' ', '.', ','], ['', '', '.'], $value));
        return (float) preg_replace('/[^0-9.]/', '', $value);
    }
}
