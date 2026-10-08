<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\BenefitCardPlan;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\Exam;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\SiteSetting;
use App\Models\Slug;
use App\Models\TeamMember;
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
            abort(404);
        }

        $model = $slugRecord->sluggable;

        if (! $model) {
            abort(404);
        }

        $settings = SiteSetting::current();

        // 3. Resolução por tipo de modelo polimórfico
        if ($model instanceof Page) {
            return match ($model->slug) {
                'home' => redirect('/'),
                'sobre' => app(SiteController::class)->about(),
                'consultas' => app(SiteController::class)->consultations($request),
                'exames' => app(SiteController::class)->exams($request),
                'combos' => app(SiteController::class)->combos(),
                'equipe' => app(SiteController::class)->team(),
                'agendamento-online' => app(AppointmentController::class)->index(),
                'blog' => app(SiteController::class)->blog(),
                'cartao-de-beneficios' => app(SiteController::class)->benefitCard(),
                'contato' => app(SiteController::class)->contact(),
                default => view('site.page-detail', compact('settings', 'model')),
            };
        }

        if ($model instanceof Consultation) {
            return view('site.consultation-detail', compact('settings', 'model'));
        }

        if ($model instanceof Exam) {
            return view('site.exam-detail', compact('settings', 'model'));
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

        abort(404);
    }
}
