<?php

declare(strict_types=1);

namespace App\Filament\Pages\Reports;

use App\Filament\Pages\IncomeStatementPage;
use App\Filament\Resources\FinancialAuditLogs\FinancialAuditLogResource;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ReportsHubPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Relatórios & Indicadores';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Central de Relatórios';

    protected static ?string $title = 'Central de Relatórios & Indicadores';

    protected string $view = 'filament.pages.reports.reports-hub-page';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && (
            $user->isSuperAdmin() ||
            $user->hasPermission('reports.view') ||
            $user->hasPermission('reports.clinical.view') ||
            $user->hasPermission('reports.financial.view') ||
            $user->hasPermission('reports.patients.view') ||
            $user->hasPermission('finance_reports.view')
        );
    }

    /**
     * @return array<int, array{
     *     category: string,
     *     title: string,
     *     description: string,
     *     url: string,
     *     badge: string,
     *     badge_class: string,
     *     icon: string,
     *     can_view: bool
     * }>
     */
    public function getReportCards(): array
    {
        $user = auth()->user();
        $isSuperAdmin = $user?->isSuperAdmin() ?? false;

        $canClinical = $isSuperAdmin || ($user?->hasPermission('reports.clinical.view') ?? false);
        $canFinancial = $isSuperAdmin || ($user?->hasPermission('reports.financial.view') ?? false) || ($user?->hasPermission('finance_reports.view') ?? false);
        $canPatients = $isSuperAdmin || ($user?->hasPermission('reports.patients.view') ?? false);
        $canAudit = $isSuperAdmin || ($user?->hasPermission('reports.audit.view') ?? false);

        return [
            // Clínicos & Agenda
            [
                'category' => 'Clínica & Agenda',
                'title' => 'Atendimentos & Produtividade Médica',
                'description' => 'Volume de atendimentos por médico, especialidade, procedimentos realizados e receita gerada por profissional.',
                'url' => ClinicalAppointmentsReportPage::getUrl(),
                'badge' => 'Clínico',
                'badge_class' => 'fi-fin-badge-sky',
                'icon' => 'heroicon-o-user-group',
                'can_view' => $canClinical,
            ],
            [
                'category' => 'Clínica & Agenda',
                'title' => 'Faltas, Cancelamentos & No-Show',
                'description' => 'Taxa de comparecimento x faltas (No-Show), cancelamentos e perda financeira estimada de horários ociosos.',
                'url' => ClinicalNoShowReportPage::getUrl(),
                'badge' => 'Operacional',
                'badge_class' => 'fi-fin-badge-rose',
                'icon' => 'heroicon-o-calendar-days',
                'can_view' => $canClinical,
            ],

            // Financeiros & Controladoria
            [
                'category' => 'Financeiro & Controladoria',
                'title' => 'Aging de Inadimplência (Contas em Atraso)',
                'description' => 'Títulos a receber vencidos agrupados por faixas (1-30, 31-60, 61-90, 90+ dias) e contato nominal dos pacientes.',
                'url' => FinancialAgingReportPage::getUrl(),
                'badge' => 'Cobrança',
                'badge_class' => 'fi-fin-badge-rose',
                'icon' => 'heroicon-o-clock',
                'can_view' => $canFinancial,
            ],
            [
                'category' => 'Financeiro & Controladoria',
                'title' => 'Faturamento por Procedimento & Serviço',
                'description' => 'Receitas, descontos e faturamento líquido detalhado por consultas, exames, odontologia, combos e terapias.',
                'url' => FinancialProcedureRevenuePage::getUrl(),
                'badge' => 'Faturamento',
                'badge_class' => 'fi-fin-badge-emerald',
                'icon' => 'heroicon-o-banknotes',
                'can_view' => $canFinancial,
            ],
            [
                'category' => 'Financeiro & Controladoria',
                'title' => 'Glosas & Faturamento de Convênios',
                'description' => 'Lotes faturados por operadora, guias enviadas, valores recebidos, percentual de perda e principais motivos de glosa.',
                'url' => FinancialInsuranceGlosaReportPage::getUrl(),
                'badge' => 'Convênios',
                'badge_class' => 'fi-fin-badge-sky',
                'icon' => 'heroicon-o-document-currency-dollar',
                'can_view' => $canFinancial,
            ],
            [
                'category' => 'Financeiro & Controladoria',
                'title' => 'Comissões & Repasses a Profissionais',
                'description' => 'Extrato analítico de comissões por atendimento em regime de caixa, percentuais e status de repasse quitado/pendente.',
                'url' => FinancialCommissionReportPage::getUrl(),
                'badge' => 'Repasses',
                'badge_class' => 'fi-fin-badge-amber',
                'icon' => 'heroicon-o-receipt-percent',
                'can_view' => $canFinancial,
            ],
            [
                'category' => 'Financeiro & Controladoria',
                'title' => 'Demonstrativo do Resultado (DRE Gerencial)',
                'description' => 'Visão contábil oficial com Receita Bruta, Deduções, Receita Líquida, Custos Operacionais e Margem EBITDA.',
                'url' => IncomeStatementPage::getUrl(),
                'badge' => 'Controladoria',
                'badge_class' => 'fi-fin-badge-purple',
                'icon' => 'heroicon-o-presentation-chart-line',
                'can_view' => $canFinancial,
            ],

            // Pacientes, Retenção & Clube
            [
                'category' => 'Pacientes & Comercial',
                'title' => 'Aniversariantes do Mês & Relacionamento',
                'description' => 'Relação de pacientes que fazem aniversário no período com telefone e atalho direto para mensagem cordial via WhatsApp.',
                'url' => PatientsBirthdayReportPage::getUrl(),
                'badge' => 'Relacionamento',
                'badge_class' => 'fi-fin-badge-emerald',
                'icon' => 'heroicon-o-cake',
                'can_view' => $canPatients,
            ],
            [
                'category' => 'Pacientes & Comercial',
                'title' => 'Cartão Clube & Receita Recorrente (MRR)',
                'description' => 'Assinaturas ativas, novas adesões, cancelamentos (churn), mensalidades inadimplentes e projeção de receita recorrente mensal.',
                'url' => BenefitCardMRRReportPage::getUrl(),
                'badge' => 'Clube de Benefícios',
                'badge_class' => 'fi-fin-badge-purple',
                'icon' => 'heroicon-o-credit-card',
                'can_view' => $canPatients,
            ],

            // Auditoria & Compliance
            [
                'category' => 'Auditoria & Compliance LGPD',
                'title' => 'Trilha de Auditoria de Operações Sensíveis',
                'description' => 'Histórico imutável de estornos de pagamentos, reaberturas de caixa, cancelamentos e concessão de descontos com hash de IP.',
                'url' => FinancialAuditLogResource::getUrl(),
                'badge' => 'Auditoria',
                'badge_class' => 'fi-fin-badge-gray',
                'icon' => 'heroicon-o-shield-check',
                'can_view' => $canAudit,
            ],
        ];
    }
}
