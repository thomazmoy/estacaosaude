<?php

use App\Models\Professional;
use App\Services\Finance\BenefitCardSubscriptionService;
use App\Services\Finance\BillingNotificationService;
use App\Services\Finance\DepositService;
use App\Services\Finance\PayableService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('professionals:deactivate-expired', function () {
    $count = Professional::deactivateExpiredOnlineBookings();
    $this->info("{$count} atendimento(s) expirado(s) tiveram o agendamento online desativado.");
})->purpose('Desativa o switch de agendamento online para atendimentos cuja data/hora final de disponibilidade já passou');

Schedule::command('professionals:deactivate-expired')->everyFiveMinutes();

Artisan::command('finance:expire-deposits', function () {
    $count = app(DepositService::class)->expireUnpaidDeposits();
    $this->info("{$count} agendamento(s) com sinal pendente expirado foram cancelados.");
})->purpose('Cancela agendamentos particulares cujo prazo de pagamento do sinal expirou');

Schedule::command('finance:expire-deposits')->everyFiveMinutes();

Artisan::command('finance:generate-recurrent-payables', function () {
    $count = app(PayableService::class)->generateRecurrences();
    $this->info("{$count} conta(s) a pagar recorrente(s) gerada(s) com sucesso.");
})->purpose('Gera automaticamente os títulos recorrentes de contas a pagar');

Schedule::command('finance:generate-recurrent-payables')->dailyAt('01:00');

Artisan::command('finance:process-subscriptions {--grace-days=15}', function () {
    $graceDays = (int) $this->option('grace-days');
    $service = app(BenefitCardSubscriptionService::class);

    $generated = $service->generateMonthlyReceivables();
    $suspended = $service->checkDelinquencyAndSuspend($graceDays);

    $this->info("{$generated} mensalidade(s) gerada(s). {$suspended} assinatura(s) suspensa(s) por inadimplência.");
})->purpose('Gera mensalidades recorrentes do Cartão de Benefícios e monitora inadimplência');

Schedule::command('finance:process-subscriptions')->dailyAt('02:00');

Artisan::command('finance:send-billing-reminders', function () {
    $count = app(BillingNotificationService::class)->dispatchScheduledReminders();
    $this->info("{$count} lembrete(s) de cobrança/vencimento enfileirado(s) com sucesso.");
})->purpose('Enfileira lembretes automáticos por e-mail para títulos a vencer (D-1) ou em atraso (D+3)');

Schedule::command('finance:send-billing-reminders')->dailyAt('08:30');
