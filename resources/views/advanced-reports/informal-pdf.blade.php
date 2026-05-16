<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório do Mercado Informal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #F97316;
        }
        .header h1 {
            font-size: 18px;
            margin: 0;
            color: #F97316;
        }
        .header p {
            font-size: 10px;
            margin: 5px 0 0;
            color: #666;
        }
        .period {
            text-align: center;
            margin-bottom: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #F97316;
            color: white;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th {
            background-color: #f0f0f0;
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }
        td {
            border: 1px solid #ddd;
            padding: 5px;
            font-size: 9px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .subtotal {
            text-align: right;
            font-weight: bold;
            padding: 5px 10px;
            background-color: #f9f9f9;
            margin-top: 5px;
        }
        .totals {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }
        .totals table {
            width: 60%;
            margin: 0 auto;
        }
        .totals td {
            border: none;
            padding: 8px;
        }
        .text-success { color: #22C55E; }
        .text-danger { color: #EF4444; }
        .text-primary { color: #F97316; }
        .font-bold { font-weight: bold; }
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 8px;
            color: #999;
        }
        .signatures {
            margin-top: 40px;
            display: table;
            width: 100%;
        }
        .signature {
            display: table-cell;
            text-align: center;
            width: 50%;
            vertical-align: top;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin: 30px auto 0;
            padding-top: 5px;
            width: 80%;
        }
        @media print {
            body { padding: 0; }
            .section { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RELATÓRIO DO MERCADO INFORMAL</h1>
        <p>{{ $companyName }}</p>
    </div>
    
    <div class="period">
        Período: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
    </div>
    
    @php
        $grouped = collect($report['items'] ?? [])->groupBy('category');
    @endphp
    
    @foreach($grouped as $category => $items)
        <div class="section">
            <div class="section-title">{{ strtoupper($category) }}</div>
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Designação</th>
                        <th>Unidade</th>
                        <th>Peso (KG)</th>
                        <th>Quant.</th>
                        <th>Preço Unit.</th>
                        <th>Total</th>
                        <th>Fornecedor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($item['date'])->format('d/m/Y') }}</td>
                            <td>{{ $item['description'] }}</td>
                            <td class="text-center">{{ $item['unit'] ?? '—' }}</td>
                            <td class="text-right">{{ $item['unit'] === 'kg' ? number_format($item['quantity'], 3, ',', '.') : '—' }}</td>
                            <td class="text-right">{{ $item['unit'] !== 'kg' ? number_format($item['quantity'], 2, ',', '.') : '—' }}</td>
                            <td class="text-right">{{ number_format($item['unit_price'] ?? 0, 2, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($item['amount'], 2, ',', '.') }}</td>
                            <td>{{ $item['supplier'] ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="subtotal">
                Subtotal {{ strtoupper($category) }}: {{ number_format($items->sum('amount'), 2, ',', '.') }} Kz
            </div>
        </div>
    @endforeach
    
    <div class="totals">
        <table>
            <tr>
                <td><strong>Fundo Recebido</strong></td>
                <td class="text-right text-success font-bold">{{ number_format($report['cash_box']['total_received'] ?? 0, 2, ',', '.') }} Kz</td>
            </tr>
            <tr>
                <td><strong>Total Gasto</strong></td>
                <td class="text-right text-danger font-bold">{{ number_format($report['cash_box']['total_spent'] ?? 0, 2, ',', '.') }} Kz</td>
            </tr>
            <tr>
                <td><strong>Saldo em Caixa</strong></td>
                <td class="text-right text-primary font-bold">{{ number_format($report['cash_box']['current_balance'] ?? 0, 2, ',', '.') }} Kz</td>
            </tr>
        </table>
    </div>
    
    <div class="footer">
        Relatório de aquisições via caixa informal (mercado local).<br>
        Processado em: {{ $generatedAt }}
    </div>
    
    <div class="signatures">
        <div class="signature">
            <div class="signature-line"></div>
            <div style="margin-top: 5px;">Responsável Logística</div>
            <div style="font-size: 8px; color: #666;">{{ auth()->user()->name ?? 'Administrador' }}</div>
        </div>
        <div class="signature">
            <div class="signature-line"></div>
            <div style="margin-top: 5px;">Gestor de Compras</div>
            <div style="font-size: 8px; color: #666;">Data: {{ now()->format('d/m/Y') }}</div>
        </div>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
