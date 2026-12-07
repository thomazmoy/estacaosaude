<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\BenefitLeadStatus;
use App\Enums\ContactMessageStatus;
use App\Enums\PublishStatus;
use App\Models\Banner;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\ClinicUnit;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\ContactMessage;
use App\Models\Convenio;
use App\Models\Dentistry;
use App\Models\Exam;
use App\Models\Page;
use App\Models\Professional;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Therapy;
use App\Services\TurnstileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'home')->first();

        $banners = Banner::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->get();

        $consultations = Consultation::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(10)
            ->get();

        $exams = Exam::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(10)
            ->get();

        $therapies = Therapy::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(10)
            ->get();

        $dentistries = Dentistry::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(10)
            ->get();

        $combos = Combo::with('items')
            ->where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(10)
            ->get();

        $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('order')
            ->take(4)
            ->get();

        $testimonials = Testimonial::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->get();

        $convenios = ($settings->convenios_enabled ?? true)
            ? Convenio::where('is_active', true)->orderBy('order')->orderBy('name')->get()
            : collect();

        $benefitPlans = BenefitCardPlan::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(2)
            ->get();

        $activeUnits = ClinicUnit::activeForSite($settings);
        $hasUnits = $activeUnits->isNotEmpty();

        return view('site.home', compact(
            'settings',
            'page',
            'banners',
            'consultations',
            'exams',
            'therapies',
            'dentistries',
            'combos',
            'teamMembers',
            'testimonials',
            'convenios',
            'benefitPlans',
            'activeUnits',
            'hasUnits'
        ));
    }

    public function about(): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'sobre')->first();
        $teamMembers = TeamMember::where('is_active', true)->orderBy('order')->get();
        $activeUnits = ClinicUnit::activeForSite($settings);
        $hasUnits = $activeUnits->isNotEmpty();

        return view('site.about', compact('settings', 'page', 'teamMembers', 'activeUnits', 'hasUnits'));
    }

    public function consultations(Request $request): View
    {
        $settings = SiteSetting::current();

        if (! ($settings->consultations_enabled ?? true)) {
            abort(404);
        }

        $page = Page::where('slug', 'consultas')->first();

        $query = Consultation::where('status', PublishStatus::Published);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        $consultations = $query->orderBy('order')->paginate(12)->withQueryString();

        return view('site.consultations', compact('settings', 'page', 'consultations'));
    }

    public function onlineConsultations(): View
    {
        $settings = SiteSetting::current();

        if (! ($settings->telemedicine_enabled ?? true)) {
            abort(404);
        }

        $page = Page::where('slug', 'consulta-online')->first();

        $onlineProfessionalConsultationIds = Professional::with('bookables')
            ->availableForOnlineBooking()
            ->forModality('online')
            ->get()
            ->flatMap(function (Professional $p): array {
                $ids = [];
                $pCat = $p->category?->value ?? (string) $p->category;
                if ($pCat === 'consultation' && $p->bookable_id) {
                    $ids[] = (int) $p->bookable_id;
                }
                foreach ($p->bookables as $b) {
                    if ($b->bookable_type === 'consultation') {
                        $ids[] = (int) $b->bookable_id;
                    }
                }

                return $ids;
            })
            ->unique()
            ->values()
            ->all();

        $consultations = Consultation::where('status', PublishStatus::Published)
            ->where(function ($q) use ($onlineProfessionalConsultationIds): void {
                $q->where('telemedicine_available', true);
                if (! empty($onlineProfessionalConsultationIds)) {
                    $q->orWhereIn('id', $onlineProfessionalConsultationIds);
                }
            })
            ->orderBy('order')
            ->get();

        return view('site.online-consultations', compact('settings', 'page', 'consultations'));
    }

    public function exams(Request $request): View
    {
        $settings = SiteSetting::current();

        if (! ($settings->exams_enabled ?? true)) {
            abort(404);
        }

        $page = Page::where('slug', 'exames')->first();

        $query = Exam::where('status', PublishStatus::Published);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('preparation', 'like', "%{$search}%");
            });
        }

        $exams = $query->orderBy('order')->paginate(12)->withQueryString();

        return view('site.exams', compact('settings', 'page', 'exams'));
    }

    public function combos(Request $request): View
    {
        $settings = SiteSetting::current();

        if (! ($settings->combos_enabled ?? true)) {
            abort(404);
        }

        $page = Page::where('slug', 'combos')->first();

        $query = Combo::with('items')
            ->where('status', PublishStatus::Published);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        $combos = $query->orderBy('order')->get();

        return view('site.combos', compact('settings', 'page', 'combos'));
    }

    public function team(): View
    {
        $settings = SiteSetting::current();

        if (! ($settings->team_enabled ?? true)) {
            abort(404);
        }

        $page = Page::where('slug', 'equipe')->first();

        $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('site.team', compact('settings', 'page', 'teamMembers'));
    }

    public function benefitCard(): View
    {
        $settings = SiteSetting::current();

        if (! ($settings->benefit_card_enabled ?? true)) {
            abort(404);
        }

        $page = Page::where('slug', 'cartao-de-beneficios')->first();

        $plans = BenefitCardPlan::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->get();

        return view('site.benefit-card', compact('settings', 'page', 'plans'));
    }

    public function submitBenefitLead(Request $request, TurnstileService $turnstile): RedirectResponse
    {
        $settings = SiteSetting::current();

        if (! ($settings->benefit_card_enabled ?? true)) {
            abort(404);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'plan_id' => ['required', 'exists:benefit_card_plans,id'],
            'message' => ['nullable', 'string', 'max:1000'],
            'consent' => ['required', 'accepted'],
            'cf-turnstile-response' => ['nullable', 'string'],
        ], [
            'consent.accepted' => 'É necessário concordar com a política de privacidade para enviar a solicitação.',
            'plan_id.required' => 'Por favor, selecione um plano de interesse.',
            'plan_id.exists' => 'O plano selecionado é inválido.',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Por favor, informe um endereço de e-mail válido.',
            'phone.required' => 'O campo celular / WhatsApp é obrigatório.',
            'name.required' => 'O campo nome é obrigatório.',
        ]);

        if (! $turnstile->verify($request->input('cf-turnstile-response'), $request->ip())) {
            return back()->withInput()->withErrors([
                'turnstile' => 'Validação anti-spam falhou. Por favor, tente novamente.',
            ]);
        }

        BenefitCardLead::create([
            'plan_id' => $request->input('plan_id'),
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'message' => $request->input('message'),
            'status' => BenefitLeadStatus::New,
            'consent_at' => now(),
            'consent_text' => 'Concordou com o recebimento de contato para informações do cartão de benefícios.',
            'ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        return back()->with('success', 'Recebemos seu contato com sucesso! Nossa equipe entrará em contato em breve via WhatsApp ou telefone.');
    }

    public function contact(): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'contato')->first();
        $activeUnits = ClinicUnit::activeForSite($settings);
        $hasUnits = $activeUnits->isNotEmpty();

        return view('site.contact', compact('settings', 'page', 'activeUnits', 'hasUnits'));
    }

    public function units(Request $request): View
    {
        $settings = SiteSetting::current();

        if (! ClinicUnit::shouldDisplayOnSite($settings)) {
            abort(404);
        }

        $units = ClinicUnit::activeForSite($settings);

        if ($units->isEmpty()) {
            abort(404);
        }

        $page = Page::where('slug', 'unidades')->first();

        return view('site.units', compact('settings', 'page', 'units'));
    }

    public function submitContact(Request $request, TurnstileService $turnstile): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'consent' => ['required', 'accepted'],
            'cf-turnstile-response' => ['nullable', 'string'],
        ], [
            'consent.accepted' => 'É necessário concordar com a política de privacidade para enviar a mensagem.',
            'phone.required' => 'O campo celular / WhatsApp é obrigatório.',
            'subject.required' => 'O campo assunto é obrigatório.',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Por favor, informe um endereço de e-mail válido.',
            'name.required' => 'O campo nome é obrigatório.',
            'message.required' => 'O campo mensagem é obrigatório.',
        ]);

        if (! $turnstile->verify($request->input('cf-turnstile-response'), $request->ip())) {
            return back()->withInput()->withErrors([
                'turnstile' => 'Validação anti-spam falhou. Por favor, tente novamente.',
            ]);
        }

        ContactMessage::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'subject' => $request->input('subject'),
            'message' => $request->input('message'),
            'status' => ContactMessageStatus::New,
            'is_read' => false,
            'consent_at' => now(),
            'consent_text' => 'Concordou com o tratamento dos dados informados para resposta ao contato.',
            'ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        return back()->with('success', 'Mensagem enviada com sucesso! Em breve retornaremos seu contato.');
    }

    public function blog(Request $request): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'blog')->first();

        $query = BlogPost::where('status', PublishStatus::Published);
        $currentCategory = null;

        if ($categoriaParam = $request->input('categoria')) {
            $catRecord = BlogCategory::where('slug', $categoriaParam)
                ->orWhere('name', $categoriaParam)
                ->first();

            $targetCategoryName = $catRecord ? $catRecord->name : $categoriaParam;
            $currentCategory = $targetCategoryName;

            $query->where('category', $targetCategoryName);
        }

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $posts = $query->orderByDesc('published_at')->orderBy('order')->paginate(9)->withQueryString();
        $categories = BlogCategory::orderBy('order')->orderBy('name')->get();

        return view('site.blog', compact('settings', 'page', 'posts', 'currentCategory', 'categories'));
    }

    public function therapies(Request $request): View
    {
        $settings = SiteSetting::current();

        if (! ($settings->therapies_enabled ?? true)) {
            abort(404);
        }

        $page = Page::where('slug', 'terapias')->first();

        $query = Therapy::where('status', PublishStatus::Published);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        $therapies = $query->orderBy('order')->paginate(12)->withQueryString();

        return view('site.therapies', compact('settings', 'page', 'therapies'));
    }

    public function dentistry(Request $request): View
    {
        $settings = SiteSetting::current();

        if (! ($settings->dentistry_enabled ?? true)) {
            abort(404);
        }

        $page = Page::where('slug', 'odontologia')->first();

        $query = Dentistry::where('status', PublishStatus::Published);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        $dentistries = $query->orderBy('order')->paginate(12)->withQueryString();

        return view('site.dentistry', compact('settings', 'page', 'dentistries'));
    }

    public function searchSuggestions(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));

        if (mb_strlen($q) < 2) {
            return response()->json(['results' => [], 'total' => 0]);
        }

        $settings = SiteSetting::current();
        $globalShowPrices = (bool) ($settings->show_prices_on_site ?? true);
        $status = PublishStatus::Published;

        $consultations = ($settings->consultations_enabled ?? true) ? Consultation::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'type' => 'Consulta',
                'badge' => 'bg-sky-100 text-sky-700',
                'title' => $item->title,
                'subtitle' => $item->specialty ?: 'Consulta Médica',
                'url' => url($item->slug),
                'price' => ($globalShowPrices && ($settings->show_consultation_prices ?? true) && ($item->show_price ?? true)) ? $item->price : null,
            ]) : collect();

        $exams = ($settings->exams_enabled ?? true) ? Exam::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'type' => 'Exame',
                'badge' => 'bg-purple-100 text-purple-700',
                'title' => $item->title,
                'subtitle' => $item->specialty ?: 'Exame Laboratorial / Imagem',
                'url' => url($item->slug),
                'price' => ($globalShowPrices && ($settings->show_exam_prices ?? true) && ($item->show_price ?? true)) ? $item->price : null,
            ]) : collect();

        $therapies = ($settings->therapies_enabled ?? true) ? Therapy::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'type' => 'Terapia',
                'badge' => 'bg-emerald-100 text-emerald-700',
                'title' => $item->title,
                'subtitle' => $item->specialty ?: 'Terapia Especializada',
                'url' => url($item->slug),
                'price' => ($globalShowPrices && ($settings->show_therapy_prices ?? true) && ($item->show_price ?? true)) ? $item->price : null,
            ]) : collect();

        $dentistries = ($settings->dentistry_enabled ?? true) ? Dentistry::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'type' => 'Odontologia',
                'badge' => 'bg-teal-100 text-teal-700',
                'title' => $item->title,
                'subtitle' => $item->specialty ?: 'Procedimento Odontológico',
                'url' => url($item->slug),
                'price' => ($globalShowPrices && ($settings->show_dentistry_prices ?? true) && ($item->show_price ?? true)) ? $item->price : null,
            ]) : collect();

        $combos = ($settings->combos_enabled ?? true) ? Combo::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'type' => 'Combo',
                'badge' => 'bg-amber-100 text-amber-700',
                'title' => $item->title,
                'subtitle' => $item->specialty ?: 'Pacote Promocional',
                'url' => url($item->slug),
                'price' => ($globalShowPrices && ($settings->show_combo_prices ?? true) && ($item->show_price ?? true)) ? $item->price : null,
            ]) : collect();

        $results = $consultations
            ->concat($exams)
            ->concat($therapies)
            ->concat($dentistries)
            ->concat($combos)
            ->values();

        return response()->json([
            'results' => $results,
            'total' => $results->count(),
        ]);
    }

    public function search(Request $request): View
    {
        $settings = SiteSetting::current();
        $q = trim((string) $request->input('q', ''));
        $status = PublishStatus::Published;

        $consultations = ($q !== '' && ($settings->consultations_enabled ?? true)) ? Consultation::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })->get() : collect();

        $exams = ($q !== '' && ($settings->exams_enabled ?? true)) ? Exam::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })->get() : collect();

        $therapies = ($q !== '' && ($settings->therapies_enabled ?? true)) ? Therapy::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })->get() : collect();

        $dentistries = ($q !== '' && ($settings->dentistry_enabled ?? true)) ? Dentistry::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })->get() : collect();

        $combos = ($q !== '' && ($settings->combos_enabled ?? true)) ? Combo::where('status', $status)
            ->where(function ($query) use ($q): void {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('specialty', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            })->get() : collect();

        $totalResults = $consultations->count() + $exams->count() + $therapies->count() + $dentistries->count() + $combos->count();

        return view('site.search', compact(
            'settings',
            'q',
            'consultations',
            'exams',
            'therapies',
            'dentistries',
            'combos',
            'totalResults'
        ));
    }
}
