<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Catálogo das permissões do módulo de relatórios, compartilhado entre seeder e migrations.
 */
final class ReportPermissions
{
    public const MODULE = 'Relatórios & Indicadores';

    /**
     * @return array<int, array{name: string, slug: string, module: string, description: string}>
     */
    public static function definitions(): array
    {
        $items = [
            ['Acessar Central de Relatórios', 'reports.view', 'Permite visualizar o hub da Central de Relatórios e acessar os painéis analíticos autorizados.'],
            ['Visualizar Relatórios Clínicos & Agenda', 'reports.clinical.view', 'Permite consultar relatórios de atendimentos, faltas (no-show), ocupação de agenda e produtividade.'],
            ['Visualizar Relatórios Financeiros & Faturamento', 'reports.financial.view', 'Permite consultar aging de inadimplência, faturamento por procedimento, glosas de convênios e comissões.'],
            ['Visualizar Relatórios de Pacientes & Clube', 'reports.patients.view', 'Permite consultar aniversariantes do mês, novos pacientes, retenção e métricas do Cartão Clube.'],
            ['Visualizar Relatórios de Auditoria & Segurança', 'reports.audit.view', 'Permite consultar a trilha de auditoria de operações sensíveis e conformidade LGPD.'],
            ['Exportar Relatórios em PDF e Excel', 'reports.export', 'Permite baixar e exportar relatórios nos formatos PDF e Excel/CSV.'],
        ];

        return array_map(
            fn (array $item): array => [
                'name' => $item[0],
                'slug' => $item[1],
                'module' => self::MODULE,
                'description' => $item[2],
            ],
            $items
        );
    }

    /**
     * @return array<int, string>
     */
    public static function slugs(): array
    {
        return array_column(self::definitions(), 'slug');
    }

    /**
     * Permissões do perfil Recepção em relatórios.
     *
     * @return array<int, string>
     */
    public static function receptionSlugs(): array
    {
        return [
            'reports.view',
            'reports.clinical.view',
            'reports.patients.view',
            'reports.export',
        ];
    }

    /**
     * Permissões do perfil Médico em relatórios.
     *
     * @return array<int, string>
     */
    public static function doctorSlugs(): array
    {
        return [
            'reports.view',
            'reports.clinical.view',
        ];
    }

    /**
     * Permissões do perfil Financeiro em relatórios.
     *
     * @return array<int, string>
     */
    public static function financeRoleSlugs(): array
    {
        return [
            'reports.view',
            'reports.financial.view',
            'reports.clinical.view',
            'reports.patients.view',
            'reports.export',
        ];
    }
}
