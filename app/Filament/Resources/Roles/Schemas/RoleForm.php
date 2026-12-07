<?php

declare(strict_types=1);

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Permission;
use App\Models\Role;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação do Perfil')
                    ->description('Defina o nome de identificação e as atribuições deste perfil de acesso.')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nome do Perfil')
                                ->placeholder('Ex: Recepcionista')
                                ->required()
                                ->maxLength(255)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (string $operation, $state, callable $set): void {
                                    if ($operation === 'create') {
                                        $set('slug', Str::slug((string) $state));
                                    }
                                }),
                            TextInput::make('slug')
                                ->label('Identificador Interno (Slug)')
                                ->placeholder('Ex: recepcionista')
                                ->required()
                                ->maxLength(255)
                                ->unique(Role::class, 'slug', ignoreRecord: true)
                                ->disabled(fn (?Role $record): bool => (bool) $record?->is_system)
                                ->dehydrated(),
                        ]),
                        Textarea::make('description')
                            ->label('Descrição Operacional')
                            ->placeholder('Descreva as atribuições deste perfil na clínica.')
                            ->rows(2)
                            ->maxLength(500),
                        Checkbox::make('is_system')
                            ->label('Perfil Protegido do Sistema')
                            ->helperText('Perfis de sistema não podem ser excluídos da aplicação.')
                            ->default(false),
                    ]),

                ...static::getModuleSections(),
            ]);
    }

    /**
     * @return array<Section>
     */
    protected static function getModuleSections(): array
    {
        $structure = static::getPermissionsStructure();
        $allPermissions = Permission::all()->keyBy('slug');
        $sections = [];

        foreach ($structure as $moduleName => $config) {
            $featureCards = [];

            foreach ($config['features'] as $feature) {
                $checkboxes = [];
                $actionCount = count($feature['permissions']);

                foreach ($feature['permissions'] as $slug => $label) {
                    $key = 'perm_'.str_replace('.', '__', $slug);
                    $perm = $allPermissions->get($slug);

                    $checkbox = Checkbox::make($key)
                        ->label($label)
                        ->default(false);

                    if ($perm?->description) {
                        $checkbox->extraAttributes(['title' => $perm->description]);
                    }

                    $checkboxes[] = $checkbox;
                }

                $featureCards[] = Fieldset::make($feature['title'])
                    ->columnSpanFull()
                    ->schema([
                        Grid::make([
                            'default' => 2,
                            'md' => 4,
                        ])->schema($checkboxes),
                    ]);
            }

            $sections[] = Section::make($moduleName)
                ->icon($config['icon'])
                ->description($config['description'])
                ->collapsible()
                ->columnSpanFull()
                ->schema($featureCards);
        }

        return $sections;
    }

    /**
     * @return array<string, array{icon: Heroicon, description: string, features: array<int, array{title: string, permissions: array<string, string>}>}>
     */
    public static function getPermissionsStructure(): array
    {
        return [
            'Agenda & Atendimentos' => [
                'icon' => Heroicon::OutlinedCalendarDays,
                'description' => 'Agendamentos de consultas, cadastro de pacientes, escala de horários dos profissionais e bloqueios da grade.',
                'features' => [
                    [
                        'title' => 'Agendamentos da Clínica (Pré-Agendamentos e Marcações)',
                        'permissions' => [
                            'appointments.view' => 'Visualizar',
                            'appointments.create' => 'Criar',
                            'appointments.edit' => 'Editar',
                            'appointments.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Pacientes / Clientes',
                        'permissions' => [
                            'clients.view' => 'Visualizar',
                            'clients.create' => 'Criar',
                            'clients.edit' => 'Editar',
                            'clients.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Profissionais e Horários da Agenda',
                        'permissions' => [
                            'professionals.view' => 'Visualizar',
                            'professionals.create' => 'Criar',
                            'professionals.edit' => 'Editar',
                            'professionals.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Exceções e Bloqueios da Grade',
                        'permissions' => [
                            'schedule.view' => 'Visualizar',
                            'schedule.create' => 'Criar',
                            'schedule.edit' => 'Editar',
                            'schedule.delete' => 'Excluir',
                        ],
                    ],
                ],
            ],

            'Equipe Médica & Corpo Clínico' => [
                'icon' => Heroicon::OutlinedUserGroup,
                'description' => 'Cadastro de médicos, especialistas de saúde e registros profissionais CRM/CRO.',
                'features' => [
                    [
                        'title' => 'Membros da Equipe / Médicos',
                        'permissions' => [
                            'team.view' => 'Visualizar',
                            'team.create' => 'Criar',
                            'team.edit' => 'Editar',
                            'team.delete' => 'Excluir',
                        ],
                    ],
                ],
            ],

            'Serviços & Procedimentos' => [
                'icon' => Heroicon::OutlinedHeart,
                'description' => 'Catálogo de consultas, especialidades médicas, exames laboratoriais/imagem, combos, terapias e odontologia.',
                'features' => [
                    [
                        'title' => 'Consultas Médicas',
                        'permissions' => [
                            'consultations.view' => 'Visualizar',
                            'consultations.create' => 'Criar',
                            'consultations.edit' => 'Editar',
                            'consultations.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Áreas / Especialidades',
                        'permissions' => [
                            'medical_specialties.view' => 'Visualizar',
                            'medical_specialties.create' => 'Criar',
                            'medical_specialties.edit' => 'Editar',
                            'medical_specialties.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Exames Médicos & Laboratoriais',
                        'permissions' => [
                            'exams.view' => 'Visualizar',
                            'exams.create' => 'Criar',
                            'exams.edit' => 'Editar',
                            'exams.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Combos e Check-ups Preventivos',
                        'permissions' => [
                            'combos.view' => 'Visualizar',
                            'combos.create' => 'Criar',
                            'combos.edit' => 'Editar',
                            'combos.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Terapias Especializadas',
                        'permissions' => [
                            'therapies.view' => 'Visualizar',
                            'therapies.create' => 'Criar',
                            'therapies.edit' => 'Editar',
                            'therapies.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Odontologia',
                        'permissions' => [
                            'dentistry.view' => 'Visualizar',
                            'dentistry.create' => 'Criar',
                            'dentistry.edit' => 'Editar',
                            'dentistry.delete' => 'Excluir',
                        ],
                    ],
                ],
            ],

            'Conteúdo Institucional & Blog' => [
                'icon' => Heroicon::OutlinedDocumentText,
                'description' => 'Páginas institucionais, termos legais (LGPD) e matérias do blog da clínica.',
                'features' => [
                    [
                        'title' => 'Páginas Institucionais (10 Páginas)',
                        'permissions' => [
                            'pages.view' => 'Visualizar',
                            'pages.edit' => 'Editar',
                        ],
                    ],
                    [
                        'title' => 'Páginas Legais / Termos de Uso & LGPD',
                        'permissions' => [
                            'legal_pages.view' => 'Visualizar',
                            'legal_pages.create' => 'Criar',
                            'legal_pages.edit' => 'Editar',
                            'legal_pages.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Artigos e Matérias do Blog',
                        'permissions' => [
                            'blog.view' => 'Visualizar',
                            'blog.create' => 'Criar',
                            'blog.edit' => 'Editar',
                            'blog.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Unidades da Clínica',
                        'permissions' => [
                            'units.view' => 'Visualizar',
                            'units.create' => 'Criar',
                            'units.edit' => 'Editar',
                            'units.delete' => 'Excluir',
                        ],
                    ],
                ],
            ],

            'Marketing & Mídia' => [
                'icon' => Heroicon::OutlinedMegaphone,
                'description' => 'Banners da home, depoimentos, convênios/parceiros e menus do site.',
                'features' => [
                    [
                        'title' => 'Banners da Página Inicial',
                        'permissions' => [
                            'banners.view' => 'Visualizar',
                            'banners.create' => 'Criar',
                            'banners.edit' => 'Editar',
                            'banners.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Depoimentos de Pacientes',
                        'permissions' => [
                            'testimonials.view' => 'Visualizar',
                            'testimonials.create' => 'Criar',
                            'testimonials.edit' => 'Editar',
                            'testimonials.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Convênios',
                        'permissions' => [
                            'convenios.view' => 'Visualizar',
                            'convenios.create' => 'Criar',
                            'convenios.edit' => 'Editar',
                            'convenios.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Menus de Navegação do Site',
                        'permissions' => [
                            'menus.view' => 'Visualizar',
                            'menus.edit' => 'Editar',
                        ],
                    ],
                ],
            ],

            'Comercial, Leads & Mensagens' => [
                'icon' => Heroicon::OutlinedIdentification,
                'description' => 'Clube do cartão de benefícios, captação de leads e mensagens recebidas.',
                'features' => [
                    [
                        'title' => 'Planos do Cartão de Benefícios',
                        'permissions' => [
                            'benefits.view' => 'Visualizar',
                            'benefits.create' => 'Criar',
                            'benefits.edit' => 'Editar',
                            'benefits.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Interessados no Cartão (Leads)',
                        'permissions' => [
                            'leads.view' => 'Visualizar',
                            'leads.edit' => 'Editar Status',
                            'leads.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Mensagens de Contato do Site',
                        'permissions' => [
                            'contact_messages.view' => 'Visualizar',
                            'contact_messages.edit' => 'Editar / Anotar',
                            'contact_messages.delete' => 'Excluir',
                        ],
                    ],
                ],
            ],

            'Financeiro' => [
                'icon' => Heroicon::OutlinedBanknotes,
                'description' => 'Cadastros financeiros, contas a receber/pagar, caixa da recepção, convênios, comissões e demonstrativos.',
                'features' => [
                    [
                        'title' => 'Cadastros Financeiros (Categorias, Formas de Pagamento, Contas, Centros de Custo, Fornecedores e Preços por Convênio)',
                        'permissions' => [
                            'finance.view' => 'Visualizar',
                            'finance.create' => 'Criar',
                            'finance.edit' => 'Editar',
                            'finance.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Contas a Receber, Recebimentos, Assinaturas do Clube & Lotes de Convênios',
                        'permissions' => [
                            'receivables.view' => 'Visualizar',
                            'receivables.receive' => 'Receber / Baixar',
                            'receivables.discount' => 'Aplicar Desconto',
                            'receivables.refund' => 'Estornar',
                            'receivables.cancel' => 'Cancelar Título',
                        ],
                    ],
                    [
                        'title' => 'Contas a Pagar & Despesas',
                        'permissions' => [
                            'payables.view' => 'Visualizar',
                            'payables.create' => 'Lançar / Criar',
                            'payables.edit' => 'Editar',
                            'payables.pay' => 'Pagar / Baixar',
                            'payables.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Caixa da Recepção & Sessões de Caixa',
                        'permissions' => [
                            'cash_register.view' => 'Visualizar',
                            'cash_register.operate' => 'Operar / Movimentar',
                            'cash_register.close' => 'Fechar Caixa',
                            'cash_register.reopen' => 'Reabrir Caixa',
                        ],
                    ],
                    [
                        'title' => 'Comissões e Repasses Médicos',
                        'permissions' => [
                            'commissions.view' => 'Visualizar',
                            'commissions.manage' => 'Gerenciar / Fechar / Pagar',
                        ],
                    ],
                    [
                        'title' => 'Painel & Demonstrativos Financeiros (Fluxo de Caixa, DRE, Extrato de Contas & Auditoria)',
                        'permissions' => [
                            'finance_reports.view' => 'Visualizar Painel e Relatórios',
                        ],
                    ],
                ],
            ],

            'Relatórios & Indicadores' => [
                'icon' => Heroicon::OutlinedChartBarSquare,
                'description' => 'Central de relatórios clínicos, financeiros, pacientes, auditoria LGPD e exportação.',
                'features' => [
                    [
                        'title' => 'Central de Relatórios & Painéis Analíticos',
                        'permissions' => [
                            'reports.view' => 'Acessar Central',
                            'reports.clinical.view' => 'Relatórios Clínicos & Agenda',
                            'reports.financial.view' => 'Relatórios Financeiros & Faturamento',
                            'reports.patients.view' => 'Relatórios de Pacientes & Clube',
                            'reports.audit.view' => 'Auditoria & Segurança (LGPD)',
                            'reports.export' => 'Exportar (PDF e Excel)',
                        ],
                    ],
                ],
            ],

            'Configurações & Acessos' => [
                'icon' => Heroicon::OutlinedCog6Tooth,
                'description' => 'Contas de usuários e configurações cadastrais da clínica.',
                'features' => [
                    [
                        'title' => 'Usuários do Sistema',
                        'permissions' => [
                            'users.view' => 'Visualizar',
                            'users.create' => 'Criar',
                            'users.edit' => 'Editar',
                            'users.delete' => 'Excluir',
                        ],
                    ],
                    [
                        'title' => 'Configurações da Clínica',
                        'permissions' => [
                            'site_settings.view' => 'Visualizar',
                            'site_settings.edit' => 'Editar',
                        ],
                    ],
                ],
            ],
        ];
    }
}
