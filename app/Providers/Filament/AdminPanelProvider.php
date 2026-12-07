<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Dashboard;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Tables\Table;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        Table::configureUsing(function (Table $table): void {
            $table->modifyUngroupedRecordActionsUsing(function (Action $action): void {
                if ($action->getIcon() !== null || $action->getTableIcon() !== null) {
                    $action->iconButton();
                    if ($action->getTooltip() === null && filled($action->getLabel())) {
                        $action->tooltip(fn (): ?string => $action->getLabel());
                    }
                }
            });
        });
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->brandName('Clínica Base')
            ->colors([
                'primary' => Color::Sky,
                'gray' => Color::Slate,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString('
                    <link rel="stylesheet" href="'.asset('css/filament-financial.css').'">
                    <style>
                        .fi-compact-dashboard-table .fi-ta-header-ctn {
                            display: flex !important;
                            align-items: center !important;
                            justify-content: space-between !important;
                            padding: 0.875rem 1.25rem !important;
                        }
                        .fi-compact-dashboard-table .fi-ta-header {
                            padding: 0 !important;
                            border: none !important;
                        }
                        .fi-compact-dashboard-table .fi-ta-header-toolbar {
                            border: none !important;
                            padding: 0 !important;
                            margin: 0 !important;
                        }
                    </style>
                ')
            )
            ->navigationGroups([
                NavigationGroup::make('Gestão Clínica & Atendimento'),
                NavigationGroup::make('Financeiro'),
                NavigationGroup::make('Relatórios & Indicadores'),
                NavigationGroup::make('Serviços & Procedimentos'),
                NavigationGroup::make('Cartão Clube & Benefícios'),
                NavigationGroup::make('Comunicação & Mensagens'),
                NavigationGroup::make('Conteúdo Institucional'),
                NavigationGroup::make('Políticas & Conformidade'),
                NavigationGroup::make('Configurações & Acessos'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
