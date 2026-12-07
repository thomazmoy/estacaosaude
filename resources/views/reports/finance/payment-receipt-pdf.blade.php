<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Recibo {{ $receipt['receipt_number'] }} — {{ $receipt['clinic_name'] }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #1e293b;
            margin: 28px;
            line-height: 1.5;
        }
        .box {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 24px;
        }
        .header {
            border-bottom: 2px solid #0284c7;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .clinic-title {
            font-size: 18px;
            font-weight: bold;
            color: #0369a1;
        }
        .unit-meta {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
        }
        .receipt-badge {
            margin-top: 10px;
            display: inline-block;
            background-color: #f1f5f9;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
            color: #0f172a;
        }
        .amount-highlight {
            background-color: #f0f9ff;
            border: 1px solid #bae6fd;
            padding: 12px 16px;
            border-radius: 6px;
            margin: 16px 0;
            font-size: 16px;
            font-weight: bold;
            color: #0369a1;
            text-align: right;
        }
        .refunded-banner {
            background-color: #fee2e2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            padding: 8px 12px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 14px;
        }
        table.details {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        table.details td {
            padding: 7px 6px;
            border-bottom: 1px solid #e2e8f0;
        }
        table.details td.label {
            width: 34%;
            font-weight: bold;
            color: #475569;
        }
        .signature {
            margin-top: 42px;
            text-align: center;
        }
        .signature-line {
            width: 260px;
            margin: 0 auto 6px auto;
            border-top: 1px solid #64748b;
        }
        .footer {
            margin-top: 26px;
            padding-top: 10px;
            border-top: 1px dashed #cbd5e1;
            font-size: 10px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="box">
        @if ($receipt['is_refunded'])
            <div class="refunded-banner">DOCUMENTO CANCELADO — PAGAMENTO ESTORNADO</div>
        @endif

        <div class="header">
            <div class="clinic-title">{{ $receipt['clinic_name'] }} — {{ $receipt['unit_name'] }}</div>
            <div class="unit-meta">
                @if ($receipt['unit_address']) {{ $receipt['unit_address'] }} @endif
                @if ($receipt['unit_phone']) • Tel: {{ $receipt['unit_phone'] }} @endif
            </div>
            <div class="receipt-badge">RECIBO DE PAGAMENTO Nº {{ $receipt['receipt_number'] }}</div>
        </div>

        <div class="amount-highlight">
            Valor Recebido: {{ $receipt['amount_formatted'] }}
        </div>

        <p>
            Declaramos, para os devidos fins de comprovação de quitação interna, que recebemos de
            <strong>{{ $receipt['patient_name'] }}</strong>
            @if ($receipt['patient_cpf_masked']) (CPF {{ $receipt['patient_cpf_masked'] }}) @endif
            a importância de <strong>{{ $receipt['amount_formatted'] }}</strong>, conforme discriminado abaixo:
        </p>

        <table class="details">
            <tr>
                <td class="label">Referência / Descrição:</td>
                <td>{{ $receipt['description'] }}</td>
            </tr>
            <tr>
                <td class="label">Título Vinculado:</td>
                <td>{{ $receipt['title_number'] }} ({{ $receipt['installment_label'] }})</td>
            </tr>
            <tr>
                <td class="label">Forma de Pagamento:</td>
                <td>{{ $receipt['payment_method'] }}</td>
            </tr>
            <tr>
                <td class="label">Data do Recebimento:</td>
                <td>{{ $receipt['payment_date'] }}</td>
            </tr>
            <tr>
                <td class="label">Atendente / Operador:</td>
                <td>{{ $receipt['received_by'] }}</td>
            </tr>
        </table>

        <div class="signature">
            <div class="signature-line"></div>
            <strong>{{ $receipt['clinic_name'] }}</strong><br>
            <span>{{ $receipt['unit_name'] }}</span>
        </div>

        <div class="footer">
            Emitido em {{ $receipt['emitted_at'] }} • Código de Autenticação Interna: <strong>{{ $receipt['verification_hash'] }}</strong><br>
            Este comprovante refere-se exclusivamente à quitação financeira e não substitui documento fiscal. Protegido conforme diretrizes da LGPD.
        </div>
    </div>
</body>
</html>
