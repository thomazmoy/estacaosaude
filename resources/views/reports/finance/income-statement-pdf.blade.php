<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>DRE Gerencial — Clínica Base</title>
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
            margin-top: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: bold;
            text-align: left;
            padding: 6px 8px;
            border-bottom: 1px solid #cbd5e1;
        }
        td {
            padding: 5px 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .group-header {
            background-color: #f8fafc;
            font-weight: bold;
            color: #0f172a;
        }
        .subtotal-row {
            background-color: #f1f5f9;
            font-weight: bold;
            border-top: 1px solid #94a3b8;
            border-bottom: 1px solid #94a3b8;
        }
        .net-revenue-row {
            background-color: #e0f2fe;
            font-weight: bold;
            font-size: 12px;
            color: #0369a1;
            border-top: 2px solid #0284c7;
            border-bottom: 2px solid #0284c7;
        }
        .result-row-positive {
            background-color: #dcfce7;
            font-weight: bold;
            font-size: 13px;
            color: #15803d;
            border-top: 2px solid #16a34a;
            border-bottom: 2px solid #16a34a;
        }
        .result-row-negative {
            background-color: #fee2e2;
            font-weight: bold;
            font-size: 13px;
            color: #b91c1c;
            border-top: 2px solid #dc2626;
            border-bottom: 2px solid #dc2626;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            border-top: 1px solid #cbd5e1;
            padding-top: 8px;
            font-size: 9px;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>
<body>
    @php
        $siteSetting = \App\Models\SiteSetting::current();
        $logoBase64 = $siteSetting->getLogoBase64();
    @endphp
    <div class="header">
        @if($logoBase64)
            <div style="margin-bottom: 6px;">
                <img src="{{ $logoBase64 }}" alt="{{ $siteSetting->clinic_name ?? 'Clínica Base' }}" style="max-height: 48px; max-width: 200px; object-fit: contain;">
            </div>
        @else
            <div class="clinic-name">{{ $siteSetting->clinic_name ?? 'Clínica Base' }}</div>
        @endif
        <div class="report-title">Demonstrativo do Resultado do Exercício (DRE Gerencial)</div>
        <div class="meta-info">
            <strong>Período:</strong> {{ $startDate->format('d/m/Y') }} a {{ $endDate->format('d/m/Y') }} |
            <strong>Unidade:</strong> {{ $unit ? $unit->name : 'Todas as Unidades (Consolidado)' }} |
            <strong>Emitido em:</strong> {{ $emittedAt->format('d/m/Y H:i') }} por {{ $emittedBy->name ?? 'Sistema' }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Estrutura DRE</th>
                <th class="text-right" style="width: 140px;">Valor (R$)</th>
                <th class="text-right" style="width: 90px;">% Margem</th>
            </tr>
        </thead>
        <tbody>
            <!-- 1. Receita Operacional Bruta -->
            <tr class="group-header">
                <td colspan="3">1. RECEITA OPERACIONAL BRUTA</td>
            </tr>
            @foreach ($dre['gross_revenues'] as $category => $amount)
                <tr>
                    <td style="padding-left: 20px;">(+) {{ $category }}</td>
                    <td class="text-right">{{ $amount->format() }}</td>
                    <td class="text-right">
                        @if ($dre['total_gross_revenue']->isPositive())
                            {{ number_format(($amount->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.') }}%
                        @else
                            0,0%
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr class="subtotal-row">
                <td>(=) TOTAL DA RECEITA OPERACIONAL BRUTA</td>
                <td class="text-right">{{ $dre['total_gross_revenue']->format() }}</td>
                <td class="text-right">100,0%</td>
            </tr>

            <!-- 2. Deduções -->
            <tr class="group-header">
                <td colspan="3">2. DEDUÇÕES DA RECEITA BRUTA</td>
            </tr>
            @foreach ($dre['deductions'] as $label => $amount)
                <tr>
                    <td style="padding-left: 20px;">(-) {{ $label }}</td>
                    <td class="text-right">{{ $amount->format() }}</td>
                    <td class="text-right">
                        @if ($dre['total_gross_revenue']->isPositive())
                            {{ number_format(($amount->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.') }}%
                        @else
                            0,0%
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr class="subtotal-row">
                <td>(=) TOTAL DE DEDUÇÕES</td>
                <td class="text-right">{{ $dre['total_deductions']->format() }}</td>
                <td class="text-right"></td>
            </tr>

            <!-- 3. Receita Líquida -->
            <tr class="net-revenue-row">
                <td>3. (=) RECEITA OPERACIONAL LÍQUIDA</td>
                <td class="text-right">{{ $dre['net_revenue']->format() }}</td>
                <td class="text-right">
                    @if ($dre['total_gross_revenue']->isPositive())
                        {{ number_format(($dre['net_revenue']->cents / $dre['total_gross_revenue']->cents) * 100, 1, ',', '.') }}%
                    @else
                        0,0%
                    @endif
                </td>
            </tr>

            <!-- 4. Custos e Despesas Operacionais -->
            <tr class="group-header">
                <td colspan="3">4. CUSTOS E DESPESAS OPERACIONAIS</td>
            </tr>
            @foreach ($dre['operating_expenses'] as $category => $amount)
                <tr>
                    <td style="padding-left: 20px;">(-) {{ $category }}</td>
                    <td class="text-right">{{ $amount->format() }}</td>
                    <td class="text-right">
                        @if ($dre['net_revenue']->isPositive())
                            {{ number_format(($amount->cents / $dre['net_revenue']->cents) * 100, 1, ',', '.') }}%
                        @else
                            0,0%
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr class="subtotal-row">
                <td>(=) TOTAL DE DESPESAS OPERACIONAIS</td>
                <td class="text-right">{{ $dre['total_expenses']->format() }}</td>
                <td class="text-right"></td>
            </tr>

            <!-- 5. Resultado Líquido -->
            @php $isProfit = $dre['operating_result']->cents >= 0; @endphp
            <tr class="{{ $isProfit ? 'result-row-positive' : 'result-row-negative' }}">
                <td>5. (=) RESULTADO OPERACIONAL LÍQUIDO ({{ $isProfit ? 'LUCRO' : 'PREJUÍZO' }})</td>
                <td class="text-right">{{ $dre['operating_result']->format() }}</td>
                <td class="text-right">{{ number_format($dre['operating_margin'], 1, ',', '.') }}%</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Relatório financeiro confidencial gerado pelo sistema Clínica Base. Documento emitido para controle gerencial interno.
    </div>
</body>
</html>
