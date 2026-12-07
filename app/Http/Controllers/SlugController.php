<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\BenefitCardPlan;
use App\Models\BlogPost;
use App\Models\ClinicUnit;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\Dentistry;
use App\Models\Exam;
use App\Models\LegalPage;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\SiteSetting;
use App\Models\Slug;
use App\Models\TeamMember;
use App\Models\Therapy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SlugController extends Controller
{
    public function resolve(string $path, Request $request): View|RedirectResponse
    {
        $path = trim($path, '/');

        // 1. Verifica histórico de redirecionamentos 301
        $redirect = Redirect::where('from_path', $path)->first();
        if ($redirect) {
            return redirect('/'.ltrim($redirect->to_path, '/'), $redirect->status_code);
        }

        // 2. Busca na tabela de slugs
        $slugRecord = Slug::where('path', $path)
            ->where('is_active', true)
            ->first();

        if (! $slugRecord) {
            $altPath = match (true) {
                str_starts_with($path, 'consultas/') => preg_replace('#^consultas/#', 'consulta/', $path),
                str_starts_with($path, 'consulta/') => preg_replace('#^consulta/#', 'consultas/', $path),
                str_starts_with($path, 'exames/') => preg_replace('#^exames/#', 'exame/', $path),
                str_starts_with($path, 'exame/') => preg_replace('#^exame/#', 'exames/', $path),
                str_starts_with($path, 'combos/') => preg_replace('#^combos/#', 'combo/', $path),
                str_starts_with($path, 'combo/') => preg_replace('#^combo/#', 'combos/', $path),
                str_starts_with($path, 'terapias/') => preg_replace('#^terapias/#', 'terapia/', $path),
                str_starts_with($path, 'terapia/') => preg_replace('#^terapia/#', 'terapias/', $path),
                str_starts_with($path, 'odontologia/') => preg_replace('#^odontologia/#', 'odontologias/', $path),
                str_starts_with($path, 'odontologias/') => preg_replace('#^odontologias/#', 'odontologia/', $path),
                str_starts_with($path, 'unidades/') => preg_replace('#^unidades/#', 'unidade/', $path),
                str_starts_with($path, 'unidade/') => preg_replace('#^unidade/#', 'unidades/', $path),
                ! str_contains($path, '/') => 'unidades/'.$path,
                default => null,
            };

            if ($altPath) {
                $slugRecord = Slug::where('path', $altPath)
                    ->where('is_active', true)
                    ->first();
            }
        }

        if (! $slugRecord || ! $slugRecord->sluggable) {
            $cleanPath = trim($path, '/');
            $withoutPrefix = preg_replace('#^unidades?/#', '', $cleanPath);
            $withoutUnit = preg_replace('#^unidades?[-_]?#', '', (string) $withoutPrefix);

            $possibleUnitSlugs = array_values(array_unique([
                $cleanPath,
                'unidades/'.$cleanPath,
                'unidade/'.$cleanPath,
                $withoutPrefix,
                'unidades/'.$withoutPrefix,
                $withoutUnit,
                'unidades/'.$withoutUnit,
            ]));

            $unit = ClinicUnit::whereIn('slug', $possibleUnitSlugs)->first();

            if ($unit && $unit->is_active) {
                $canonicalSlug = trim((string) $unit->slug, '/');
                $unit->slugRecord()->updateOrCreate(
                    ['sluggable_type' => ClinicUnit::class, 'sluggable_id' => $unit->id],
                    ['path' => $canonicalSlug, 'is_active' => true]
                );

                if ($cleanPath !== $canonicalSlug) {
                    return redirect('/'.$canonicalSlug, 301);
                }

                $model = $unit;
            } else {
                abort(404);
            }
        } else {
            $model = $slugRecord->sluggable;
        }

        $settings = SiteSetting::first();

        if (! ($settings->benefit_card_enabled ?? true)) {
            if ($model instanceof BenefitCardPlan || ($model instanceof Page && $model->slug === 'cartao-de-beneficios')) {
                abort(404);
            }
        }

        if (! ($settings->consultations_enabled ?? true)) {
            if ($model instanceof Consultation || ($model instanceof Page && $model->slug === 'consultas')) {
                abort(404);
            }
        }

        if (! ($settings->exams_enabled ?? true)) {
            if ($model instanceof Exam || ($model instanceof Page && $model->slug === 'exames')) {
                abort(404);
            }
        }

        if (! ($settings->therapies_enabled ?? true)) {
            if ($model instanceof Therapy || ($model instanceof Page && $model->slug === 'terapias')) {
                abort(404);
            }
        }

        if (! ($settings->dentistry_enabled ?? true)) {
            if ($model instanceof Dentistry || ($model instanceof Page && $model->slug === 'odontologia')) {
                abort(404);
            }
        }

        if (! ($settings->combos_enabled ?? true)) {
            if ($model instanceof Combo || ($model instanceof Page && $model->slug === 'combos')) {
                abort(404);
            }
        }

        if (! ($settings->team_enabled ?? true)) {
            if ($model instanceof TeamMember || ($model instanceof Page && $model->slug === 'equipe')) {
                abort(404);
            }
        }

        if (! ($settings->online_booking_enabled ?? true)) {
            if ($model instanceof Page && $model->slug === 'agendamento-online') {
                abort(404);
            }
        }

        if (! ($settings->units_enabled ?? true)) {
            if ($model instanceof ClinicUnit || ($model instanceof Page && $model->slug === 'unidades')) {
                abort(404);
            }
        }

        // 3. Resolução por tipo de modelo polimórfico
        if ($model instanceof Page) {
            return match ($model->slug) {
                'home' => redirect('/'),
                'sobre' => app(SiteController::class)->about(),
                'consultas' => app(SiteController::class)->consultations($request),
                'exames' => app(SiteController::class)->exams($request),
                'terapias' => app(SiteController::class)->therapies($request),
                'odontologia' => app(SiteController::class)->dentistry($request),
                'combos' => app(SiteController::class)->combos(),
                'equipe' => app(SiteController::class)->team(),
                'agendamento-online' => app(AppointmentController::class)->index(),
                'blog' => app(SiteController::class)->blog($request),
                'cartao-de-beneficios' => app(SiteController::class)->benefitCard(),
                'contato' => app(SiteController::class)->contact(),
                'unidades' => app(SiteController::class)->units($request),
                default => view('site.page-detail', compact('settings', 'model')),
            };
        }

        if ($model instanceof ClinicUnit) {
            if (! $model->is_active) {
                abort(404);
            }

            $professionals = $model->getActiveProfessionals();

            return view('site.clinic-unit-detail', compact('settings', 'model', 'professionals'));
        }

        if ($model instanceof Consultation) {
            return view('site.consultation-detail', compact('settings', 'model'));
        }

        if ($model instanceof Exam) {
            return view('site.exam-detail', compact('settings', 'model'));
        }

        if ($model instanceof Therapy) {
            return view('site.therapy-detail', compact('settings', 'model'));
        }

        if ($model instanceof Dentistry) {
            return view('site.dentistry-detail', compact('settings', 'model'));
        }

        if ($model instanceof Combo) {
            return view('site.combo-detail', compact('settings', 'model'));
        }

        if ($model instanceof TeamMember) {
            return view('site.team-member-detail', compact('settings', 'model'));
        }

        if ($model instanceof BenefitCardPlan) {
            return view('site.benefit-plan-detail', compact('settings', 'model'));
        }

        if ($model instanceof BlogPost) {
            return view('site.blog-post-detail', compact('settings', 'model'));
        }

        if ($model instanceof LegalPage) {
            return view('site.legal-page', compact('settings', 'model'));
        }

        abort(404);
    }
}
