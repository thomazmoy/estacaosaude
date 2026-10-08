<?php

declare(strict_types=1);

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SlugController;
use Illuminate\Support\Facades\Route;

// 1. Rota Principal
Route::get('/', [SiteController::class, 'home'])->name('home');

// 2. Páginas Institucionais Canônicas
Route::get('/sobre', [SiteController::class, 'about'])->name('sobre');
Route::get('/consultas', [SiteController::class, 'consultations'])->name('consultas');
Route::get('/exames', [SiteController::class, 'exams'])->name('exames');
Route::get('/combos', [SiteController::class, 'combos'])->name('combos');
Route::get('/equipe', [SiteController::class, 'team'])->name('equipe');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');

// 3. Cartão de Benefícios
Route::get('/cartao-de-beneficios', [SiteController::class, 'benefitCard'])->name('cartao-de-beneficios');
Route::post('/cartao-de-beneficios/lead', [SiteController::class, 'submitBenefitLead'])->name('cartao-de-beneficios.lead');

// 4. Contatos & Localização
Route::get('/contato', [SiteController::class, 'contact'])->name('contato');
Route::post('/contato', [SiteController::class, 'submitContact'])->name('contato.submit');

// 5. Agendamento Online em Tempo Real
Route::get('/agendamento-online', [AppointmentController::class, 'index'])->name('agendamento');
Route::get('/agendamento/horarios-disponiveis', [AppointmentController::class, 'availableSlots'])->name('agendamento.slots');
Route::post('/agendamento/reservar', [AppointmentController::class, 'store'])->name('agendamento.store');
Route::get('/agendamento/confirmado', [AppointmentController::class, 'confirmed'])->name('agendamento.confirmado');
Route::get('/agendamento/cancelar/{token}', [AppointmentController::class, 'cancel'])->name('agendamento.cancel');

// 6. SEO Técnico: Sitemap XML e Robots.txt
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// 7. Catch-All Dinâmico via Slugs e Redirects 301
Route::get('{path}', [SlugController::class, 'resolve'])->where('path', '.*');
