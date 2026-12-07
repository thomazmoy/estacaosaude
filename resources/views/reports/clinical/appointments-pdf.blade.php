<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Atendimentos & Produtividade — Clínica Base</title>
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
        .section-heading {
            font-size: 12px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 5px;
            color: #0369a1;
        }
    </style>
</head>
<body>

    @include('reports.templates.report-header', [
        'title' => 'Relatório Analítico de Atendimentos & Produtividade',
        'subtitle' => 'Volume de atendimentos clínicos, produtividade médica e receita faturada',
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
                <div class="kpi-label">Total Agendados</div>
                <div class="kpi-value">{{ $summary['total'] }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Realizados</div>
                <div class="kpi-value" style="color: #059669;">{{ $summary['completed_count'] }} <span style="font-size: 10px; color: #64748b;">({{ $summary['completed_rate'] }}%)</span></div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Faltas (No-Show)</div>
                <div class="kpi-value" style="color: #e11d48;">{{ $summary['no_show_count'] }} <span style="font-size: 10px; color: #64748b;">({{ $summary['no_show_rate'] }}%)</span></div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Faturamento Total</div>
                <div class="kpi-value">{{ $summary['total_billed']->format() }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Ticket Médio</div>
                <div class="kpi-value">{{ $summary['average_ticket']->format() }}</div>
            </td>
        </tr>
    </table>

    {{-- Produtividade por Profissional --}}
    <div class="section-heading">1. Produtividade por Profissional de Saúde</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Profissional</th>
                <th>Especialidade</th>
                <th class="text-center">Total</th>
                <th class="text-center">Realizados</th>
                <th class="text-center">Faltas</th>
                <th class="text-center">Cancelados</th>
                <th class="text-right">Faturamento (R$)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($summary['by_professional'] as $item)
                <tr>
                    <td><strong>{{ $item['name'] }}</strong></td>
                    <td>{{ $item['specialty'] }}</td>
                    <td class="text-center">{{ $item['total'] }}</td>
                    <td class="text-center" style="color: #059669; font-weight: bold;">{{ $item['completed'] }}</td>
                    <td class="text-center" style="color: #e11d48;">{{ $item['no_show'] }}</td>
                    <td class="text-center">{{ $item['cancelled'] }}</td>
                    <td class="text-right" style="font-weight: bold;">{{ $item['billed']->format() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 15px; color: #94a3b8;">Nenhum atendimento registrado no período.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="2">TOTAL GERAL CONSOLIDADO</td>
                <td class="text-center">{{ $summary['total'] }}</td>
                <td class="text-center" style="color: #059669;">{{ $summary['completed_count'] }}</td>
                <td class="text-center" style="color: #e11d48;">{{ $summary['no_show_count'] }}</td>
                <td class="text-center">{{ $summary['cancelled_count'] }}</td>
                <td class="text-right">{{ $summary['total_billed']->format() }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Distribuição por Procedimento & Modalidade --}}
    <div style="margin-top: 15px;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 50%; vertical-align: top; border: none; padding-right: 10px;">
                    <div class="section-heading">2. Distribuição por Categoria</div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Categoria</th>
                                <th class="text-center">Qtd.</th>
                                <th class="text-right">Total Faturado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($summary['by_bookable_type'] as $type)
                                <tr>
                                    <td>{{ $type['label'] }}</td>
                                    <td class="text-center">{{ $type['count'] }} ({{ $type['percentage'] }}%)</td>
                                    <td class="text-right" style="font-weight: bold;">{{ $type['billed']->format() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
                <td style="width: 50%; vertical-align: top; border: none; padding-left: 10px;">
                    <div class="section-heading">3. Particular vs. Convênios</div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th class="text-center">Atendimentos</th>
                                <th class="text-right">Faturado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Particular</td>
                                <td class="text-center">{{ $summary['by_modality']['particular_count'] }}</td>
                                <td class="text-right" style="font-weight: bold;">{{ $summary['by_modality']['particular_billed']->format() }}</td>
                            </tr>
                            <tr>
                                <td>Convênios Credenciados</td>
                                <td class="text-center">{{ $summary['by_modality']['convenio_count'] }}</td>
                                <td class="text-right" style="font-weight: bold;">{{ $summary['by_modality']['convenio_billed']->format() }}</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
