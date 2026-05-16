<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 20px; }
    .header { text-align: center; border-bottom: 2px solid #3b82f6; padding-bottom: 16px; margin-bottom: 20px; }
    .header h1 { font-size: 18px; margin: 4px 0; color: #1e40af; }
    .header p  { margin: 3px 0; color: #64748b; font-size: 10px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #1e40af; color: white; padding: 7px 8px; text-align: left; font-size: 10px; }
    td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
    tr:nth-child(even) td { background: #f8fafc; }
    tfoot td { background: #eff6ff; font-weight: bold; border-top: 2px solid #3b82f6; }
    .text-right { text-align: right; }
    .text-green { color: #16a34a; }
    .text-red   { color: #dc2626; }
    .text-blue  { color: #2563eb; }
    .summary { margin-top: 20px; padding: 12px 16px; background: #f0f9ff; border-radius: 6px; border-left: 4px solid #3b82f6; }
    .footer { margin-top: 24px; text-align: center; font-size: 9px; color: #94a3b8; }
  </style>
</head>
<body>
  <div class="header">
    @if($company?->logo_url)
      <img src="{{ $company->logo_url }}" alt="Logo" style="max-height:60px; margin-bottom:8px;">
    @endif
    <h1>{{ $company?->name ?? 'Inogest-One' }}</h1>
    <p>{{ $company?->address ?? '' }}</p>
    @if($company?->nif) <p>NIF: {{ $company->nif }}</p> @endif
    <h2 style="font-size:14px; margin:8px 0; color:#1e293b;">Relatório de Controlo de Saldos</h2>
    <p>Período: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} a {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
    <p>Gerado em: {{ now()->format('d/m/Y \à\s H:i') }}</p>
  </div>

  <table>
    <thead>
      <tr>
        <th>Data</th>
        <th class="text-right">Saldo Inicial</th>
        <th class="text-right">Transferido</th>
        <th class="text-right">Compras</th>
        <th class="text-right">Saldo Final</th>
        <th>Comprovativo</th>
        <th>Aprovado Por</th>
      </tr>
    </thead>
    <tbody>
      @forelse($balances as $b)
      <tr>
        <td>{{ $b->date->format('d/m/Y') }}</td>
        <td class="text-right">{{ number_format($b->initial_balance, 2, ',', '.') }} KZ</td>
        <td class="text-right text-green">+{{ number_format($b->transferred_amount, 2, ',', '.') }} KZ</td>
        <td class="text-right text-red">-{{ number_format($b->total_purchases, 2, ',', '.') }} KZ</td>
        <td class="text-right text-blue" style="font-weight:bold">{{ number_format($b->final_balance, 2, ',', '.') }} KZ</td>
        <td>{{ $b->voucher_number ?? 'N/A' }}</td>
        <td>{{ $b->approved_by ?? 'N/A' }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="7" style="text-align:center;color:#94a3b8">Sem registos no período</td>
      </tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <td><strong>TOTAIS</strong></td>
        <td class="text-right">{{ number_format($totals['total_initial'], 2, ',', '.') }} KZ</td>
        <td class="text-right text-green">+{{ number_format($totals['total_transferred'], 2, ',', '.') }} KZ</td>
        <td class="text-right text-red">-{{ number_format($totals['total_purchases'], 2, ',', '.') }} KZ</td>
        <td class="text-right text-blue">{{ number_format($totals['total_final'], 2, ',', '.') }} KZ</td>
        <td colspan="2"></td>
      </tr>
    </tfoot>
  </table>

  <div class="summary">
    <strong>Diferença (Transferências − Compras):</strong>
    <span style="color: {{ $totals['difference'] >= 0 ? '#16a34a' : '#dc2626' }}; font-weight:bold">
      {{ number_format($totals['difference'], 2, ',', '.') }} KZ
    </span>
  </div>

  <div class="footer">
    Inogest-One — Documento gerado automaticamente em {{ now()->format('d/m/Y H:i:s') }}
  </div>
</body>
</html>
