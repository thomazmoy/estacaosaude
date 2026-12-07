<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Catálogo das permissões do módulo financeiro, compartilhado entre seeder e migrations.
 */
final class FinancePermissions
{
    public const MODULE = 'Financeiro';

    /**
     * @return array<int, array{name: string, slug: string, module: string, description: string}>
     */
    public static function definitions(): array
    {
        $items = [
            ['Visualizar Cadastros Financeiros', 'finance.view', 'Permite visualizar categorias, formas de pagamento, contas de caixa e fornecedores.'],
            ['Criar Cadastros Financeiros', 'finance.create', 'Permite criar categorias, formas de pagamento, contas de caixa e fornecedores.'],
            ['Editar Cadastros Financeiros', 'finance.edit', 'Permite alterar os cadastros financeiros da unidade.'],
            ['Excluir Cadastros Financeiros', 'finance.delete', 'Permite remover cadastros financeiros sem movimentação.'],

            ['Visualizar Contas a Receber', 'receivables.view', 'Permite consultar títulos a receber e recebimentos da unidade.'],
            ['Registrar Recebimentos', 'receivables.receive', 'Permite dar baixa total ou parcial em títulos a receber.'],
            ['Aplicar Descontos', 'receivables.discount', 'Permite conceder desconto com motivo registrado.'],
            ['Estornar Recebimentos', 'receivables.refund', 'Permite estornar recebimentos e devolver sinais.'],
            ['Cancelar Títulos a Receber', 'receivables.cancel', 'Permite cancelar títulos a receber em aberto.'],

            ['Visualizar Contas a Pagar', 'payables.view', 'Permite consultar despesas e contas a pagar da unidade.'],
            ['Lançar Contas a Pagar', 'payables.create', 'Permite cadastrar despesas únicas, parceladas e recorrentes.'],
            ['Editar Contas a Pagar', 'payables.edit', 'Permite alterar despesas ainda não pagas.'],
            ['Pagar Contas', 'payables.pay', 'Permite dar baixa em contas a pagar.'],
            ['Excluir Contas a Pagar', 'payables.delete', 'Permite remover despesas sem pagamento.'],

            ['Visualizar Caixa', 'cash_register.view', 'Permite consultar sessões de caixa e extratos da unidade.'],
            ['Operar Caixa', 'cash_register.operate', 'Permite abrir o caixa, receber no balcão, fazer sangria e suprimento.'],
            ['Fechar Caixa', 'cash_register.close', 'Permite fechar o caixa com conferência de valores.'],
            ['Reabrir Caixa', 'cash_register.reopen', 'Permite reabrir um caixa já fechado.'],

            ['Visualizar Comissões e Repasses', 'commissions.view', 'Permite consultar comissões e repasses dos profissionais.'],
            ['Gerenciar Comissões e Repasses', 'commissions.manage', 'Permite definir regras, fechar e pagar repasses.'],

            ['Visualizar Relatórios Financeiros', 'finance_reports.view', 'Permite acessar o painel e os relatórios financeiros, inclusive exportações.'],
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
     * Permissões operacionais da recepção no financeiro.
     *
     * @return array<int, string>
     */
    public static function receptionSlugs(): array
    {
        return [
            'receivables.view',
            'receivables.receive',
            'cash_register.view',
            'cash_register.operate',
        ];
    }

    /**
     * Permissões do perfil Financeiro, que também precisa ver agenda e pacientes.
     *
     * @return array<int, string>
     */
    public static function financeRoleSlugs(): array
    {
        return [
            ...self::slugs(),
            'appointments.view',
            'clients.view',
            'professionals.view',
        ];
    }
}
