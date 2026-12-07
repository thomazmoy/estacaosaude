<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Faturamento por Procedimento — Clínica Base</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 20px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #059669;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            color: #047857;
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
            background-color: #ecfdf5;
            font-weight: bold;
            border-top: 2px solid #10b981;
            color: #065f46;
        }
    </style>
</head>
<body>

    @include('reports.templates.report-header', [
        'title' => 'Relatório de Faturamento por Procedimento & Serviço',
        'subtitle' => 'Apuração de volume realizado, receita bruta, descontos e receita líquida',
        'unit' => $unit,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'emittedAt' => $emittedAt,
        'emittedBy' => $emittedBy
    ])

    {{-- KPIs Resumo --}}
    <table class="kpi-container">
        <tr>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Atendimentos Concluídos</div>
                <div class="kpi-value">{{ $report['total_count'] }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Receita Bruta</div>
                <div class="kpi-value">{{ $report['gross_revenue']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Descontos Concedidos</div>
                <div class="kpi-value" style="color: #e11d48;">{{ $report['total_discounts']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Receita Líquida</div>
                <div class="kpi-value" style="color: #059669;">{{ $report['net_revenue']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Ticket Médio Geral</div>
                <div class="kpi-value">{{ $report['average_ticket']->format() }}</div>
            </td>
        </tr>
    </table>

    {{-- Detalhamento por Procedimento --}}
    <table class="data-table">
        <thead>
            <tr>
                <th>Categoria</th>
                <th>Procedimento / Serviço</th>
                <th class="text-center">Qtd. Realizada</th>
                <th class="text-right">Receita Bruta</th>
                <th class="text-right">Descontos</th>
                <th class="text-right">Receita Líquida</th>
                <th class="text-right">Ticket Médio</th>
                <th class="text-right">% Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['procedures'] as $proc)
                <tr>
                    <td><span style="font-size: 9px; text-transform: uppercase; background: #e2e8f0; padding: 2px 4px; border-radius: 3px;">{{ $proc['type'] }}</span></td>
                    <td><strong>{{ $proc['title'] }}</strong></td>
                    <td class="text-center">{{ $proc['count'] }}</td>
                    <td class="text-right">{{ $proc['gross']->format() }}</td>
                    <td class="text-right" style="color: #e11d48;">{{ $proc['discounts']->format() }}</td>
                    <td class="text-right" style="font-weight: bold; color: #059669;">{{ $proc['net']->format() }}</td>
                    <td class="text-right">{{ $proc['avg_ticket']->format() }}</td>
                    <td class="text-right">{{ $proc['percentage'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px; color: #94a3b8;">Nenhum atendimento faturado no período.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="2">TOTAL GERAL CONSOLIDADO</td>
                <td class="text-center">{{ $report['total_count'] }}</td>
                <td class="text-right">{{ $report['gross_revenue']->format() }}</td>
                <td class="text-right" style="color: #e11d48;">{{ $report['total_discounts']->format() }}</td>
                <td class="text-right">{{ $report['net_revenue']->format() }}</td>
                <td class="text-right">{{ $report['average_ticket']->format() }}</td>
                <td class="text-right">100,0%</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
