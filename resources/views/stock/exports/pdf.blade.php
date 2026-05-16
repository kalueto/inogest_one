<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório Detalhado de Inventário - {{ $company->name ?? 'NexaOne' }}</title>
    @php
        $primaryColor = data_get($company, 'settings.primary_color', '#0F172A');
        $secondaryColor = data_get($company, 'settings.secondary_color', '#3b82f6');
    @endphp
    <style>
        @page {
            margin: 0.8cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            line-height: 1.4;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px solid {{ $primaryColor }};
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .logo-text {
            font-size: 22pt;
            font-weight: 900;
            color: {{ $primaryColor }};
            letter-spacing: -1px;
        }
        .system-name {
            font-size: 9pt;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
        }
        .report-title {
            font-size: 16pt;
            font-weight: bold;
            margin-top: 15px;
            color: {{ $primaryColor }};
        }
        .filter-info {
            background: #f1f5f9;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 8pt;
        }
        .summary-grid {
            width: 100%;
            margin-bottom: 25px;
        }
        .summary-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 12px;
            border-radius: 12px;
            text-align: center;
        }
        .summary-label {
            display: block;
            font-size: 7pt;
            text-transform: uppercase;
            font-weight: 800;
            color: #94a3b8;
            margin-bottom: 4px;
        }
        .summary-value {
            display: block;
            font-size: 11pt;
            font-weight: 900;
            color: {{ $primaryColor }};
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .main-table th {
            background-color: {{ $primaryColor }};
            color: #ffffff;
            text-align: left;
            padding: 8px 10px;
            font-size: 7.5pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .main-table td {
            padding: 7px 10px;
            border-bottom: 1px solid #f1f5f9;
        }
        .main-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .status-badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 7pt;
            font-weight: 900;
            text-transform: uppercase;
        }
        .status-low { background: #fee2e2; color: #b91c1c; }
        .status-ok { background: #dcfce7; color: #15803d; }
        
        .section-title {
            font-size: 11pt;
            font-weight: 900;
            color: {{ $primaryColor }};
            text-transform: uppercase;
            margin-bottom: 15px;
            border-left: 4px solid {{ $secondaryColor }};
            padding-left: 10px;
        }
        .critical-list {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            padding: 15px;
            border-radius: 15px;
        }
        .critical-item {
            font-size: 8pt;
            margin-bottom: 5px;
            color: #9f1239;
        }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .footer {
            position: fixed;
            bottom: -10px;
            width: 100%;
            text-align: center;
            font-size: 7pt;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <table class="header-table">
        <tr>
            <td width="50%">
                @if($company->logo)
                    <img src="{{ public_path('storage/' . $company->logo) }}" style="max-height: 55px; max-width: 220px; object-fit: contain;">
                @else
                    <div class="logo-text">NexaOne</div>
                @endif
                <div class="system-name">{{ $company->name ?? 'Inogest' }} - Software de Gestão</div>
            </td>
            <td width="50%" class="text-right">
                <div class="report-title">Relatório Detalhado de Inventário</div>
                <div style="font-size: 9pt; color: #64748b; margin-top: 5px;">
                    Gerado em: {{ now()->format('d/m/Y') }} às {{ now()->format('H:i') }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Filtros e Info --}}
    <table width="100%" style="margin-bottom: 20px;">
        <tr>
            <td width="70%">
                <div class="filter-info">
                    <strong>Filtros Aplicados:</strong><br>
                    Pesquisa: {{ $summary['search_filter'] }} | Empresa: {{ $company->name ?? 'Geral' }}
                </div>
            </td>
            <td width="30%" class="text-right">
                <div style="font-size: 10pt; font-weight: 900;">Total de Produtos Filtrados: {{ $summary['total_products'] }}</div>
            </td>
        </tr>
    </table>

    {{-- Tabela Principal --}}
    <table class="main-table">
        <thead>
            <tr>
                <th width="22%">Produto</th>
                <th width="18%">Fornecedor Principal</th>
                <th width="10%" class="text-right">Quantidade</th>
                <th width="8%" class="text-center">Unidade</th>
                <th width="12%" class="text-right">Preço Unit.</th>
                <th width="12%" class="text-right">Preço Total</th>
                <th width="8%" class="text-right">Mínimo</th>
                <th width="10%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            @php $isLow = $p->current_stock <= $p->min_stock; @endphp
            <tr>
                <td class="text-bold">{{ $p->name }}</td>
                <td style="color: #64748b;">{{ $p->last_supplier }}</td>
                <td class="text-right text-bold">{{ number_format($p->current_stock, 1, ',', '.') }}</td>
                <td class="text-center uppercase">{{ $p->unit }}</td>
                <td class="text-right">{{ number_format($p->unit_cost_val, 2, ',', '.') }} KZ</td>
                <td class="text-right text-bold" style="color: #0F172A;">{{ number_format($p->total_val, 2, ',', '.') }} KZ</td>
                <td class="text-right" style="color: #94a3b8;">{{ number_format($p->min_stock, 1) }}</td>
                <td class="text-center">
                    @if($isLow)
                        <span class="status-badge status-low">Stock Baixo</span>
                    @else
                        <span class="status-badge status-ok">Disponível</span>
                    @endif
                </td>
            </tr>
            @endforeach
            <tr style="background-color: {{ $primaryColor }} !important; color: white;">
                <td colspan="2" class="text-bold" style="padding: 10px;">TOTAIS GERAIS</td>
                <td class="text-right text-bold">{{ number_format($summary['total_items'], 1, ',', '.') }}</td>
                <td class="text-center text-bold">ITENS</td>
                <td></td>
                <td class="text-right text-bold">{{ number_format($summary['total_value'], 2, ',', '.') }} KZ</td>
                <td colspan="2" class="text-right text-bold" style="font-size: 7pt;">{{ $summary['low_stock_count'] ?? 0 }} EM FALTA</td>
            </tr>
        </tbody>
    </table>

    <div style="page-break-inside: avoid;">
        <div class="section-title">Resumo Executivo do Estoque</div>
        
        <table width="100%" cellspacing="10">
            <tr>
                <td width="33%" class="summary-box">
                    <span class="summary-label">Estatísticas Gerais</span>
                    <p style="font-size: 8pt; margin: 5px 0;">Total de Produtos: <strong>{{ $summary['total_products'] }}</strong></p>
                    <p style="font-size: 8pt; margin: 5px 0;">Itens em Stock: <strong>{{ number_format($summary['total_items'], 1) }}</strong></p>
                    <p style="font-size: 8pt; margin: 5px 0;">Produtos com Stock Baixo: <strong style="color: #b91c1c;">{{ $summary['low_stock_count'] }}</strong></p>
                </td>
                <td width="33%" class="summary-box">
                    <span class="summary-label">Valores Financeiros</span>
                    <p style="font-size: 8pt; margin: 5px 0;">Valor Total Inventário: <strong>{{ number_format($summary['total_value'], 2, ',', '.') }} KZ</strong></p>
                    @php $avg = $summary['total_products'] > 0 ? $summary['total_value'] / $summary['total_products'] : 0; @endphp
                    <p style="font-size: 8pt; margin: 5px 0;">Valor Médio por Produto: <strong>{{ number_format($avg, 0, ',', '.') }} KZ</strong></p>
                    <p style="font-size: 8pt; margin: 5px 0;">Produto Mais Valioso: <strong>{{ $summary['most_valuable'] }}</strong></p>
                </td>
                <td width="33%" class="summary-box" style="background: #eff6ff; border-color: #bfdbfe;">
                    <span class="summary-label" style="color: #3b82f6;">Alertas e Recomendações</span>
                    <p style="font-size: 8pt; margin: 5px 0;">Produtos para Reposição: <strong>{{ $summary['low_stock_count'] }}</strong></p>
                    <p style="font-size: 9pt; font-weight: 900; color: #1d4ed8; margin-top: 10px; text-transform: uppercase;">Ação Recomendada: Reabastecer Stock</p>
                </td>
            </tr>
        </table>
    </div>

    @if($lowStockProducts->count() > 0)
    <div style="margin-top: 30px; page-break-inside: avoid;">
        <div class="section-title" style="border-left-color: #ef4444;">Produtos em Estado Crítico</div>
        <div class="critical-list">
            @foreach($lowStockProducts->take(20) as $lp)
            <div class="critical-item">
                • <strong>{{ $lp->name }}</strong> - {{ number_format($lp->current_stock, 1) }} {{ $lp->unit }} <span style="color: #64748b;">(Mínimo: {{ $lp->min_stock }})</span>
            </div>
            @endforeach
            @if($lowStockProducts->count() > 20)
            <div style="font-size: 7pt; color: #64748b; margin-top: 10px;">... e mais {{ $lowStockProducts->count() - 20 }} produtos requerem atenção.</div>
            @endif
        </div>
    </div>
    @endif

    <div class="footer">
        NexaOne - Inogest-One • Software de Gestão Profissional • Gerado por {{ auth()->user()->name }} • Página <script type="text/php">echo $PAGE_NUM . ' de ' . $PAGE_COUNT;</script>
    </div>

</body>
</html>
