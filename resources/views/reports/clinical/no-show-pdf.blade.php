<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Faltas & No-Show — Clínica Base</title>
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
            background-color: #fff1f2;
            color: #9f1239;
            font-weight: bold;
            text-align: left;
            padding: 6px 8px;
            border-bottom: 1px solid #fecdd3;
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
        'title' => 'Relatório de Faltas, Cancelamentos & No-Show',
        'subtitle' => 'Análise de não comparecimento de pacientes e impacto financeiro estimado',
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
                <div class="kpi-value">{{ $report['total_scheduled'] }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Comparecimento</div>
                <div class="kpi-value" style="color: #059669;">{{ $report['completed_rate'] }}%</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Taxa de No-Show</div>
                <div class="kpi-value" style="color: #e11d48;">{{ $report['no_show_rate'] }}%</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Total de Faltas</div>
                <div class="kpi-value" style="color: #e11d48;">{{ $report['no_show_count'] }}</div>
            </td>
            <td class="kpi-box" style="width: 20%;">
                <div class="kpi-label">Perda Estimada</div>
                <div class="kpi-value" style="color: #e11d48;">{{ $report['lost_revenue']->format() }}</div>
            </td>
        </tr>
    </table>

    {{-- Detalhamento das Faltas --}}
    <div style="font-size: 12px; font-weight: bold; margin-top: 15px; margin-bottom: 5px; color: #be123c;">
        Relação Nominal de Pacientes com Registro de Falta (No-Show)
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Data / Horário</th>
                <th>Paciente</th>
                <th>Telefone</th>
                <th>Profissional</th>
                <th>Procedimento</th>
                <th>Tipo</th>
                <th class="text-right">Valor Estimado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['no_shows'] as $apt)
                <tr>
                    <td><strong>{{ $apt->starts_at ? $apt->starts_at->format('d/m/Y H:i') : '--:--' }}</strong></td>
                    <td>{{ $apt->patient_name }}</td>
                    <td>{{ $apt->patient_phone ?: 'Sem telefone' }}</td>
                    <td>{{ $apt->professional_name ?? ($apt->professional?->teamMember?->name ?? '—') }}</td>
                    <td>{{ $apt->bookable_title ?? $apt->bookable_type }}</td>
                    <td>{{ $apt->convenio ? $apt->convenio->name : 'Particular' }}</td>
                    <td class="text-right" style="font-weight: bold; color: #be123c;">
                        {{ $apt->final_price_cents ? $apt->final_price_cents->format() : 'R$ 0,00' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 15px; color: #94a3b8;">
                        Nenhuma falta (no-show) registrada para o período e filtros selecionados.
                    </td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="6">TOTAL DE IMPACTO ESTIMADO EM FALTAS</td>
                <td class="text-right">{{ $report['lost_revenue']->format() }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
