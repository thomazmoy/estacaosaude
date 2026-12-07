<?php

namespace App\Providers;

use App\Enums\PublishStatus;
use App\Models\BlogCategory;
use App\Models\ClinicUnit;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\Dentistry;
use App\Models\Exam;
use App\Models\LegalPage;
use App\Models\Menu;
use App\Models\Therapy;
use App\Models\User;
use Filament\Tables\Columns\Column;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Superadministrador tem passe livre irrestrito em todas as checagens de autorização
        Gate::before(function (User $user, string $ability) {
            return $user->isSuperAdmin() ? true : null;
        });

        Column::configureUsing(function (Column $column): void {
            $column->toggleable();
        });

        View::composer(['layouts.site', 'site.appointment', 'site.appointment-confirmed'], function ($view): void {
            try {
                $status = PublishStatus::Published;

                $navConsultations = Consultation::where('status', $status)
                    ->orderBy('order')
                    ->orderBy('title')
                    ->take(10)
                    ->get(['id', 'title', 'slug', 'price', 'show_price']);

                $navExams = Exam::where('status', $status)
                    ->orderBy('order')
                    ->orderBy('title')
                    ->take(10)
                    ->get(['id', 'title', 'slug', 'price', 'show_price']);

                $navTherapies = Therapy::where('status', $status)
                    ->orderBy('order')
                    ->orderBy('title')
                    ->take(10)
                    ->get(['id', 'title', 'slug', 'price', 'show_price']);

                $navDentistries = Dentistry::where('status', $status)
                    ->orderBy('order')
                    ->orderBy('title')
                    ->take(10)
                    ->get(['id', 'title', 'slug', 'price', 'show_price']);

                $navCombos = Combo::where('status', $status)
                    ->orderBy('order')
                    ->orderBy('title')
                    ->take(10)
                    ->get(['id', 'title', 'slug', 'price', 'show_price']);

                $footerLegalPages = LegalPage::where('status', $status)
                    ->orderBy('order')
                    ->orderBy('title')
                    ->get(['id', 'title', 'slug']);

                $navBlogCategories = BlogCategory::orderBy('order')
                    ->orderBy('name')
                    ->get(['id', 'name', 'slug']);

                $activeUnits = ClinicUnit::activeForSite();

                $headerMenu = Menu::where('location', 'header')->first();
                $headerMenuItems = $headerMenu
                    ? $headerMenu->rootItems()
                        ->where('is_active', true)
                        ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('order')])
                        ->orderBy('order')
                        ->get()
                    : collect();

                $view->with([
                    'navConsultations' => $navConsultations,
                    'navExams' => $navExams,
                    'navTherapies' => $navTherapies,
                    'navDentistries' => $navDentistries,
                    'navCombos' => $navCombos,
                    'navBlogCategories' => $navBlogCategories,
                    'footerLegalPages' => $footerLegalPages,
                    'activeUnits' => $activeUnits,
                    'hasUnits' => $activeUnits->isNotEmpty(),
                    'headerMenuItems' => $headerMenuItems,
                ]);
            } catch (\Throwable) {
                $view->with([
                    'navConsultations' => collect(),
                    'navExams' => collect(),
                    'navTherapies' => collect(),
                    'navDentistries' => collect(),
                    'navCombos' => collect(),
                    'navBlogCategories' => collect(),
                    'footerLegalPages' => collect(),
                    'activeUnits' => collect(),
                    'hasUnits' => false,
                    'headerMenuItems' => collect(),
                ]);
            }
        });
    }
}
