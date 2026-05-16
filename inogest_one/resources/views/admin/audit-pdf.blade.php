<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Auditoria</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #f3f4f6;
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
            font-weight: bold;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .critical {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Auditoria</h1>
        <p>Gerado em: {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Total de registros: {{ $audits->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Data/Hora</th>
                <th>Empresa</th>
                <th>Usuário</th>
                <th>Ação</th>
                <th>IP</th>
                <th>Nota</th>
            </tr>
        </thead>
        <tbody>
            @foreach($audits as $audit)
                <tr>
                    <td>{{ $audit->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $audit->company?->name ?? 'N/A' }}</td>
                    <td>{{ $audit->actor?->name ?? 'Sistema' }}</td>
                    <td>
                        @if(in_array($audit->action, ['dashboard_access', 'reset_all', 'reset_module']))
                            <span class="critical">{{ $audit->action }}</span>
                        @else
                            {{ $audit->action }}
                        @endif
                    </td>
                    <td>{{ $audit->ip_address }}</td>
                    <td>{{ Str::limit($audit->audit_note, 50) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Inogest-One - Sistema de Gestão Industrial</p>
        <p>Documento confidencial - Uso restrito</p>
    </div>
</body>
</html>
