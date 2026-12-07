<?php

declare(strict_types=1);

namespace App\Filament\Resources\Clients\Schemas;

use App\Models\Client;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Http;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Tabs::make('ClientTabs')
                    ->columnSpanFull()
                    ->tabs([
                        // Aba 1: Dados Pessoais
                        Tab::make('Dados Pessoais')
                            ->icon(Heroicon::OutlinedUser)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('name')
                                        ->label('Nome Completo')
                                        ->placeholder('Ex: Mariana da Silva Oliveira')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('social_name')
                                        ->label('Nome Social')
                                        ->placeholder('Ex: Como a pessoa prefere ser chamada')
                                        ->maxLength(255)
                                        ->nullable(),
                                ]),

                                Grid::make(3)->schema([
                                    TextInput::make('cpf')
                                        ->label('CPF')
                                        ->placeholder('000.000.000-00')
                                        ->mask('999.999.999-99')
                                        ->unique(Client::class, 'cpf', ignoreRecord: true)
                                        ->nullable()
                                        ->helperText('Identificador único do paciente na clínica.'),

                                    TextInput::make('rg')
                                        ->label(fn (callable $get): string => $get('is_foreign') ? 'RG / Documento / Passaporte' : 'RG / Documento')
                                        ->placeholder(fn (callable $get): string => $get('is_foreign') ? 'Ex: Passaporte ou Doc. Estrangeiro' : 'Ex: 00.000.000-0')
                                        ->maxLength(50)
                                        ->nullable(),

                                    Checkbox::make('is_foreign')
                                        ->label('Paciente Estrangeiro')
                                        ->helperText('Marque caso o paciente seja estrangeiro (habilita campo para Passaporte).')
                                        ->live(),
                                ]),

                                Grid::make(3)->schema([
                                    DatePicker::make('birth_date')
                                        ->label('Data de Nascimento')
                                        ->placeholder('dd/mm/aaaa')
                                        ->displayFormat('d/m/Y')
                                        ->weekStartsOnSunday()
                                        ->native(false)
                                        ->closeOnDateSelection()
                                        ->maxDate(now())
                                        ->nullable(),

                                    Select::make('gender')
                                        ->label('Sexo / Gênero')
                                        ->placeholder('Selecione...')
                                        ->options([
                                            'female' => 'Feminino',
                                            'male' => 'Masculino',
                                            'other' => 'Outro / Não informado',
                                        ])
                                        ->nullable(),

                                    Select::make('referral_source')
                                        ->label('Como nos Conheceu?')
                                        ->placeholder('Selecione uma opção...')
                                        ->options([
                                            'Facebook' => 'Facebook',
                                            'Instagram' => 'Instagram',
                                            'Twitter' => 'Twitter',
                                            'Google' => 'Google',
                                            'Site' => 'Site',
                                            'Televisão' => 'Televisão',
                                            'Jornal impresso' => 'Jornal impresso',
                                            'Rádio' => 'Rádio',
                                            'Indicação de amigo(a)' => 'Indicação de amigo(a)',
                                            'Indicação de profissional de saúde' => 'Indicação de profissional de saúde',
                                            'Indicação de familiar' => 'Indicação de familiar',
                                            'Outros' => 'Outros',
                                        ])
                                        ->searchable()
                                        ->nullable(),
                                ]),

                                Toggle::make('is_active')
                                    ->label('Cadastro Ativo')
                                    ->helperText('Desative para arquivar o cadastro do paciente sem perder o histórico clínico.')
                                    ->default(true),
                            ]),

                        // Aba 2: Responsáveis
                        Tab::make('Responsáveis')
                            ->icon(Heroicon::OutlinedUserGroup)
                            ->schema([
                                Repeater::make('guardians')
                                    ->label('Responsáveis pelo Paciente')
                                    ->addActionLabel('Adicionar Responsável')
                                    ->helperText('Adicione pai, mãe, cônjuge, tutor legal ou responsável financeiro pelo paciente.')
                                    ->itemLabel(fn (array $state): ?string => filled($state['name'] ?? null)
                                        ? ($state['name'].(filled($state['relationship'] ?? null) ? " ({$state['relationship']})" : ''))
                                        : 'Novo Responsável'
                                    )
                                    ->collapsible()
                                    ->collapsed(false)
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nome Completo do Responsável')
                                            ->placeholder('Ex: Nome do pai, mãe, tutor ou responsável')
                                            ->required()
                                            ->maxLength(255),

                                        Select::make('relationship')
                                            ->label('Grau de Parentesco / Vínculo')
                                            ->placeholder('Selecione o vínculo...')
                                            ->options([
                                                'Mãe' => 'Mãe',
                                                'Pai' => 'Pai',
                                                'Cônjuge / Companheiro(a)' => 'Cônjuge / Companheiro(a)',
                                                'Filho(a)' => 'Filho(a)',
                                                'Irmão / Irmã' => 'Irmão / Irmã',
                                                'Avô / Avó' => 'Avô / Avó',
                                                'Tutor(a) / Curador(a) Legal' => 'Tutor(a) / Curador(a) Legal',
                                                'Cuidador(a)' => 'Cuidador(a)',
                                                'Outro' => 'Outro',
                                            ])
                                            ->searchable()
                                            ->nullable(),

                                        TextInput::make('cpf')
                                            ->label('CPF do Responsável')
                                            ->placeholder('000.000.000-00')
                                            ->mask('999.999.999-99')
                                            ->nullable(),

                                        TextInput::make('rg')
                                            ->label('RG / Documento')
                                            ->placeholder('Ex: 00.000.000-0')
                                            ->maxLength(30)
                                            ->nullable(),

                                        TextInput::make('phone')
                                            ->label('Telefone / WhatsApp')
                                            ->placeholder('(00) 00000-0000')
                                            ->mask('(99) 99999-9999')
                                            ->tel()
                                            ->nullable(),

                                        TextInput::make('email')
                                            ->label('E-mail')
                                            ->placeholder('responsavel@exemplo.com')
                                            ->email()
                                            ->maxLength(255)
                                            ->nullable(),

                                        Grid::make(2)->schema([
                                            Checkbox::make('is_legal')
                                                ->label('Responsável Legal')
                                                ->default(false),

                                            Checkbox::make('is_financial')
                                                ->label('Responsável Financeiro')
                                                ->default(false),
                                        ]),

                                        TextInput::make('notes')
                                            ->label('Observações')
                                            ->placeholder('Anotações sobre este responsável...')
                                            ->maxLength(255)
                                            ->columnSpanFull()
                                            ->nullable(),
                                    ]),
                            ]),

                        // Aba 2: Contato & Endereço
                        Tab::make('Contato & Endereço')
                            ->icon(Heroicon::OutlinedMapPin)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('phone')
                                        ->label('Celular / WhatsApp')
                                        ->placeholder('(00) 00000-0000')
                                        ->mask('(99) 99999-9999')
                                        ->tel()
                                        ->required()
                                        ->maxLength(50)
                                        ->helperText('Número principal para confirmação de consultas e avisos.'),

                                    TextInput::make('secondary_phone')
                                        ->label('Telefone Secundário / Recado')
                                        ->placeholder('(00) 0000-0000')
                                        ->mask('(99) 99999-9999')
                                        ->tel()
                                        ->maxLength(50)
                                        ->nullable(),
                                ]),

                                TextInput::make('email')
                                    ->label('E-mail')
                                    ->placeholder('paciente@exemplo.com')
                                    ->email()
                                    ->maxLength(255)
                                    ->nullable(),

                                Grid::make(3)->schema([
                                    TextInput::make('zip_code')
                                        ->label('CEP')
                                        ->placeholder('00000-000')
                                        ->mask('99999-999')
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (callable $set, ?string $state): void {
                                            if (blank($state)) {
                                                return;
                                            }

                                            $cleanCep = preg_replace('/\D/', '', (string) $state);
                                            if (strlen((string) $cleanCep) === 8) {
                                                try {
                                                    $response = Http::timeout(3)->get("https://viacep.com.br/ws/{$cleanCep}/json/");
                                                    if ($response->successful() && ! isset($response->json()['erro'])) {
                                                        $data = $response->json();
                                                        $set('street', $data['logradouro'] ?? null);
                                                        $set('neighborhood', $data['bairro'] ?? null);
                                                        $set('city', $data['localidade'] ?? null);
                                                        $set('state', $data['uf'] ?? null);
                                                    }
                                                } catch (\Throwable) {
                                                    // Falha silenciosa caso serviço esteja indisponível
                                                }
                                            }
                                        })
                                        ->helperText('Preencha para buscar o endereço automaticamente.')
                                        ->nullable(),

                                    TextInput::make('street')
                                        ->label('Logradouro / Rua')
                                        ->placeholder('Ex: Av. Paulista, Rua das Flores...')
                                        ->columnSpan(2)
                                        ->nullable(),
                                ]),

                                Grid::make(4)->schema([
                                    TextInput::make('number')
                                        ->label('Número')
                                        ->placeholder('123')
                                        ->maxLength(20)
                                        ->nullable(),

                                    TextInput::make('complement')
                                        ->label('Complemento')
                                        ->placeholder('Apto 42, Bloco B')
                                        ->maxLength(100)
                                        ->nullable(),

                                    TextInput::make('neighborhood')
                                        ->label('Bairro')
                                        ->placeholder('Centro')
                                        ->maxLength(100)
                                        ->nullable(),

                                    TextInput::make('city')
                                        ->label('Cidade')
                                        ->placeholder('São Paulo')
                                        ->maxLength(100)
                                        ->nullable(),
                                ]),

                                TextInput::make('state')
                                    ->label('UF (Estado)')
                                    ->placeholder('SP')
                                    ->maxLength(2)
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? strtoupper((string) $state) : null)
                                    ->nullable(),
                            ]),

                        // Aba 3: Perfil de Saúde & Observações
                        Tab::make('Perfil de Saúde & Anotações')
                            ->icon(Heroicon::OutlinedHeart)
                            ->schema([
                                Select::make('blood_type')
                                    ->label('Tipo Sanguíneo')
                                    ->placeholder('Selecione se informado...')
                                    ->options([
                                        'A+' => 'A+',
                                        'A-' => 'A-',
                                        'B+' => 'B+',
                                        'B-' => 'B-',
                                        'AB+' => 'AB+',
                                        'AB-' => 'AB-',
                                        'O+' => 'O+',
                                        'O-' => 'O-',
                                    ])
                                    ->nullable(),

                                Textarea::make('allergies')
                                    ->label('Alergias Conhecidas')
                                    ->placeholder('Ex: Penicilina, Dipirona, Iodo, Frutos do mar...')
                                    ->rows(3)
                                    ->nullable()
                                    ->columnSpanFull(),

                                Textarea::make('medications')
                                    ->label('Medicamentos Contínuos / Doenças Pré-existentes')
                                    ->placeholder('Ex: Hipertensão, Diabetes, Losartana 50mg, Insulina...')
                                    ->rows(3)
                                    ->nullable()
                                    ->columnSpanFull(),

                                Textarea::make('notes')
                                    ->label('Observações Internas da Recepção e Clínica')
                                    ->placeholder('Anotações internas confidenciais sobre preferências, convênios ou conduta...')
                                    ->rows(4)
                                    ->nullable()
                                    ->columnSpanFull(),
                            ]),

                        // Aba 4: Privacidade & LGPD
                        Tab::make('Privacidade & LGPD')
                            ->icon(Heroicon::OutlinedShieldCheck)
                            ->schema([
                                Grid::make(2)->schema([
                                    DateTimePicker::make('consent_at')
                                        ->label('Data e Hora do Consentimento LGPD')
                                        ->displayFormat('d/m/Y H:i:s')
                                        ->default(now())
                                        ->nullable(),

                                    TextInput::make('consent_text')
                                        ->label('Termo de Consentimento Aceito')
                                        ->default('Consentimento para tratamento de dados pessoais de saúde na clínica.')
                                        ->maxLength(255)
                                        ->nullable(),
                                ]),
                            ]),
                    ]),
            ]);
    }
}
