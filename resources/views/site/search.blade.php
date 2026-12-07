@extends('layouts.site')

@section('title', 'Busca por: ' . ($q ?: 'Atendimentos') . ' | ' . $settings->clinic_name)
@section('meta_description', 'Resultados da busca por atendimentos médicos, exames laboratoriais, terapias e odontologia na ' . $settings->clinic_name)

@section('content')
    <div class="bg-gradient-to-b from-slate-100 to-surface py-12 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex text-xs text-ink-muted mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2">
                    <li><a href="{{ route('home') }}" class="hover:text-brand">Início</a></li>
                    <li><span class="text-slate-400">/</span></li>
                    <li class="text-ink font-semibold">Busca de Atendimentos</li>
                </ol>
            </nav>

            <h1 class="text-3xl font-extrabold text-ink tracking-tight">
                @if($q)
                    Resultados para <span class="text-brand">"{{ $q }}"</span>
                @else
                    Buscar Atendimentos
                @endif
            </h1>
            <p class="mt-2 text-ink-muted text-sm">
                Encontrados <strong class="text-ink">{{ $totalResults }}</strong> atendimento(s) disponíveis na {{ $settings->clinic_name }}.
            </p>

            {{-- Formulário de Refinamento de Busca --}}
            @php
                $pageSearchTerms = [];
                if ($settings->consultations_enabled ?? true) { $pageSearchTerms[] = 'consulta'; }
                if ($settings->exams_enabled ?? true) { $pageSearchTerms[] = 'exame'; }
                if ($settings->therapies_enabled ?? true) { $pageSearchTerms[] = 'terapia'; }
                if ($settings->dentistry_enabled ?? true) { $pageSearchTerms[] = 'odonto'; }
                if ($settings->combos_enabled ?? true) { $pageSearchTerms[] = 'combo'; }

                if (count($pageSearchTerms) > 1) {
                    $lastPageTerm = array_pop($pageSearchTerms);
                    $pageSearchPlaceholder = 'Digite o nome de ' . implode(', ', $pageSearchTerms) . ' ou ' . $lastPageTerm . '...';
                } elseif (count($pageSearchTerms) === 1) {
                    $pageSearchPlaceholder = 'Digite o nome de ' . $pageSearchTerms[0] . '...';
                } else {
                    $pageSearchPlaceholder = 'Digite o que procura...';
                }
            @endphp
            <form action="{{ route('busca') }}" method="GET" class="mt-6 max-w-2xl flex gap-2">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="q" value="{{ $q }}" placeholder="{{ $pageSearchPlaceholder }}" class="w-full pl-10 pr-4 py-3 bg-surface border border-line rounded-xl text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 shadow-xs">
                </div>
                <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-semibold px-6 py-3 rounded-xl text-sm shadow-xs transition-colors">
                    Buscar
                </button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($totalResults === 0)
            <div class="text-center py-16 bg-surface rounded-2xl border border-line p-8 max-w-xl mx-auto">
                <div class="w-16 h-16 bg-sky-50 text-brand rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-ink mb-2">Nenhum atendimento encontrado</h2>
                <p class="text-sm text-ink-muted mb-6">Não localizamos nenhum procedimento correspondente à busca. Tente buscar por palavras-chave mais genéricas ou navegue pelas nossas categorias.</p>
                <div class="flex flex-wrap justify-center gap-2">
                    @if($settings->consultations_enabled ?? true)
                        <a href="{{ route('consultas') }}" class="px-4 py-2 bg-surface-muted hover:bg-sky-50 hover:text-brand rounded-lg text-xs font-medium text-ink transition-colors">Consultas Médicas</a>
                    @endif
                    @if($settings->exams_enabled ?? true)
                        <a href="{{ route('exames') }}" class="px-4 py-2 bg-surface-muted hover:bg-sky-50 hover:text-brand rounded-lg text-xs font-medium text-ink transition-colors">Exames Médicos</a>
                    @endif
                    @if($settings->therapies_enabled ?? true)
                        <a href="{{ route('terapias') }}" class="px-4 py-2 bg-surface-muted hover:bg-sky-50 hover:text-brand rounded-lg text-xs font-medium text-ink transition-colors">Terapias</a>
                    @endif
                    @if($settings->dentistry_enabled ?? true)
                        <a href="{{ route('odontologia') }}" class="px-4 py-2 bg-surface-muted hover:bg-sky-50 hover:text-brand rounded-lg text-xs font-medium text-ink transition-colors">Odontologia</a>
                    @endif
                    @if($settings->combos_enabled ?? true)
                        <a href="{{ route('combos') }}" class="px-4 py-2 bg-surface-muted hover:bg-sky-50 hover:text-brand rounded-lg text-xs font-medium text-ink transition-colors">Combos Promocionais</a>
                    @endif
                    @if(!($settings->consultations_enabled ?? true) && !($settings->exams_enabled ?? true) && !($settings->therapies_enabled ?? true) && !($settings->dentistry_enabled ?? true) && !($settings->combos_enabled ?? true))
                        <a href="{{ route('home') }}" class="px-4 py-2 bg-surface-muted hover:bg-sky-50 hover:text-brand rounded-lg text-xs font-medium text-ink transition-colors">Página Inicial</a>
                        <a href="{{ route('contato') }}" class="px-4 py-2 bg-surface-muted hover:bg-sky-50 hover:text-brand rounded-lg text-xs font-medium text-ink transition-colors">Fale Conosco</a>
                    @endif
                </div>
            </div>
        @else
            <div class="space-y-12">
                {{-- Consultas --}}
                @if(($settings->consultations_enabled ?? true) && $consultations->isNotEmpty())
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-line mb-6">
                            <h2 class="text-xl font-bold text-ink flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                                Consultas Médicas ({{ $consultations->count() }})
                            </h2>
                            <a href="{{ route('consultas') }}" class="text-xs font-semibold text-brand hover:underline">Ver todas as consultas &rarr;</a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($consultations as $item)
                                <div class="bg-surface rounded-2xl border border-line p-5 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[11px] font-semibold text-brand-strong bg-sky-50 px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ $item->specialty ?: 'Consulta' }}</span>
                                        </div>
                                        <h3 class="text-base font-bold text-ink hover:text-brand transition-colors">
                                            <a href="{{ url($item->slug) }}">{{ $item->title }}</a>
                                        </h3>
                                        @if(($settings->show_prices_on_site ?? true) && ($settings->show_consultation_prices ?? true) && ($item->show_price ?? true))
                                            <x-site.price-box class="mt-3" :compact="true" :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price" />
                                        @endif
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-line flex items-center justify-between">
                                        <a href="{{ url($item->slug) }}" class="text-xs font-semibold text-brand hover:text-brand-strong">Detalhes &rarr;</a>
                                        @php
                                            $searchBookingUrl = ($settings->online_booking_enabled ?? true)
                                                ? route('agendamento')
                                                : $settings->getWhatsappAppointmentUrl(serviceName: $item->title);
                                            $searchTarget = '_blank';
                                        @endphp
                                        <a href="{{ $searchBookingUrl }}" target="{{ $searchTarget }}" @if($searchTarget === '_blank') rel="noopener noreferrer" @endif class="inline-flex items-center gap-1.5 px-3 py-1.5 {{ ($settings->online_booking_enabled ?? true) ? 'bg-sky-600 hover:bg-sky-700' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white rounded-lg text-xs font-semibold transition-colors">
                                            @if(! ($settings->online_booking_enabled ?? true))
                                                <x-site.whatsapp-icon class="w-3.5 h-3.5 text-white" />
                                            @endif
                                            <span>Agendar</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Exames --}}
                @if(($settings->exams_enabled ?? true) && $exams->isNotEmpty())
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-line mb-6">
                            <h2 class="text-xl font-bold text-ink flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                                Exames Médicos ({{ $exams->count() }})
                            </h2>
                            <a href="{{ route('exames') }}" class="text-xs font-semibold text-purple-600 hover:underline">Ver todos os exames &rarr;</a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($exams as $item)
                                <div class="bg-surface rounded-2xl border border-line p-5 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[11px] font-semibold text-purple-700 bg-purple-50 px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ $item->specialty ?: 'Exame' }}</span>
                                        </div>
                                        <h3 class="text-base font-bold text-ink hover:text-purple-600 transition-colors">
                                            <a href="{{ url($item->slug) }}">{{ $item->title }}</a>
                                        </h3>
                                        @if(($settings->show_prices_on_site ?? true) && ($settings->show_exam_prices ?? true) && ($item->show_price ?? true))
                                            <x-site.price-box class="mt-3" :compact="true" :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price" />
                                        @endif
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-line flex items-center justify-between">
                                        <a href="{{ url($item->slug) }}" class="text-xs font-semibold text-purple-600 hover:text-purple-700">Detalhes &rarr;</a>
                                        @php
                                            $searchBookingUrl = ($settings->online_booking_enabled ?? true)
                                                ? route('agendamento')
                                                : $settings->getWhatsappAppointmentUrl(serviceName: $item->title);
                                            $searchTarget = '_blank';
                                        @endphp
                                        <a href="{{ $searchBookingUrl }}" target="{{ $searchTarget }}" @if($searchTarget === '_blank') rel="noopener noreferrer" @endif class="inline-flex items-center gap-1.5 px-3 py-1.5 {{ ($settings->online_booking_enabled ?? true) ? 'bg-sky-600 hover:bg-sky-700' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white rounded-lg text-xs font-semibold transition-colors">
                                            @if(! ($settings->online_booking_enabled ?? true))
                                                <x-site.whatsapp-icon class="w-3.5 h-3.5 text-white" />
                                            @endif
                                            <span>Agendar</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Terapias --}}
                @if(($settings->therapies_enabled ?? true) && $therapies->isNotEmpty())
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-line mb-6">
                            <h2 class="text-xl font-bold text-ink flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                                Terapias Especializadas ({{ $therapies->count() }})
                            </h2>
                            <a href="{{ route('terapias') }}" class="text-xs font-semibold text-emerald-600 hover:underline">Ver todas as terapias &rarr;</a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($therapies as $item)
                                <div class="bg-surface rounded-2xl border border-line p-5 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ $item->specialty ?: 'Terapia' }}</span>
                                        </div>
                                        <h3 class="text-base font-bold text-ink hover:text-emerald-600 transition-colors">
                                            <a href="{{ url($item->slug) }}">{{ $item->title }}</a>
                                        </h3>
                                        @if(($settings->show_prices_on_site ?? true) && ($settings->show_therapy_prices ?? true) && ($item->show_price ?? true))
                                            <x-site.price-box class="mt-3" :compact="true" :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price" />
                                        @endif
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-line flex items-center justify-between">
                                        <a href="{{ url($item->slug) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Detalhes &rarr;</a>
                                        @php
                                            $searchBookingUrl = ($settings->online_booking_enabled ?? true)
                                                ? route('agendamento')
                                                : $settings->getWhatsappAppointmentUrl(serviceName: $item->title);
                                            $searchTarget = '_blank';
                                        @endphp
                                        <a href="{{ $searchBookingUrl }}" target="{{ $searchTarget }}" @if($searchTarget === '_blank') rel="noopener noreferrer" @endif class="inline-flex items-center gap-1.5 px-3 py-1.5 {{ ($settings->online_booking_enabled ?? true) ? 'bg-sky-600 hover:bg-sky-700' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white rounded-lg text-xs font-semibold transition-colors">
                                            @if(! ($settings->online_booking_enabled ?? true))
                                                <x-site.whatsapp-icon class="w-3.5 h-3.5 text-white" />
                                            @endif
                                            <span>Agendar</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Odontologia --}}
                @if(($settings->dentistry_enabled ?? true) && $dentistries->isNotEmpty())
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-line mb-6">
                            <h2 class="text-xl font-bold text-ink flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-teal-500"></span>
                                Odontologia ({{ $dentistries->count() }})
                            </h2>
                            <a href="{{ route('odontologia') }}" class="text-xs font-semibold text-teal-600 hover:underline">Ver todos os procedimentos &rarr;</a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($dentistries as $item)
                                <div class="bg-surface rounded-2xl border border-line p-5 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[11px] font-semibold text-teal-700 bg-teal-50 px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ $item->specialty ?: 'Odonto' }}</span>
                                        </div>
                                        <h3 class="text-base font-bold text-ink hover:text-teal-600 transition-colors">
                                            <a href="{{ url($item->slug) }}">{{ $item->title }}</a>
                                        </h3>
                                        @if(($settings->show_prices_on_site ?? true) && ($settings->show_dentistry_prices ?? true) && ($item->show_price ?? true))
                                            <x-site.price-box class="mt-3" :compact="true" :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price" />
                                        @endif
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-line flex items-center justify-between">
                                        <a href="{{ url($item->slug) }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Detalhes &rarr;</a>
                                        @php
                                            $searchBookingUrl = ($settings->online_booking_enabled ?? true)
                                                ? route('agendamento')
                                                : $settings->getWhatsappAppointmentUrl(serviceName: $item->title);
                                            $searchTarget = '_blank';
                                        @endphp
                                        <a href="{{ $searchBookingUrl }}" target="{{ $searchTarget }}" @if($searchTarget === '_blank') rel="noopener noreferrer" @endif class="inline-flex items-center gap-1.5 px-3 py-1.5 {{ ($settings->online_booking_enabled ?? true) ? 'bg-sky-600 hover:bg-sky-700' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white rounded-lg text-xs font-semibold transition-colors">
                                            @if(! ($settings->online_booking_enabled ?? true))
                                                <x-site.whatsapp-icon class="w-3.5 h-3.5 text-white" />
                                            @endif
                                            <span>Agendar</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Combos --}}
                @if(($settings->combos_enabled ?? true) && $combos->isNotEmpty())
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-line mb-6">
                            <h2 class="text-xl font-bold text-ink flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                                Combos Promocionais ({{ $combos->count() }})
                            </h2>
                            <a href="{{ route('combos') }}" class="text-xs font-semibold text-amber-600 hover:underline">Ver todos os combos &rarr;</a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($combos as $item)
                                <div class="bg-surface rounded-2xl border border-line p-5 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ $item->specialty ?: 'Combo Especial' }}</span>
                                        </div>
                                        <h3 class="text-base font-bold text-ink hover:text-amber-600 transition-colors">
                                            <a href="{{ url($item->slug) }}">{{ $item->title }}</a>
                                        </h3>
                                        @if(($settings->show_prices_on_site ?? true) && ($settings->show_combo_prices ?? true) && ($item->show_price ?? true))
                                            <x-site.price-box class="mt-3" :compact="true" :price="$item->price" :original-price="$item->original_price" :benefit-card-price="$item->benefit_card_price" :convenio-price="$item->convenio_price" />
                                        @endif
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-line flex items-center justify-between">
                                        <a href="{{ url($item->slug) }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Detalhes &rarr;</a>
                                        @php
                                            $searchBookingUrl = ($settings->online_booking_enabled ?? true)
                                                ? route('agendamento')
                                                : $settings->getWhatsappAppointmentUrl(serviceName: $item->title);
                                            $searchTarget = '_blank';
                                        @endphp
                                        <a href="{{ $searchBookingUrl }}" target="{{ $searchTarget }}" @if($searchTarget === '_blank') rel="noopener noreferrer" @endif class="inline-flex items-center gap-1.5 px-3 py-1.5 {{ ($settings->online_booking_enabled ?? true) ? 'bg-sky-600 hover:bg-sky-700' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white rounded-lg text-xs font-semibold transition-colors">
                                            @if(! ($settings->online_booking_enabled ?? true))
                                                <x-site.whatsapp-icon class="w-3.5 h-3.5 text-white" />
                                            @endif
                                            <span>Agendar</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection
