<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Comissões e Repasses — Clínica Base</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 20px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #d97706;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            color: #b45309;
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
            background-color: #fffbeb;
            font-weight: bold;
            border-top: 2px solid #f59e0b;
            color: #92400e;
        }
    </style>
</head>
<body>

    @include('reports.templates.report-header', [
        'title' => 'Relatório Analítico de Comissões & Repasses',
        'subtitle' => 'Apuração de comissões por atendimento em regime de caixa e status de liquidação',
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
                <div class="kpi-label">Lançamentos Gerados</div>
                <div class="kpi-value">{{ $report['total_entries'] }}</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Base Faturada Total</div>
                <div class="kpi-value">{{ $report['total_base']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Total de Comissões</div>
                <div class="kpi-value" style="color: #b45309;">{{ $report['total_commission']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Comissões Pagas / Quitadas</div>
                <div class="kpi-value" style="color: #059669;">{{ $report['total_paid']->format() }}</div>
            </td>
        </tr>
    </table>

    {{-- Resumo por Profissional --}}
    <div style="font-size: 12px; font-weight: bold; margin-top: 15px; margin-bottom: 5px; color: #b45309;">
        Demonstrativo Consolidado por Profissional
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Profissional</th>
                <th>CRM</th>
                <th>Especialidade</th>
                <th class="text-center">Qtd. Procedimentos</th>
                <th class="text-right">Base Faturada</th>
                <th class="text-right">Comissão Total</th>
                <th class="text-right">Paga</th>
                <th class="text-right">Pendente</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['by_professional'] as $item)
                <tr>
                    <td><strong>{{ $item['name'] }}</strong></td>
                    <td>{{ $item['crm'] }}</td>
                    <td>{{ $item['specialty'] }}</td>
                    <td class="text-center">{{ $item['count'] }}</td>
                    <td class="text-right">{{ $item['base']->format() }}</td>
                    <td class="text-right" style="font-weight: bold; color: #b45309;">{{ $item['commission']->format() }}</td>
                    <td class="text-right" style="color: #059669; font-weight: bold;">{{ $item['paid']->format() }}</td>
                    <td class="text-right" style="color: #d97706; font-weight: bold;">{{ $item['pending']->format() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px; color: #94a3b8;">Nenhuma comissão gerada no período.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="3">TOTAL GERAL CONSOLIDADO</td>
                <td class="text-center">{{ $report['total_entries'] }}</td>
                <td class="text-right">{{ $report['total_base']->format() }}</td>
                <td class="text-right">{{ $report['total_commission']->format() }}</td>
                <td class="text-right" style="color: #059669;">{{ $report['total_paid']->format() }}</td>
                <td class="text-right" style="color: #d97706;">{{ $report['total_pending']->format() }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
