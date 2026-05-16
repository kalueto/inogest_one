<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório do Mercado Formal</title>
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
            border-bottom: 2px solid #3B82F6;
        }
        .header h1 {
            font-size: 18px;
            margin: 0;
            color: #3B82F6;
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
            background-color: #3B82F6;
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
        .financials {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }
        .financials table {
            width: 60%;
            margin: 0 auto;
        }
        .financials td {
            border: none;
            padding: 8px;
        }
        .text-success { color: #22C55E; }
        .text-danger { color: #EF4444; }
        .text-primary { color: #3B82F6; }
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
        <h1>RELATÓRIO DE COMPRAS - MERCADO FORMAL</h1>
        <p>{{ $companyName }}</p>
    </div>
    
    <div class="period">
        Período: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
    </div>
    
    @foreach($report['categories'] as $category => $data)
        <div class="section">
            <div class="section-title">{{ strtoupper($category) }}</div>
            <table>
                <thead>
                    <tr>
                        <th>Produtos / Materiais</th>
                        <th>Peso/Un</th>
                        <th>P. Unitário</th>
                        <th>Total</th>
                        <th>Fornecedor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['items'] as $item)
                        <tr>
                            <td>{{ $item['designation'] }}</td>
                            <td class="text-center">
                                @if($item['quantity_weight'] > 0)
                                    {{ number_format($item['quantity_weight'], 3, ',', '.') }} KG
                                @else
                                    {{ (float)$item['quantity_unit'] . ' ' . $item['unit'] }}
                                @endif
                            </td>
                            <td class="text-right">{{ number_format($item['unit_price'], 2, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($item['total_price'], 2, ',', '.') }}</td>
                            <td>{{ $item['supplier'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="subtotal">
                Subtotal {{ strtoupper($category) }}: {{ number_format($data['subtotal'], 2, ',', '.') }} Kz
            </div>
        </div>
    @endforeach
    
    <div class="financials">
        <h3 style="text-align: center; margin-bottom: 15px; font-size: 11px;">Conciliação de Tesouraria</h3>
        <table>
            <tr>
                <td><strong>Saldo Inicial</strong></td>
                <td class="text-right font-bold">{{ number_format($report['financials']['initial_balance'], 2, ',', '.') }} Kz</td>
            </tr>
            @foreach($report['financials']['transfers'] as $transfer)
                <tr>
                    <td class="text-success">{{ $transfer['label'] }}</td>
                    <td class="text-right text-success font-bold">+ {{ number_format($transfer['amount'], 2, ',', '.') }} Kz</td>
                </tr>
            @endforeach
            <tr>
                <td class="text-danger"><strong>Total Compras</strong></td>
                <td class="text-right text-danger font-bold">- {{ number_format($report['total_value'], 2, ',', '.') }} Kz</td>
            </tr>
            <tr style="border-top: 2px solid #333;">
                <td><strong>Saldo Final</strong></td>
                <td class="text-right text-primary font-bold" style="font-size: 12px;">{{ number_format($report['financials']['final_balance'], 2, ',', '.') }} Kz</td>
            </tr>
        </table>
    </div>
    
    <div class="footer">
        Relatório de compras via mercado formal (fornecedores registados).<br>
        Processado em: {{ $generatedAt }}
    </div>
    
    <div class="signatures">
        <div class="signature">
            <div class="signature-line"></div>
            <div style="margin-top: 5px;">Responsável Compras</div>
            <div style="font-size: 8px; color: #666;">{{ auth()->user()->name ?? 'Administrador' }}</div>
        </div>
        <div class="signature">
            <div class="signature-line"></div>
            <div style="margin-top: 5px;">Gestor Financeiro</div>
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
