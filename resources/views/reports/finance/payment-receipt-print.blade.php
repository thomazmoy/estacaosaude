<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Recibo {{ $receipt['receipt_number'] }} — {{ $receipt['clinic_name'] }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            margin: 0;
            padding: 24px;
        }
        .toolbar {
            max-width: 720px;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        .btn-primary { background: #0284c7; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #1e293b; }
        .sheet {
            max-width: 720px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0284c7;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .clinic-name { font-size: 20px; font-weight: 700; color: #0369a1; }
        .meta { font-size: 12px; color: #64748b; margin-top: 4px; }
        .amount-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 10px 16px;
            text-align: right;
        }
        .amount-box .lbl { font-size: 11px; color: #0369a1; text-transform: uppercase; font-weight: 600; }
        .amount-box .val { font-size: 20px; font-weight: 800; color: #0c4a6e; }
        .refunded-alert {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            padding: 10px;
            border-radius: 8px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 16px;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 13px; }
        td { padding: 9px 8px; border-bottom: 1px solid #e2e8f0; }
        td.k { width: 35%; font-weight: 600; color: #475569; }
        .signature { margin-top: 48px; text-align: center; font-size: 13px; }
        .signature-line { width: 260px; margin: 0 auto 6px auto; border-top: 1px solid #64748b; }
        .footer {
            margin-top: 28px;
            padding-top: 12px;
            border-top: 1px dashed #cbd5e1;
            font-size: 11px;
            color: #64748b;
            text-align: center;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { box-shadow: none; border: 1px solid #94a3b8; border-radius: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('finance.payments.receipt.pdf', $payment) }}" class="btn btn-secondary">Baixar PDF</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Imprimir Recibo</button>
    </div>

    <div class="sheet">
        @if ($receipt['is_refunded'])
            <div class="refunded-alert">PAGAMENTO ESTORNADO — RECIBO SEM VALIDADE DE QUITAÇÃO</div>
        @endif

        <div class="header">
            <div>
                <div class="clinic-name">{{ $receipt['clinic_name'] }}</div>
                <div class="meta"><strong>{{ $receipt['unit_name'] }}</strong></div>
                @if ($receipt['unit_address'])
                    <div class="meta">{{ $receipt['unit_address'] }}</div>
                @endif
                @if ($receipt['unit_phone'])
                    <div class="meta">Telefone: {{ $receipt['unit_phone'] }}</div>
                @endif
                <div class="meta" style="margin-top: 8px; color: #0f172a;">
                    <strong>Recibo Nº {{ $receipt['receipt_number'] }}</strong>
                </div>
            </div>
            <div class="amount-box">
                <div class="lbl">Valor Recebido</div>
                <div class="val">{{ $receipt['amount_formatted'] }}</div>
            </div>
        </div>

        <p style="font-size: 14px; line-height: 1.6;">
            Recebemos de <strong>{{ $receipt['patient_name'] }}</strong>
            @if ($receipt['patient_cpf_masked']) (CPF {{ $receipt['patient_cpf_masked'] }}) @endif
            a quantia de <strong>{{ $receipt['amount_formatted'] }}</strong>, referente ao lançamento abaixo discriminado:
        </p>

        <table>
            <tr>
                <td class="k">Descrição:</td>
                <td>{{ $receipt['description'] }}</td>
            </tr>
            <tr>
                <td class="k">Título / Condição:</td>
                <td>{{ $receipt['title_number'] }} — {{ $receipt['installment_label'] }}</td>
            </tr>
            <tr>
                <td class="k">Forma de Pagamento:</td>
                <td>{{ $receipt['payment_method'] }}</td>
            </tr>
            <tr>
                <td class="k">Data do Pagamento:</td>
                <td>{{ $receipt['payment_date'] }}</td>
            </tr>
            <tr>
                <td class="k">Recebido por:</td>
                <td>{{ $receipt['received_by'] }}</td>
            </tr>
        </table>

        <div class="signature">
            <div class="signature-line"></div>
            <strong>{{ $receipt['clinic_name'] }} — {{ $receipt['unit_name'] }}</strong>
        </div>

        <div class="footer">
            Emitido em {{ $receipt['emitted_at'] }} • Autenticação: <strong>{{ $receipt['verification_hash'] }}</strong><br>
            Documento interno de quitação financeira • Dados tratados em conformidade com a LGPD (Lei nº 13.709/2018).
        </div>
    </div>
</body>
</html>
