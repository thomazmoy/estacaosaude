<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Faturamento & Glosas de Convênios — Clínica Base</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 20px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #0284c7;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            color: #0369a1;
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
            background-color: #f1f5f9;
            font-weight: bold;
            border-top: 2px solid #cbd5e1;
        }
    </style>
</head>
<body>

    @include('reports.templates.report-header', [
        'title' => 'Relatório de Faturamento & Glosas de Convênios',
        'subtitle' => 'Demonstrativo de lotes enviados, valores recebidos e taxa de glosas acatadas',
        'unit' => $unit,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'emittedAt' => $emittedAt,
        'emittedBy' => $emittedBy
    ])

    {{-- KPIs Resumo --}}
    <table class="kpi-container">
        <tr>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Total de Lotes</div>
                <div class="kpi-value">{{ $report['total_batches'] }}</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Faturamento Esperado</div>
                <div class="kpi-value">{{ $report['total_expected']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Valor Recebido / Pago</div>
                <div class="kpi-value" style="color: #059669;">{{ $report['total_paid']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Glosas Aplicadas</div>
                <div class="kpi-value" style="color: #e11d48;">{{ $report['total_glosa']->format() }} <span style="font-size: 10px;">({{ $report['glosa_rate'] }}%)</span></div>
            </td>
        </tr>
    </table>

    {{-- Desempenho por Convênio --}}
    <div style="font-size: 12px; font-weight: bold; margin-top: 15px; margin-bottom: 5px; color: #0369a1;">
        1. Faturamento e Glosas por Operadora de Saúde
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Convênio / Operadora</th>
                <th class="text-center">Qtd. Lotes</th>
                <th class="text-right">Faturamento Esperado</th>
                <th class="text-right">Valor Recebido</th>
                <th class="text-right">Valor Glosado</th>
                <th class="text-right">Taxa de Glosa (%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['by_convenio'] as $item)
                <tr>
                    <td><strong>{{ $item['name'] }}</strong></td>
                    <td class="text-center">{{ $item['batches_count'] }}</td>
                    <td class="text-right">{{ $item['expected']->format() }}</td>
                    <td class="text-right" style="color: #059669; font-weight: bold;">{{ $item['paid']->format() }}</td>
                    <td class="text-right" style="color: #e11d48; font-weight: bold;">{{ $item['glosa']->format() }}</td>
                    <td class="text-right" style="font-weight: bold; {{ $item['glosa_rate'] > 5 ? 'color: #e11d48;' : '' }}">{{ number_format($item['glosa_rate'], 1, ',', '.') }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 15px; color: #94a3b8;">Nenhum lote faturado no período.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td>TOTAL GERAL CONSOLIDADO</td>
                <td class="text-center">{{ $report['total_batches'] }}</td>
                <td class="text-right">{{ $report['total_expected']->format() }}</td>
                <td class="text-right" style="color: #059669;">{{ $report['total_paid']->format() }}</td>
                <td class="text-right" style="color: #e11d48;">{{ $report['total_glosa']->format() }}</td>
                <td class="text-right">{{ number_format($report['glosa_rate'], 1, ',', '.') }}%</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
