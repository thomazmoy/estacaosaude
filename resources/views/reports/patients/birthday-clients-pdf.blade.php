<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Aniversariantes do Mês — Clínica Base</title>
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
        'title' => 'Relatório de Pacientes Aniversariantes do Mês',
        'subtitle' => 'Mês de Referência: ' . $report['month_name'],
        'unit' => $unit,
        'emittedAt' => $emittedAt,
        'emittedBy' => $emittedBy,
    ])

    {{-- KPIs Resumo --}}
    <table class="kpi-container">
        <tr>
            <td class="kpi-box" style="width: 50%;">
                <div class="kpi-label">Mês Selecionado</div>
                <div class="kpi-value">{{ $report['month_name'] }}</div>
            </td>
            <td class="kpi-box" style="width: 50%;">
                <div class="kpi-label">Total de Aniversariantes</div>
                <div class="kpi-value" style="color: #059669;">{{ $report['total_birthdays'] }} pacientes</div>
            </td>
        </tr>
    </table>

    {{-- Listagem de Aniversariantes --}}
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 80px;">Dia</th>
                <th>Paciente</th>
                <th class="text-center">Idade a Completar</th>
                <th>Telefone</th>
                <th>E-mail</th>
                <th>Bairro / Cidade</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['clients'] as $c)
                <tr>
                    <td class="text-center font-bold" style="font-weight: bold; color: #047857;">
                        {{ str_pad((string) $c['day'], 2, '0', STR_PAD_LEFT) }}/{{ str_pad((string) $report['month'], 2, '0', STR_PAD_LEFT) }}
                    </td>
                    <td><strong>{{ $c['name'] }}</strong></td>
                    <td class="text-center">{{ $c['age_turning'] }} anos</td>
                    <td>{{ $c['phone'] }}</td>
                    <td>{{ $c['email'] }}</td>
                    <td>{{ $c['neighborhood'] }} - {{ $c['city'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 15px; color: #94a3b8;">Nenhum paciente aniversariante neste mês.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="2">TOTAL DE ANIVERSARIANTES</td>
                <td colspan="4">{{ $report['total_birthdays'] }} pacientes cadastrados</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
