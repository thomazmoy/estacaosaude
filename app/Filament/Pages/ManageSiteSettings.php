<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Support\AppearanceTab;
use App\Models\SiteSetting;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use UnitEnum;

/**
 * @property Schema $form
 */
class ManageSiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Configurações & Acessos';

    protected static ?string $navigationLabel = 'Configurações da Clínica';

    protected static ?string $title = 'Configurações da Clínica';

    protected static ?int $navigationSort = 1;

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && (
            $user->isSuperAdmin()
            || $user->hasPermission('site_settings.view')
            || $user->hasPermission('site_settings.edit')
            || $user->hasPermission('site_settings.manage')
        );
    }

    public function mount(): void
    {
        $settings = SiteSetting::current();
        $this->getSchema('form')?->fill($settings->attributesToArray());
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('SettingsTabs')
                    ->tabs([
                        Tab::make('Identidade da Clínica')
                            ->icon(Heroicon::OutlinedBuildingOffice)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('clinic_name')
                                        ->label('Nome da Clínica')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('clinic_slogan')
                                        ->label('Slogan / Subtítulo')
                                        ->maxLength(255),
                                ]),
                                Grid::make(3)->schema([
                                    TextInput::make('phone')
                                        ->label('Telefone Fixo')
                                        ->tel()
                                        ->maxLength(50),
                                    TextInput::make('whatsapp')
                                        ->label('WhatsApp Comercial')
                                        ->helperText('Ex: (11) 98765-4321')
                                        ->maxLength(50),
                                    TextInput::make('email')
                                        ->label('E-mail de Contato')
                                        ->email()
                                        ->maxLength(255),
                                ]),
                                Textarea::make('opening_hours')
                                    ->label('Horários de Atendimento')
                                    ->rows(3)
                                    ->helperText('Exibido no rodapé e página de contato.'),
                            ]),

                        AppearanceTab::make(),

                        Tab::make('Logos & Favicon')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                Grid::make(3)->schema([
                                    FileUpload::make('logo_path')
                                        ->label('Logo Principal (Cabeçalho / Claro)')
                                        ->helperText('Exibida no menu do site em fundo claro (PNG, SVG ou WebP).')
                                        ->image()
                                        ->disk('public')
                                        ->directory('settings')
                                        ->maxSize(2048),
                                    FileUpload::make('logo_dark_path')
                                        ->label('Logo para Rodapé (Fundo Escuro)')
                                        ->helperText('Exibida no rodapé institucional em fundo escuro.')
                                        ->image()
                                        ->disk('public')
                                        ->directory('settings')
                                        ->maxSize(2048),
                                    FileUpload::make('favicon_path')
                                        ->label('Favicon do Navegador')
                                        ->helperText('Ícone exibido na aba do navegador (.ico, .png ou .svg).')
                                        ->image()
                                        ->disk('public')
                                        ->directory('settings')
                                        ->maxSize(1024),
                                ]),
                            ]),

                        Tab::make('Endereço & Localização')
                            ->icon(Heroicon::OutlinedMapPin)
                            ->schema([
                                Textarea::make('address_full')
                                    ->label('Endereço Completo')
                                    ->placeholder('Ex: Rua Padre Júlio Maria, 1122 - Ponta Grossa (Icoaraci), Belém - PA, CEP: 66812-470')
                                    ->helperText('Informe todo o endereço da clínica junto com o CEP em um único campo.')
                                    ->rows(2)
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('maps_url')
                                    ->label('Link do Google Maps')
                                    ->placeholder('https://maps.app.goo.gl/...')
                                    ->helperText('Link para abrir a clínica diretamente no Google Maps / aplicativo de mapas.')
                                    ->url()
                                    ->columnSpanFull(),

                                Textarea::make('maps_iframe')
                                    ->label('iframe de Localização do Google')
                                    ->placeholder('<iframe src="https://www.google.com/maps/embed?..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>')
                                    ->helperText('Cole o código HTML da tag <iframe> obtido no Google Maps (Compartilhar > Incorporar um mapa). O mapa abaixo será atualizado automaticamente.')
                                    ->rows(3)
                                    ->live(onBlur: true)
                                    ->columnSpanFull(),

                                Placeholder::make('google_maps_preview')
                                    ->label('Mapa do Google (Visualização)')
                                    ->columnSpanFull()
                                    ->content(function ($get) {
                                        $iframe = (string) ($get('maps_iframe') ?? '');

                                        if (blank(trim($iframe))) {
                                            return new HtmlString('
                                                <div class="rounded-2xl border-2 border-dashed border-slate-700/60 p-8 text-center bg-slate-900/40">
                                                    <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-sky-950/60 text-sky-400 flex items-center justify-center">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                    </div>
                                                    <p class="text-sm font-semibold text-slate-300">Nenhum iframe do Google Maps configurado</p>
                                                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Cole o código &lt;iframe&gt; no campo acima para visualizar o mapa interativo aqui e exibi-lo no site institucional.</p>
                                                </div>
                                            ');
                                        }

                                        $rendered = trim($iframe);
                                        if (! str_contains($rendered, '<iframe') && filter_var($rendered, FILTER_VALIDATE_URL)) {
                                            $rendered = '<iframe src="'.e($rendered).'" width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"></iframe>';
                                        } else {
                                            $rendered = preg_replace('/width="[^"]*"/', 'width="100%"', $rendered);
                                            $rendered = preg_replace('/height="[^"]*"/', 'height="380"', $rendered);
                                        }

                                        return new HtmlString('
                                            <div class="overflow-hidden rounded-2xl border border-slate-700/80 shadow-lg bg-slate-900/60">
                                                <div class="w-full h-[380px] [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0">
                                                    '.$rendered.'
                                                </div>
                                            </div>
                                        ');
                                    }),
                            ]),

                        Tab::make('Redes Sociais')
                            ->icon(Heroicon::OutlinedShare)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('instagram_url')
                                        ->label('Instagram URL')
                                        ->url()
                                        ->maxLength(255),
                                    TextInput::make('facebook_url')
                                        ->label('Facebook URL')
                                        ->url()
                                        ->maxLength(255),
                                    TextInput::make('youtube_url')
                                        ->label('YouTube URL')
                                        ->url()
                                        ->maxLength(255),
                                    TextInput::make('linkedin_url')
                                        ->label('LinkedIn URL')
                                        ->url()
                                        ->maxLength(255),
                                ]),
                            ]),

                        Tab::make('Cartão de Benefícios')
                            ->icon(Heroicon::OutlinedCreditCard)
                            ->schema([
                                Section::make('Identidade Visual do Cartão de Benefícios')
                                    ->description('Personalize o nome comercial, a logo e a foto/arte do cartão exibidos no site institucional (menu, página inicial e página do cartão).')
                                    ->schema([
                                        TextInput::make('benefit_card_name')
                                            ->label('Nome do Cartão de Benefícios')
                                            ->placeholder('Ex: Cartão de Benefícios, Clube Mais Saúde, Cartão Estação Saúde...')
                                            ->helperText('Nome utilizado nos botões do menu, chamadas na página inicial, cabeçalhos e rodapé.')
                                            ->default('Cartão de Benefícios')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),

                                        Grid::make(2)->schema([
                                            FileUpload::make('benefit_card_logo_path')
                                                ->label('Logo do Cartão de Benefícios')
                                                ->helperText('Exibida no topo da página do cartão e no cartão visual simulado (PNG, SVG ou WebP).')
                                                ->image()
                                                ->disk('public')
                                                ->directory('settings/benefit-card')
                                                ->maxSize(2048),

                                            FileUpload::make('benefit_card_image_path')
                                                ->label('Foto / Arte do Cartão')
                                                ->helperText('Imagem real ou mockup do cartão físico/digital para exibir em destaque na Home e na página do cartão (PNG, JPG ou WebP).')
                                                ->image()
                                                ->disk('public')
                                                ->directory('settings/benefit-card')
                                                ->maxSize(4096),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('Módulos e Exibições')
                            ->icon(Heroicon::OutlinedSquares2x2)
                            ->schema([
                                Section::make('Visibilidade dos Módulos no Site')
                                    ->description('Ative ou desative a visualização de cada seção no site institucional. Ao desativar, todos os links, páginas, carrosséis e sugestões de busca relacionados ao item desaparecerão do site.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            Toggle::make('consultations_enabled')
                                                ->label('Consultas Médicas')
                                                ->helperText('Exibe carrossel na home, menu dropdown e página de consultas.')
                                                ->default(true),
                                            Toggle::make('exams_enabled')
                                                ->label('Exames Médicos')
                                                ->helperText('Exibe carrossel na home, menu dropdown e página de exames.')
                                                ->default(true),
                                            Toggle::make('combos_enabled')
                                                ->label('Combos Promocionais')
                                                ->helperText('Exibe carrossel na home, menu dropdown e página de combos.')
                                                ->default(true),
                                            Toggle::make('therapies_enabled')
                                                ->label('Terapias Especializadas')
                                                ->helperText('Exibe carrossel na home, menu dropdown e página de terapias.')
                                                ->default(true),
                                            Toggle::make('dentistry_enabled')
                                                ->label('Odontologia')
                                                ->helperText('Exibe carrossel na home, menu dropdown e página de odontologia.')
                                                ->default(true),
                                            Toggle::make('team_enabled')
                                                ->label('Equipe Médica')
                                                ->helperText('Exibe a equipe médica no menu institucional, sobre nós e página de equipe.')
                                                ->default(true),
                                            Toggle::make('benefit_card_enabled')
                                                ->label('Cartão de Benefícios')
                                                ->helperText('Exibe botão no menu, seção na home e página de contratação.')
                                                ->default(true),
                                            Toggle::make('convenios_enabled')
                                                ->label('Convênios')
                                                ->helperText('Exibe a seção de convênios na home e permite o agendamento por convênio no site. Se desativado, oculta tudo relativo a convênio do site.')
                                                ->default(true),
                                            Toggle::make('units_enabled')
                                                ->label('Unidades da Clínica')
                                                ->helperText('Exibe as unidades da clínica no site institucional e permite a escolha de unidade no agendamento online. Se desativado, oculta toda referência a unidades no site.')
                                                ->default(true),
                                            Toggle::make('online_booking_enabled')
                                                ->label('Agendamento Online')
                                                ->helperText('Habilita o fluxo de agendamento online no site institucional. Se desativado, oculta a página de agendamento e substitui todos os botões de agendamento por contato direto via WhatsApp.')
                                                ->default(true),
                                            Toggle::make('telemedicine_enabled')
                                                ->label('Consulta Online (Telemedicina)')
                                                ->helperText('Habilita a opção de Consulta Online por videoconferência no site e no agendamento online.')
                                                ->default(true),
                                        ]),
                                    ]),

                                Section::make('Exibir Valores / Preços dos Serviços')
                                    ->description('Controle individualmente para cada serviço se os valores e preços devem ser visíveis para os visitantes no site público, além de escolher qual modalidade de preço terá destaque.')
                                    ->schema([
                                        Select::make('featured_price_mode')
                                            ->label('Modalidade de Preço em Destaque no Site')
                                            ->helperText('Escolha qual valor será apresentado com destaque nos cards, carrosséis, buscas e páginas de detalhes do site institucional.')
                                            ->options([
                                                'particular' => 'Valor Particular Promocional (Padrão)',
                                                'benefit_card' => 'Valor do Cartão de Benefícios',
                                                'both' => 'Ambos (Comparativo Particular vs. Cartão de Benefícios)',
                                            ])
                                            ->default('particular')
                                            ->selectablePlaceholder(false)
                                            ->required()
                                            ->columnSpanFull(),
                                        Grid::make(2)->schema([
                                            Toggle::make('show_consultation_prices')
                                                ->label('Exibir Valores de Consultas Médicas')
                                                ->helperText('Exibe valores de consultas no menu, busca, home e página de detalhes.')
                                                ->default(true),
                                            Toggle::make('show_exam_prices')
                                                ->label('Exibir Valores de Exames Médicos')
                                                ->helperText('Exibe valores de exames no menu, busca, home e página de detalhes.')
                                                ->default(true),
                                            Toggle::make('show_combo_prices')
                                                ->label('Exibir Valores de Combos Promocionais')
                                                ->helperText('Exibe valores de combos no menu, busca, home e página de detalhes.')
                                                ->default(true),
                                            Toggle::make('show_therapy_prices')
                                                ->label('Exibir Valores de Terapias Especializadas')
                                                ->helperText('Exibe valores de terapias no menu, busca, home e página de detalhes.')
                                                ->default(true),
                                            Toggle::make('show_dentistry_prices')
                                                ->label('Exibir Valores de Odontologia')
                                                ->helperText('Exibe valores de odontologia no menu, busca, home e página de detalhes.')
                                                ->default(true),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('Telemedicina & Consulta Online')
                            ->icon(Heroicon::OutlinedVideoCamera)
                            ->schema([
                                Section::make('Configurações Gerais de Telemedicina')
                                    ->description('Defina a plataforma padrão, as orientações técnicas para o paciente e o Termo de Consentimento Livre e Esclarecido (Resolução CFM nº 2.314/2022).')
                                    ->schema([
                                        Select::make('telemedicine_default_platform')
                                            ->label('Plataforma Padrão de Videoconferência')
                                            ->options([
                                                'google_meet' => 'Google Meet',
                                                'whatsapp' => 'WhatsApp Vídeo',
                                                'zoom' => 'Zoom',
                                                'jitsi' => 'Jitsi Meet',
                                                'other' => 'Outra Plataforma / Link Personalizado',
                                            ])
                                            ->default('google_meet')
                                            ->required()
                                            ->columnSpanFull(),
                                        Textarea::make('telemedicine_instructions')
                                            ->label('Orientações Pré-Consulta para o Paciente')
                                            ->placeholder('Ex: Esteja em um ambiente silencioso e bem iluminado, com conexão estável à internet, câmera/microfone testados e documento oficial com foto em mãos.')
                                            ->helperText('Exibido na página de confirmação do agendamento online.')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                        Textarea::make('telemedicine_terms_text')
                                            ->label('Termo de Consentimento Livre e Esclarecido (TCLE - CFM)')
                                            ->placeholder('Declaro estar ciente das características e limitações do atendimento médico à distância por Telemedicina (Resolução CFM nº 2.314/2022), autorizando o atendimento remoto e concordando com o tratamento seguro dos meus dados conforme a LGPD.')
                                            ->helperText('Texto apresentado ao paciente para leitura e aceite obrigatório no agendamento de Consulta Online.')
                                            ->rows(5)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Sinal de Agendamento')
                            ->icon(Heroicon::OutlinedBanknotes)
                            ->schema([
                                Section::make('Cobrança de Sinal para Agendamentos Particulares')
                                    ->description('Configure a exigência de taxa de sinal para garantir vaga em atendimentos particulares no site institucional. Convênios são isentos.')
                                    ->schema([
                                        Toggle::make('deposit_enabled')
                                            ->label('Ativar Cobrança de Sinal no Site')
                                            ->helperText('Quando ativado, os pacientes particulares deverão efetuar o pagamento do sinal para confirmar o agendamento.')
                                            ->reactive(),
                                        Grid::make(2)->schema([
                                            Select::make('deposit_type')
                                                ->label('Tipo de Estipulação do Sinal')
                                                ->options([
                                                    'percentage' => 'Porcentagem sobre o Valor (%)',
                                                    'fixed' => 'Valor Fixo para Todos (R$)',
                                                    'per_procedure' => 'Definido Individualmente em Cada Procedimento',
                                                ])
                                                ->default('percentage')
                                                ->visible(fn ($get): bool => (bool) $get('deposit_enabled')),
                                            TextInput::make('deposit_amount')
                                                ->label('Valor ou Percentual Padrão')
                                                ->numeric()
                                                ->helperText('Informe o percentual (ex: 20 para 20%) ou valor fixo em R$ (ex: 50.00).')
                                                ->visible(fn ($get): bool => (bool) $get('deposit_enabled') && in_array($get('deposit_type'), ['percentage', 'fixed'])),
                                        ]),
                                        Grid::make(2)->schema([
                                            TextInput::make('deposit_expiration_hours')
                                                ->label('Prazo para Pagamento do Sinal (horas)')
                                                ->numeric()
                                                ->default(24)
                                                ->helperText('Tempo que o paciente tem para transferir o sinal antes do cancelamento automático (padrão: 24h).')
                                                ->visible(fn ($get): bool => (bool) $get('deposit_enabled')),
                                            TextInput::make('deposit_refund_hours_limit')
                                                ->label('Prazo Limite para Reembolso Integral (horas de antecedência)')
                                                ->numeric()
                                                ->default(24)
                                                ->helperText('Cancelamentos solicitados com esta antecedência em relação ao horário da consulta recebem 100% de reembolso do sinal (padrão: 24h).')
                                                ->visible(fn ($get): bool => (bool) $get('deposit_enabled')),
                                        ]),
                                        Grid::make(2)->schema([
                                            Select::make('deposit_pix_key_type')
                                                ->label('Tipo de Chave PIX da Clínica')
                                                ->options([
                                                    'cnpj' => 'CNPJ',
                                                    'cpf' => 'CPF',
                                                    'email' => 'E-mail',
                                                    'phone' => 'Telefone',
                                                    'random' => 'Chave Aleatória',
                                                ])
                                                ->visible(fn ($get): bool => (bool) $get('deposit_enabled')),
                                            TextInput::make('deposit_pix_key')
                                                ->label('Chave PIX da Clínica')
                                                ->helperText('Chave PIX exibida ao paciente para o envio do comprovante.')
                                                ->visible(fn ($get): bool => (bool) $get('deposit_enabled')),
                                        ]),
                                        Textarea::make('deposit_payment_instructions')
                                            ->label('Instruções de Pagamento e Envio do Comprovante')
                                            ->rows(3)
                                            ->placeholder('Ex: Efetue o PIX da taxa de sinal e envie o comprovante para o nosso WhatsApp para liberação imediata da sua vaga.')
                                            ->helperText('Orientações passo a passo exibidas na tela de confirmação.')
                                            ->visible(fn ($get): bool => (bool) $get('deposit_enabled'))
                                            ->columnSpanFull(),
                                        Textarea::make('deposit_rules_text')
                                            ->label('Regras de Como o Sinal Será Utilizado (Exibido no Site)')
                                            ->rows(3)
                                            ->placeholder('Ex: O valor do sinal será abatido integralmente do valor total do atendimento no momento do seu comparecimento à clínica.')
                                            ->helperText('Transparência obrigatória conforme diretrizes do Código de Defesa do Consumidor e CFM.')
                                            ->visible(fn ($get): bool => (bool) $get('deposit_enabled'))
                                            ->columnSpanFull(),
                                        Textarea::make('deposit_refund_rules_text')
                                            ->label('Condições e Regras de Reembolso do Sinal (Exibido no Site)')
                                            ->rows(3)
                                            ->placeholder('Ex: Em caso de cancelamento solicitado com até 24 horas de antecedência do horário agendado, o reembolso do sinal será de 100%. Para cancelamentos com menos de 24 horas ou não comparecimento (no-show), o sinal não será reembolsado.')
                                            ->helperText('Condições claras sobre cancelamento e restituição.')
                                            ->visible(fn ($get): bool => (bool) $get('deposit_enabled'))
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Segurança & Anti-Spam')
                            ->icon(Heroicon::OutlinedShieldCheck)
                            ->schema([
                                Toggle::make('turnstile_enabled')
                                    ->label('Habilitar Cloudflare Turnstile no site')
                                    ->helperText('Quando ativo, valida formulários de agendamento e leads.'),
                                Grid::make(2)->schema([
                                    TextInput::make('turnstile_site_key')
                                        ->label('Chave do Site (Site Key)')
                                        ->helperText('Chave pública exibida no widget.')
                                        ->maxLength(255),
                                    TextInput::make('turnstile_secret_key')
                                        ->label('Chave Secreta (Secret Key)')
                                        ->password()
                                        ->revealable()
                                        ->helperText('Gravada com criptografia de ponta a ponta. Deixe em branco se não quiser alterar.')
                                        ->maxLength(255),
                                ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions()),
            ]);
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        $user = auth()->user();
        $canEdit = $user instanceof User && ($user->isSuperAdmin() || $user->hasPermission('site_settings.edit') || $user->hasPermission('site_settings.manage'));

        if (! $canEdit) {
            return [];
        }

        return [
            Action::make('save')
                ->label('Salvar Configurações')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $user = auth()->user();
        if (! ($user instanceof User && ($user->isSuperAdmin() || $user->hasPermission('site_settings.edit') || $user->hasPermission('site_settings.manage')))) {
            abort(403, 'Ação não autorizada.');
        }

        /** @var array<string, mixed> $state */
        $state = $this->getSchema('form')?->getState() ?? [];
        $settings = SiteSetting::current();

        if (empty($state['turnstile_secret_key'])) {
            unset($state['turnstile_secret_key']);
        }

        $settings->update($state);

        Notification::make()
            ->title('Configurações salvas com sucesso!')
            ->success()
            ->send();
    }
}
