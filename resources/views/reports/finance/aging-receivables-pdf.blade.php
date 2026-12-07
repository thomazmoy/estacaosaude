<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Aging de Inadimplência — Clínica Base</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 20px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #e11d48;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            color: #be123c;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            margin-top: 5px;
            color: #374151;
        }
        .meta-info {
            font-size: 10px;
            color: #6b7280;
            margin-top: 3px;
        }
        .kpi-container {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .kpi-box {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 4px;
            text-align: center;
        }
        .kpi-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            color: #64748b;
        }
        .kpi-value {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: bold;
            text-align: left;
            padding: 6px 8px;
            border-bottom: 1px solid #cbd5e1;
            font-size: 10px;
            text-transform: uppercase;
        }
        table.data-table td {
            padding: 5px 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row {
            background-color: #fff1f2;
            font-weight: bold;
            border-top: 2px solid #f43f5e;
            color: #9f1239;
        }
    </style>
</head>
<body>

    @include('reports.templates.report-header', [
        'title' => 'Relatório de Aging de Inadimplência (Contas a Receber em Atraso)',
        'subtitle' => 'Apuração analítica de títulos vencidos e estratificação por faixas de idade',
        'unit' => $unit,
        'startDate' => $referenceDate,
        'endDate' => $referenceDate,
        'emittedAt' => $emittedAt,
        'emittedBy' => $emittedBy
    ])

    {{-- KPIs Resumo --}}
    <table class="kpi-container">
        <tr>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Total em Aberto</div>
                <div class="kpi-value">{{ $report['total_open_cents']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Total Vencido (Inadimplência)</div>
                <div class="kpi-value" style="color: #e11d48;">{{ $report['total_overdue_cents']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Taxa de Inadimplência</div>
                <div class="kpi-value" style="color: #e11d48;">{{ $report['delinquency_rate'] }}%</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Títulos em Atraso</div>
                <div class="kpi-value">{{ $report['overdue_titles_count'] }} <span style="font-size: 10px; color: #64748b;">(de {{ $report['total_titles_count'] }})</span></div>
            </td>
        </tr>
    </table>

    {{-- Faixas de Atraso (Buckets) --}}
    <div style="font-size: 12px; font-weight: bold; margin-top: 15px; margin-bottom: 5px; color: #0369a1;">
        1. Estratificação por Faixas de Vencimento
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Faixa de Atraso</th>
                <th class="text-center">Quantidade de Títulos</th>
                <th class="text-right">Saldo em Aberto (R$)</th>
                <th class="text-right">% Representatividade</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report['buckets'] as $bucket)
                <tr>
                    <td><strong>{{ $bucket['label'] }}</strong></td>
                    <td class="text-center">{{ $bucket['count'] }}</td>
                    <td class="text-right" style="font-weight: bold; {{ $bucket['label'] !== 'A Vencer (No Prazo)' ? 'color: #e11d48;' : 'color: #059669;' }}">
                        {{ $bucket['amount']->format() }}
                    </td>
                    <td class="text-right">{{ $bucket['percentage'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Listagem Nominal de Títulos Vencidos --}}
    <div style="font-size: 12px; font-weight: bold; margin-top: 15px; margin-bottom: 5px; color: #be123c;">
        2. Títulos Vencidos em Aberto (Ordenados por Maior Atraso)
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Nº Título</th>
                <th>Paciente / Sacado</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th class="text-center">Vencimento</th>
                <th class="text-center">Atraso</th>
                <th class="text-right">Saldo Devedor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['overdue_receivables'] as $item)
                <tr>
                    <td><strong>{{ $item['title_number'] }}</strong></td>
                    <td>{{ $item['client_name'] }}</td>
                    <td>{{ $item['client_cpf'] }}</td>
                    <td>{{ $item['client_phone'] }}</td>
                    <td class="text-center">{{ $item['due_date']->format('d/m/Y') }}</td>
                    <td class="text-center" style="color: #e11d48; font-weight: bold;">{{ $item['days_overdue'] }} dias</td>
                    <td class="text-right" style="font-weight: bold; color: #e11d48;">{{ $item['balance']->format() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 15px; color: #94a3b8;">Nenhum título vencido em aberto encontrado.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="6">TOTAL VENCIDO CONSOLIDADO</td>
                <td class="text-right">{{ $report['total_overdue_cents']->format() }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
