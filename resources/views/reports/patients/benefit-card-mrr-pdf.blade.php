<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cartão Clube & MRR — Clínica Base</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 20px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #8b5cf6;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            color: #6d28d9;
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
            background-color: #f5f3ff;
            font-weight: bold;
            border-top: 2px solid #a78bfa;
            color: #5b21b6;
        }
    </style>
</head>
<body>

    @include('reports.templates.report-header', [
        'title' => 'Relatório do Cartão Clube & Receita Recorrente (MRR)',
        'subtitle' => 'Indicadores de assinaturas ativas, novas adesões, cancelamentos e faturamento mensal',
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
                <div class="kpi-label">Assinaturas Ativas</div>
                <div class="kpi-value" style="color: #6d28d9;">{{ $report['total_active'] }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Receita Recorrente (MRR)</div>
                <div class="kpi-value" style="color: #6d28d9;">{{ $report['total_mrr']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Novas no Período</div>
                <div class="kpi-value" style="color: #059669;">+{{ $report['new_subscriptions'] }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Canceladas (Churn)</div>
                <div class="kpi-value" style="color: #e11d48;">-{{ $report['cancelled_subscriptions'] }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Suspensas / Atraso</div>
                <div class="kpi-value" style="color: #d97706;">{{ $report['suspended_subscriptions'] }}</div>
            </td>
        </tr>
    </table>

    {{-- Distribuição por Plano --}}
    <div style="font-size: 12px; font-weight: bold; margin-top: 15px; margin-bottom: 5px; color: #6d28d9;">
        Distribuição e Faturamento por Plano de Benefícios
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Plano de Benefícios</th>
                <th class="text-center">Assinaturas Ativas</th>
                <th class="text-right">Receita Recorrente (MRR)</th>
                <th class="text-right">% Representatividade</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['by_plan'] as $item)
                <tr>
                    <td><strong>{{ $item['name'] }}</strong></td>
                    <td class="text-center font-bold">{{ $item['active_count'] }}</td>
                    <td class="text-right" style="font-weight: bold; color: #6d28d9;">{{ $item['mrr']->format() }}</td>
                    <td class="text-right">{{ number_format($item['percentage'], 1, ',', '.') }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center" style="padding: 15px; color: #94a3b8;">Nenhum plano cadastrado.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td>TOTAL CONSOLIDADO</td>
                <td class="text-center">{{ $report['total_active'] }}</td>
                <td class="text-right">{{ $report['total_mrr']->format() }}</td>
                <td class="text-right">100,0%</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
