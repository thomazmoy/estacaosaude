<?php

declare(strict_types=1);

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\FinanceReceiptController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SlugController;
use Illuminate\Support\Facades\Route;

// 1. Rota Principal
Route::get('/', [SiteController::class, 'home'])->name('home');

// 2. Páginas Institucionais Canônicas
Route::get('/sobre', [SiteController::class, 'about'])->name('sobre');
Route::get('/consultas', [SiteController::class, 'consultations'])->name('consultas');
Route::get('/consulta-online', [SiteController::class, 'onlineConsultations'])->name('consulta-online');
Route::get('/exames', [SiteController::class, 'exams'])->name('exames');
Route::get('/terapias', [SiteController::class, 'therapies'])->name('terapias');
Route::get('/odontologia', [SiteController::class, 'dentistry'])->name('odontologia');
Route::get('/combos', [SiteController::class, 'combos'])->name('combos');
Route::get('/equipe', [SiteController::class, 'team'])->name('equipe');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');

// 3. Cartão de Benefícios
Route::get('/cartao-de-beneficios', [SiteController::class, 'benefitCard'])->name('cartao-de-beneficios');
Route::post('/cartao-de-beneficios/lead', [SiteController::class, 'submitBenefitLead'])->name('cartao-de-beneficios.lead');

// 4. Contatos & Localização
Route::get('/contato', [SiteController::class, 'contact'])->name('contato');
Route::post('/contato', [SiteController::class, 'submitContact'])->name('contato.submit');
Route::get('/unidades', [SiteController::class, 'units'])->name('unidades');

// 5. Busca Geral de Atendimentos
Route::get('/busca', [SiteController::class, 'search'])->name('busca');
Route::get('/busca/sugestoes', [SiteController::class, 'searchSuggestions'])->name('busca.sugestoes');

// 6. Agendamento Online em Tempo Real
Route::get('/agendamento-online', [AppointmentController::class, 'index'])->name('agendamento');
Route::get('/agendamento/convenios', [AppointmentController::class, 'getConvenios'])->name('agendamento.convenios');
Route::get('/agendamento/atendimentos', [AppointmentController::class, 'getAtendimentos'])->name('agendamento.atendimentos');
Route::get('/agendamento/profissionais', [AppointmentController::class, 'getProfessionals'])->name('agendamento.profissionais');
Route::get('/agendamento/horarios-disponiveis', [AppointmentController::class, 'availableSlots'])->name('agendamento.slots');
Route::post('/agendamento/reservar', [AppointmentController::class, 'store'])->name('agendamento.store');
Route::get('/agendamento/confirmado/{code?}', [AppointmentController::class, 'confirmed'])->name('agendamento.confirmado');
Route::get('/agendamento/confirmar/{token}', [AppointmentController::class, 'showConfirm'])->name('agendamento.confirmar');
Route::post('/agendamento/confirmar/{token}', [AppointmentController::class, 'confirm'])
    ->middleware('throttle:10,1')
    ->name('agendamento.confirmar.submit');
Route::get('/agendamento/cancelar/{token}', [AppointmentController::class, 'cancel'])->name('agendamento.cancel');

// 6. SEO Técnico: Sitemap XML e Robots.txt
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// 7. Comprovantes e Recibos Financeiros (Acesso Autenticado & Autorizado)
Route::middleware(['auth'])->prefix('admin/finance')->group(function (): void {
    Route::get('/payments/{payment}/receipt', [FinanceReceiptController::class, 'print'])
        ->name('finance.payments.receipt.print');
    Route::get('/payments/{payment}/receipt/pdf', [FinanceReceiptController::class, 'pdf'])
        ->name('finance.payments.receipt.pdf');
});

// 8. Catch-All Dinâmico via Slugs e Redirects 301
Route::get('{path}', [SlugController::class, 'resolve'])->where('path', '.*');
