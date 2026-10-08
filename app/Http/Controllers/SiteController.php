<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\BenefitLeadStatus;
use App\Enums\PublishStatus;
use App\Models\Banner;
use App\Models\BenefitCardLead;
use App\Models\BenefitCardPlan;
use App\Models\Combo;
use App\Models\Consultation;
use App\Models\ContactMessage;
use App\Models\Exam;
use App\Models\Page;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Services\TurnstileService;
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
            ->take(6)
            ->get();

        $exams = Exam::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(6)
            ->get();

        $combos = Combo::with('items')
            ->where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(3)
            ->get();

        $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('order')
            ->take(4)
            ->get();

        $testimonials = Testimonial::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(3)
            ->get();

        $partners = Partner::where('is_active', true)
            ->orderBy('order')
            ->get();

        $benefitPlans = BenefitCardPlan::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->take(2)
            ->get();

        return view('site.home', compact(
            'settings',
            'page',
            'banners',
            'consultations',
            'exams',
            'combos',
            'teamMembers',
            'testimonials',
            'partners',
            'benefitPlans'
        ));
    }

    public function about(): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'sobre')->first();
        $teamMembers = TeamMember::where('is_active', true)->orderBy('order')->get();

        return view('site.about', compact('settings', 'page', 'teamMembers'));
    }

    public function consultations(Request $request): View
    {
        $settings = SiteSetting::current();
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

    public function exams(Request $request): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'exames')->first();

        $query = Exam::where('status', PublishStatus::Published);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('preparation', 'like', "%{$search}%");
            });
        }

        $exams = $query->orderBy('order')->paginate(12)->withQueryString();

        return view('site.exams', compact('settings', 'page', 'exams'));
    }

    public function combos(): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'combos')->first();

        $combos = Combo::with('items')
            ->where('status', PublishStatus::Published)
            ->orderBy('order')
            ->get();

        return view('site.combos', compact('settings', 'page', 'combos'));
    }

    public function team(): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'equipe')->first();

        $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('site.team', compact('settings', 'page', 'teamMembers'));
    }

    public function benefitCard(): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'cartao-de-beneficios')->first();

        $plans = BenefitCardPlan::where('status', PublishStatus::Published)
            ->orderBy('order')
            ->get();

        return view('site.benefit-card', compact('settings', 'page', 'plans'));
    }

    public function submitBenefitLead(Request $request, TurnstileService $turnstile): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'plan_id' => ['nullable', 'exists:benefit_card_plans,id'],
            'message' => ['nullable', 'string', 'max:1000'],
            'consent' => ['required', 'accepted'],
            'cf-turnstile-response' => ['nullable', 'string'],
        ], [
            'consent.accepted' => 'É necessário concordar com a política de privacidade para enviar a solicitação.',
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

        return view('site.contact', compact('settings', 'page'));
    }

    public function submitContact(Request $request, TurnstileService $turnstile): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'consent' => ['required', 'accepted'],
            'cf-turnstile-response' => ['nullable', 'string'],
        ], [
            'consent.accepted' => 'É necessário concordar com a política de privacidade para enviar a mensagem.',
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
            'is_read' => false,
            'consent_at' => now(),
            'consent_text' => 'Concordou com o tratamento dos dados informados para resposta ao contato.',
            'ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        return back()->with('success', 'Mensagem enviada com sucesso! Em breve retornaremos seu contato.');
    }

    public function blog(): View
    {
        $settings = SiteSetting::current();
        $page = Page::where('slug', 'blog')->first();

        return view('site.blog', compact('settings', 'page'));
    }
}
