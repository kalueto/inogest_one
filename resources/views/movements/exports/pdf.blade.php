<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Movimentações Financeiras</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; color: #333; margin: 0; padding: 0; }
        .header { border-bottom: 2px solid #1e293b; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; color: #1e293b; }
        .company-name { font-size: 12px; color: #64748b; }
        .info-bar { background: #f8fafc; padding: 10px; margin-bottom: 20px; border: 1px solid #e2e8f0; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #1e293b; color: #ffffff; text-align: left; padding: 8px; text-transform: uppercase; font-size: 8px; }
        td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .text-right { text-align: right; }
        .badge { padding: 2px 5px; border-radius: 4px; color: #fff; font-size: 7px; font-weight: bold; }
        .bg-entrada { background-color: #10b981; }
        .bg-saida { background-color: #f43f5e; }
        .font-bold { font-weight: bold; }
        .summary-box { margin-top: 20px; padding: 15px; background: #f1f5f9; border-radius: 10px; text-align: right; }
        .summary-title { font-size: 9px; color: #64748b; text-transform: uppercase; margin-bottom: 5px; }
        .summary-value { font-size: 16px; font-weight: bold; color: #0f172a; }
        .footer { position: fixed; bottom: -20px; left: 0; right: 0; font-size: 8px; text-align: center; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Relatório de Movimentações</div>
        <div class="company-name">{{ $company }}</div>
    </div>

    <div class="info-bar">
        Gerado em: <strong>{{ $date }}</strong> | 
        Período: <strong>{{ $filters['date_from'] ?? 'Início' }} a {{ $filters['date_to'] ?? 'Hoje' }}</strong> |
        Tipo: <strong>{{ ucfirst($filters['type'] ?? 'Todos') }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th width="12%">Data / Hora</th>
                <th width="20%">Produto</th>
                <th width="8%">Operação</th>
                <th class="text-right" width="8%">Qtd</th>
                <th class="text-right" width="12%">Preço Un.</th>
                <th class="text-right" width="12%">Total</th>
                <th class="text-right" width="8%">Saldo</th>
                <th width="12%">Referência</th>
                <th width="8%">Operador</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $m)
            <tr>
                <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                <td><span class="font-bold">{{ $m->product->name }}</span></td>
                <td>
                    <span class="badge bg-{{ $m->type }}">{{ strtoupper($m->type) }}</span>
                </td>
                <td class="text-right">{{ number_format($m->quantity, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($m->unit_price, 2, ',', '.') }}</td>
                <td class="text-right font-bold">{{ number_format($m->total, 2, ',', '.') }}</td>
                <td class="text-right text-slate-500">{{ number_format($m->balance_after, 0, ',', '.') }}</td>
                <td><span style="font-size: 8px;">{{ $m->reference }}</span></td>
                <td>{{ $m->user->name ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-box">
        <div class="summary-title">Valor Total das Movimentações no Período</div>
        <div class="summary-value">{{ number_format($totalFinancialValue, 2, ',', '.') }} KZ</div>
    </div>

    <div class="footer">
        Este documento é um relatório oficial gerado pelo sistema Inogest-One. Página 1 de 1
    </div>
</body>
</html>
