<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>{{ $isOverdue ? 'Aviso de Título em Aberto' : 'Lembrete de Vencimento' }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #1e293b; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #0369a1; margin-bottom: 8px;">{{ $clinicName }}</h2>
    <p style="color: #64748b; font-size: 13px; margin-top: 0;">{{ $unitName }}</p>

    <p>Olá, <strong>{{ $patientName }}</strong>!</p>

    @if ($isOverdue)
        <p>
            Identificamos em nosso sistema administrativo um título pendente de regularização referente ao seu atendimento/contrato conosco:
        </p>
    @else
        <p>
            Este é um lembrete amigável sobre o próximo vencimento do seu título junto à <strong>{{ $clinicName }}</strong>:
        </p>
    @endif

    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; margin: 16px 0; font-size: 14px;">
        <strong>Identificação do Título:</strong> {{ $titleNumber }}<br>
        <strong>Data de Vencimento:</strong> {{ $dueDate }}<br>
        <strong>Valor em Aberto:</strong> {{ $balanceFormatted }}
    </div>

    <p style="font-size: 13px; color: #475569;">
        Caso o pagamento já tenha sido realizado, por gentileza desconsidere este aviso. Para dúvidas ou orientações de pagamento, entre em contato com nossa recepção
        @if ($unitPhone) pelo telefone <strong>{{ $unitPhone }}</strong> @endif.
    </p>

    <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 24px 0;">
    <p style="font-size: 11px; color: #94a3b8;">
        Em conformidade com a LGPD e o sigilo médico (CFM), esta comunicação contém exclusivamente dados administrativos de cobrança.
    </p>
</body>
</html>
