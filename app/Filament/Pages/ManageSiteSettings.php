<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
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
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property Schema $form
 */
class ManageSiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Configurações';

    protected static ?string $navigationLabel = 'Configurações do Site';

    protected static ?string $title = 'Configurações da Clínica';

    protected static ?int $navigationSort = 100;

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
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
                Section::make('Identidade da Clínica')
                    ->description('Informações básicas da clínica exibidas no site institucional.')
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
                        Grid::make(2)->schema([
                            ColorPicker::make('primary_color')
                                ->label('Cor Primária da Marca')
                                ->default('#0284c7'),
                            ColorPicker::make('secondary_color')
                                ->label('Cor Secundária da Marca')
                                ->default('#0f172a'),
                        ]),
                    ]),

                Section::make('Endereço e Localização')
                    ->description('Endereço físico e link do mapa para pacientes.')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('address_zipcode')
                                ->label('CEP')
                                ->maxLength(10),
                            TextInput::make('address_street')
                                ->label('Logradouro / Rua / Avenida')
                                ->columnSpan(2)
                                ->maxLength(255),
                        ]),
                        Grid::make(3)->schema([
                            TextInput::make('address_number')
                                ->label('Número')
                                ->maxLength(20),
                            TextInput::make('address_neighborhood')
                                ->label('Bairro')
                                ->maxLength(100),
                            TextInput::make('address_city')
                                ->label('Cidade')
                                ->maxLength(100),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('address_state')
                                ->label('UF')
                                ->maxLength(2),
                            TextInput::make('maps_url')
                                ->label('Link do Google Maps')
                                ->url()
                                ->maxLength(500),
                        ]),
                    ]),

                Section::make('Redes Sociais')
                    ->description('Links oficiais para os canais de comunicação da clínica.')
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

                Section::make('Segurança & Anti-Spam (Cloudflare Turnstile)')
                    ->description('Proteção contra bots em formulários de agendamento e contato sem atrito para o usuário.')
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
        return [
            Action::make('save')
                ->label('Salvar Configurações')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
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
