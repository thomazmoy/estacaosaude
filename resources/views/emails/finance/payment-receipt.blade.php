<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Comprovante de Pagamento</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #1e293b; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #0369a1; margin-bottom: 8px;">{{ $receipt['clinic_name'] }}</h2>
    <p style="color: #64748b; font-size: 13px; margin-top: 0;">{{ $receipt['unit_name'] }}</p>

    <p>Olá, <strong>{{ $receipt['patient_name'] }}</strong>!</p>

    <p>
        Confirmamos o recebimento do seu pagamento no valor de
        <strong>{{ $receipt['amount_formatted'] }}</strong> em <strong>{{ $receipt['payment_date'] }}</strong>
        ({{ $receipt['payment_method'] }}).
    </p>

    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; margin: 16px 0; font-size: 14px;">
        <strong>Recibo Nº:</strong> {{ $receipt['receipt_number'] }}<br>
        <strong>Título:</strong> {{ $receipt['title_number'] }} ({{ $receipt['installment_label'] }})<br>
        <strong>Autenticação:</strong> {{ $receipt['verification_hash'] }}
    </div>

    <p style="font-size: 13px; color: #475569;">
        O comprovante completo em formato PDF encontra-se em anexo neste e-mail para sua guarda e conferência.
    </p>

    <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 24px 0;">
    <p style="font-size: 11px; color: #94a3b8;">
        Mensagem automática enviada por {{ $receipt['clinic_name'] }}. Em respeito à sua privacidade (LGPD), detalhes clínicos não são expostos por e-mail.
    </p>
</body>
</html>
