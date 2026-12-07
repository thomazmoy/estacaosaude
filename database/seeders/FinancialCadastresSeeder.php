<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CashAccountType;
use App\Enums\PaymentMethodType;
use App\Enums\TransactionType;
use App\Models\CashAccount;
use App\Models\ClinicUnit;
use App\Models\CostCenter;
use App\Models\FinancialCategory;
use App\Models\PaymentMethod;
use App\Support\Money;
use Illuminate\Database\Seeder;

class FinancialCadastresSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categorias Financeiras - Receitas
        $incomes = [
            ['name' => 'Consultas Médicas', 'order' => 1, 'description' => 'Receitas provenientes de consultas médicas presenciais e telemedicina.'],
            ['name' => 'Exames e Diagnósticos', 'order' => 2, 'description' => 'Exames laboratoriais, ultrassonografias e diagnósticos por imagem.'],
            ['name' => 'Combos e Check-ups', 'order' => 3, 'description' => 'Pacotes preventivos e check-ups completos.'],
            ['name' => 'Odontologia e Terapias', 'order' => 4, 'description' => 'Procedimentos odontológicos, psicologia, fisioterapia e nutrição.'],
            ['name' => 'Mensalidades do Cartão de Benefícios', 'order' => 5, 'description' => 'Planos mensais e anuais do clube de benefícios.'],
            ['name' => 'Outras Receitas', 'order' => 6, 'description' => 'Rendimentos, taxas de sinal retidas e outras entradas extraordinárias.'],
        ];

        foreach ($incomes as $income) {
            FinancialCategory::firstOrCreate(
                ['name' => $income['name'], 'type' => TransactionType::Income],
                [
                    'type' => TransactionType::Income,
                    'order' => $income['order'],
                    'is_active' => true,
                    'description' => $income['description'],
                ]
            );
        }

        // Categorias Financeiras - Despesas
        $expenses = [
            ['name' => 'Repasses e Comissões a Médicos', 'order' => 10, 'description' => 'Repasse de honorários e comissões de atendimento aos profissionais.'],
            ['name' => 'Salários e Encargos da Equipe', 'order' => 11, 'description' => 'Folha de pagamento da recepção, enfermagem e administrativo.'],
            ['name' => 'Materiais Médicos e Insumos', 'order' => 12, 'description' => 'Medicamentos, descartáveis, luvas, seringas e insumos clínicos.'],
            ['name' => 'Aluguel, Condomínio e IPTU', 'order' => 13, 'description' => 'Custos de ocupação dos imóveis das unidades físicas.'],
            ['name' => 'Água, Luz e Telefonia/Internet', 'order' => 14, 'description' => 'Utilidades básicas de funcionamento.'],
            ['name' => 'Sistemas e Tecnologia', 'order' => 15, 'description' => 'Licenças de software, servidores, prontuário e hospedagem.'],
            ['name' => 'Marketing e Publicidade', 'order' => 16, 'description' => 'Campanhas, tráfego pago, material gráfico e comunicação.'],
            ['name' => 'Tarifas Bancárias e Taxas de Cartão', 'order' => 17, 'description' => 'Descontos de antecipação e taxas de maquininhas.'],
            ['name' => 'Impostos e Tributos', 'order' => 18, 'description' => 'Simples Nacional, ISS, taxas municipais e conselhos.'],
            ['name' => 'Manutenção e Limpeza', 'order' => 19, 'description' => 'Conservação predial, descarte de lixo hospitalar e higienização.'],
        ];

        foreach ($expenses as $expense) {
            FinancialCategory::firstOrCreate(
                ['name' => $expense['name'], 'type' => TransactionType::Expense],
                [
                    'type' => TransactionType::Expense,
                    'order' => $expense['order'],
                    'is_active' => true,
                    'description' => $expense['description'],
                ]
            );
        }

        // 2. Formas de Pagamento
        $methods = [
            ['name' => 'Dinheiro (Espécie)', 'type' => PaymentMethodType::Cash, 'fee' => 0.0, 'days' => 0, 'order' => 1],
            ['name' => 'PIX', 'type' => PaymentMethodType::Pix, 'fee' => 0.0, 'days' => 0, 'order' => 2],
            ['name' => 'Cartão de Débito', 'type' => PaymentMethodType::DebitCard, 'fee' => 1.49, 'days' => 1, 'order' => 3],
            ['name' => 'Cartão de Crédito à Vista', 'type' => PaymentMethodType::CreditCard, 'fee' => 2.79, 'days' => 30, 'order' => 4],
            ['name' => 'Cartão de Crédito Parcelado (2x a 6x)', 'type' => PaymentMethodType::CreditCard, 'fee' => 3.99, 'days' => 30, 'order' => 5],
            ['name' => 'Boleto Bancário', 'type' => PaymentMethodType::BankSlip, 'fee' => 2.50, 'days' => 2, 'order' => 6],
            ['name' => 'Faturamento de Convênio', 'type' => PaymentMethodType::Convenio, 'fee' => 0.0, 'days' => 30, 'order' => 7],
        ];

        foreach ($methods as $method) {
            PaymentMethod::firstOrCreate(
                ['name' => $method['name']],
                [
                    'type' => $method['type'],
                    'fee_percentage' => $method['fee'],
                    'compensation_days' => $method['days'],
                    'order' => $method['order'],
                    'is_active' => true,
                ]
            );
        }

        // 3. Contas de Caixa para cada unidade física existente
        $units = ClinicUnit::all();
        foreach ($units as $unit) {
            CashAccount::firstOrCreate(
                ['clinic_unit_id' => $unit->id, 'type' => CashAccountType::CashDrawer],
                [
                    'name' => "Caixa Balcão - {$unit->name}",
                    'type' => CashAccountType::CashDrawer,
                    'initial_balance_cents' => Money::zero(),
                    'current_balance_cents' => Money::zero(),
                    'is_active' => true,
                    'notes' => 'Caixa físico da recepção para recebimentos diários em dinheiro.',
                ]
            );

            CashAccount::firstOrCreate(
                ['clinic_unit_id' => $unit->id, 'type' => CashAccountType::BankAccount],
                [
                    'name' => "Conta Bancária Principal - {$unit->name}",
                    'type' => CashAccountType::BankAccount,
                    'initial_balance_cents' => Money::zero(),
                    'current_balance_cents' => Money::zero(),
                    'bank_name' => 'Banco Principal',
                    'is_active' => true,
                    'notes' => 'Conta bancária institucional da unidade.',
                ]
            );
        }

        // 4. Centros de Custo Corporativos e Operacionais
        $headquartersId = ClinicUnit::where('is_headquarters', true)->value('id') ?? ClinicUnit::value('id');

        $costCenters = [
            ['name' => 'Recepção e Atendimento', 'code' => 'CC-REC', 'unit_id' => $headquartersId],
            ['name' => 'Corpo Clínico e Consultórios', 'code' => 'CC-MED', 'unit_id' => $headquartersId],
            ['name' => 'Administrativo e Diretoria', 'code' => 'CC-ADM', 'unit_id' => null],
            ['name' => 'Laboratório e Exames', 'code' => 'CC-LAB', 'unit_id' => $headquartersId],
        ];

        foreach ($costCenters as $center) {
            CostCenter::firstOrCreate(
                ['name' => $center['name']],
                [
                    'code' => $center['code'],
                    'clinic_unit_id' => $center['unit_id'],
                    'is_active' => true,
                ]
            );
        }
    }
}
