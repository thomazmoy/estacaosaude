@extends('layouts.site')

@php
    $galleryImages = $page?->getClinicGalleryImages() ?? [];
    $heroImage = $page?->image_path
        ? asset('storage/' . ltrim($page->image_path, '/'))
        : (count($galleryImages) > 0 ? asset('storage/' . ltrim($galleryImages[0], '/')) : null);
@endphp

@section('content')
    {{-- 1. Cabeçalho / Hero da Página Sobre --}}
    <section class="bg-gradient-to-b from-surface to-page py-12 sm:py-16 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-ink-muted mb-4" aria-label="Navegação estrutural">
                <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Início</a>
                <span class="text-slate-300">/</span>
                <span class="text-ink font-semibold">Sobre Nós</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3 border border-line"
                      style="background-color: color-mix(in srgb, var(--brand-primary) 10%, var(--theme-surface)); color: var(--brand-primary);">
                    <span class="w-2 h-2 rounded-full animate-pulse" style="background-color: var(--brand-primary);"></span>
                    Quem Somos • Clínica Estação Saúde
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-ink tracking-tight leading-tight">
                    Cuidado médico de excelência, tecnologia e respeito à sua vida.
                </h1>
                <p class="text-base sm:text-lg text-ink-muted mt-4 leading-relaxed">
                    Dedicados à promoção da saúde integral das famílias paraenses, combinamos acolhimento humano, diagnósticos de precisão e agilidade em um só lugar.
                </p>
            </div>
        </div>
    </section>

    {{-- 2. Apresentação Principal & Foto de Destaque da Clínica --}}
    <section class="py-16 sm:py-20 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                {{-- Texto da História e Propósito --}}
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-block">
                        <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-1">Nossa Trajetória</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
                            Uma clínica pensada para cuidar das pessoas de verdade.
                        </h2>
                    </div>

                    <p class="text-sm sm:text-base text-ink-muted leading-relaxed">
                        {{ $page?->content ?: "A Clínica Estação Saúde nasceu com a missão de transformar o acesso à saúde no Pará, oferecendo medicina humanizada, diagnósticos precisos e atendimento acolhedor sem filas ou mensalidades abusivas." }}
                    </p>

                    <p class="text-sm sm:text-base text-ink-muted leading-relaxed">
                        Acreditamos que a prevenção é o caminho mais eficaz para uma vida longa e saudável. Por isso, reunimos em nossas unidades consultas médicas em mais de 20 especialidades, exames laboratoriais, diagnósticos por imagem, procedimentos odontológicos e terapias integradas com suporte contínuo.
                    </p>

                    <p class="text-sm sm:text-base text-ink-muted leading-relaxed">
                        Com unidades estrategicamente localizadas e infraestrutura de ponta, também oferecemos telemedicina para que você possa consultar com médicos de confiança no conforto da sua casa, com emissão de receitas digitais aceitas em todo o Brasil.
                    </p>

                    {{-- Badges de Destaques Rápidos --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div class="flex items-start gap-3 p-3.5 rounded-xl bg-page border border-line">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0" style="background-color: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <strong class="text-xs font-bold text-ink block">Pontualidade & Agilidade</strong>
                                <span class="text-[11px] text-ink-muted">Atendimento no horário e laudos liberados com rapidez.</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3.5 rounded-xl bg-page border border-line">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0" style="background-color: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary);">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <strong class="text-xs font-bold text-ink block">Ética & Segurança Médica</strong>
                                <span class="text-[11px] text-ink-muted">Rigidez com as resoluções do CFM e conformidade LGPD.</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Imagem de Destaque / Fachada da Clínica --}}
                <div class="lg:col-span-5">
                    <div class="relative">
                        <div class="relative rounded-3xl overflow-hidden border border-line shadow-xl bg-surface-muted aspect-[4/3] sm:aspect-[16/11]">
                            @if($heroImage)
                                <img src="{{ $heroImage }}"
                                     alt="Instalações da {{ $settings->clinic_name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center p-8 text-center bg-gradient-to-tr from-surface-muted to-page">
                                    <span class="w-16 h-16 rounded-2xl flex items-center justify-center font-black text-2xl text-white mb-3 shadow-md"
                                          style="background-color: var(--brand-primary);">+</span>
                                    <h3 class="font-bold text-base text-ink">{{ $settings->clinic_name }}</h3>
                                    <p class="text-xs text-ink-muted mt-1">Estrutura ambulatorial moderna e acolhedora.</p>
                                </div>
                            @endif
                        </div>

                        {{-- Card Flutuante de Credibilidade --}}
                        <div class="absolute -bottom-6 -left-4 sm:-left-6 bg-surface border border-line rounded-2xl p-4 shadow-xl flex items-center gap-3.5 max-w-xs">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm"
                                 style="background-color: var(--brand-primary);">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-ink block leading-snug">Ambientes Climatizados</span>
                                <span class="text-[11px] text-ink-muted leading-tight block">Acessibilidade, conforto e recepção humanizada.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Faixa de Números e Estatísticas da Clínica --}}
    <section class="py-12 bg-page border-y border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8 text-center">
                <div class="p-4 rounded-2xl bg-surface border border-line/80 shadow-2xs">
                    <span class="text-2xl sm:text-3xl font-black block tracking-tight" style="color: var(--brand-primary);">+20</span>
                    <span class="text-xs font-semibold text-ink mt-1 block">Especialidades Médicas</span>
                    <span class="text-[11px] text-ink-muted">Consultas clínicas e cirúrgicas</span>
                </div>

                <div class="p-4 rounded-2xl bg-surface border border-line/80 shadow-2xs">
                    <span class="text-2xl sm:text-3xl font-black block tracking-tight" style="color: var(--brand-primary);">2</span>
                    <span class="text-xs font-semibold text-ink mt-1 block">Unidades no Pará</span>
                    <span class="text-[11px] text-ink-muted">Matriz Icoaraci e Ananindeua</span>
                </div>

                <div class="p-4 rounded-2xl bg-surface border border-line/80 shadow-2xs">
                    <span class="text-2xl sm:text-3xl font-black block tracking-tight" style="color: var(--brand-primary);">100%</span>
                    <span class="text-xs font-semibold text-ink mt-1 block">Agendamento Online</span>
                    <span class="text-[11px] text-ink-muted">Disponível 24h sem filas</span>
                </div>

                <div class="p-4 rounded-2xl bg-surface border border-line/80 shadow-2xs">
                    <span class="text-2xl sm:text-3xl font-black block tracking-tight" style="color: var(--brand-primary);">Nota 5.0</span>
                    <span class="text-xs font-semibold text-ink mt-1 block">Satisfação dos Pacientes</span>
                    <span class="text-[11px] text-ink-muted">Avaliações reais e verificadas</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Missão, Visão e Valores (Pilares Estratégicos) --}}
    <section class="py-16 sm:py-20 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-1">Princípios Que Nos Guiam</span>
                <h2 class="text-3xl font-extrabold text-ink tracking-tight">Missão, Visão e Valores</h2>
                <p class="text-sm text-ink-muted mt-2">
                    Cada detalhe do nosso atendimento reflete o compromisso com a dignidade de quem nos confia sua saúde.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Missão --}}
                <div class="bg-page rounded-2xl p-7 border border-line hover:border-brand/40 transition-all duration-300 shadow-xs flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white mb-5 transition-transform group-hover:scale-105"
                             style="background-color: var(--brand-primary);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-ink mb-2">Nossa Missão</h3>
                        <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                            Cuidar de cada paciente de forma individualizada, ética e acolhedora, democratizando o acesso à medicina de alta resolutividade, diagnósticos ágeis e prevenção contínua.
                        </p>
                    </div>
                </div>

                {{-- Visão --}}
                <div class="bg-page rounded-2xl p-7 border border-line hover:border-brand/40 transition-all duration-300 shadow-xs flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white mb-5 transition-transform group-hover:scale-105"
                             style="background-color: var(--brand-primary);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-ink mb-2">Nossa Visão</h3>
                        <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                            Ser a clínica médica e diagnóstica mais respeitada e recomendada do Pará, reconhecida pelo atendimento humanizado, precisão técnica e inovação no agendamento e telemedicina.
                        </p>
                    </div>
                </div>

                {{-- Valores --}}
                <div class="bg-page rounded-2xl p-7 border border-line hover:border-brand/40 transition-all duration-300 shadow-xs flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white mb-5 transition-transform group-hover:scale-105"
                             style="background-color: var(--brand-primary);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-ink mb-2">Nossos Valores</h3>
                        <p class="text-xs sm:text-sm text-ink-muted leading-relaxed">
                            Ética médica irrevogável, empatia em cada gesto, pontualidade no atendimento, clareza e transparência de custos, inovação e compromisso absoluto com o bem-estar da família.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Galeria de Fotos da Clínica (Estrutura Física & Instalações) --}}
    @if(count($galleryImages) > 0)
        <section class="py-16 sm:py-20 bg-page border-t border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                    <div>
                        <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-1">Nossa Estrutura</span>
                        <h2 class="text-3xl font-extrabold text-ink tracking-tight">Conheça as Instalações da Clínica</h2>
                        <p class="text-sm text-ink-muted mt-1.5 max-w-xl">
                            Ambientes planejados com acessibilidade, consultórios modernos e salas de exames equipadas para o seu conforto.
                        </p>
                    </div>

                    @if($settings->online_booking_enabled ?? true)
                        <a href="{{ route('agendamento') }}" class="inline-flex items-center gap-2 text-xs font-bold text-brand hover:underline">
                            <span>Agendar consulta presencial</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @endif
                </div>

                {{-- Grid de Imagens da Galeria --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($galleryImages as $index => $img)
                        <div class="group relative rounded-2xl overflow-hidden border border-line bg-surface shadow-xs aspect-[4/3]">
                            <img src="{{ asset('storage/' . ltrim($img, '/')) }}"
                                 alt="Instalação {{ $index + 1 }} da {{ $settings->clinic_name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            
                            {{-- Overlay sutil com brilho suave no hover --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                                <span class="text-xs font-semibold text-white drop-shadow-sm">
                                    {{ $settings->clinic_name }} • Estrutura & Cuidado
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 6. Diferenciais da Clínica (Por Que Escolher a Estação Saúde?) --}}
    <section class="py-16 sm:py-20 bg-surface border-t border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-1">Por Que Nos Escolher</span>
                <h2 class="text-3xl font-extrabold text-ink tracking-tight">Diferenciais Que Fazem a Diferença</h2>
                <p class="text-sm text-ink-muted mt-2">
                    Saúde com qualidade, respeito ao seu tempo e a segurança que você e quem você ama merecem.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                <div class="p-6 rounded-2xl bg-page border border-line">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm mb-4"
                         style="background-color: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary);">
                        01
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1.5">Equipe Multidisciplinar</h3>
                    <p class="text-xs text-ink-muted leading-relaxed">
                        Médicos especialistas experientes nas principais áreas da saúde, comprometidos com a escuta acolhedora.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-page border border-line">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm mb-4"
                         style="background-color: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary);">
                        02
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1.5">Exames & Consultas Integrados</h3>
                    <p class="text-xs text-ink-muted leading-relaxed">
                        Faça sua consulta e seus exames laboratoriais ou de imagem no mesmo local, economizando tempo e deslocamento.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-page border border-line">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm mb-4"
                         style="background-color: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary);">
                        03
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1.5">Telemedicina com Receita Digital</h3>
                    <p class="text-xs text-ink-muted leading-relaxed">
                        Consultas online por videochamada com médicos especialistas, ideais para retornos e rotinas sem sair de casa.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-page border border-line">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm mb-4"
                         style="background-color: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary);">
                        04
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1.5">Cartão Estação Saúde</h3>
                    <p class="text-xs text-ink-muted leading-relaxed">
                        Clube de vantagens exclusivo com descontos especiais em consultas e exames para o titular e seus dependentes.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-page border border-line">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm mb-4"
                         style="background-color: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary);">
                        05
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1.5">Pontualidade & Conforto</h3>
                    <p class="text-xs text-ink-muted leading-relaxed">
                        Horários organizados para reduzir o tempo em sala de espera, em ambientes climatizados e com acessibilidade total.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-page border border-line">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm mb-4"
                         style="background-color: color-mix(in srgb, var(--brand-primary) 12%, var(--theme-surface)); color: var(--brand-primary);">
                        06
                    </div>
                    <h3 class="text-base font-bold text-ink mb-1.5">Segurança & Conformidade</h3>
                    <p class="text-xs text-ink-muted leading-relaxed">
                        Prontuários eletrônicos seguros, conformidade estrita com a LGPD e resoluções do Conselho Federal de Medicina.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Unidades de Atendimento --}}
    @if(($hasUnits ?? false) && isset($activeUnits) && $activeUnits->isNotEmpty())
        <section class="py-16 sm:py-20 bg-page border-t border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-12">
                    <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-1">Onde Atendemos</span>
                    <h2 class="text-3xl font-extrabold text-ink tracking-tight">Nossas Unidades</h2>
                    <p class="text-sm text-ink-muted mt-1.5">
                        Escolha a unidade mais próxima de você para realizar seu atendimento presencial.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($activeUnits as $unit)
                        <div class="bg-surface rounded-3xl border border-line overflow-hidden shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                            {{-- Foto da Unidade se houver --}}
                            @if($unit->image_path)
                                <div class="aspect-[16/9] w-full overflow-hidden bg-surface-muted relative">
                                    <img src="{{ asset('storage/' . ltrim($unit->image_path, '/')) }}"
                                         alt="{{ $unit->name }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-4 left-4 text-[11px] font-bold px-3 py-1 rounded-full bg-surface/90 text-ink backdrop-blur-xs shadow-xs border border-line">
                                        {{ $unit->is_headquarters ? 'Unidade Matriz' : 'Unidade Regional' }}
                                    </span>
                                </div>
                            @endif

                            <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-xl font-bold text-ink mb-2">{{ $unit->name }}</h3>
                                    
                                    @if($unit->address_full)
                                        <div class="flex items-start gap-2.5 text-xs text-ink-muted mt-3">
                                            <svg class="w-4 h-4 text-brand shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="leading-relaxed">{{ $unit->address_full }}</span>
                                        </div>
                                    @endif

                                    @if($unit->opening_hours)
                                        <div class="flex items-start gap-2.5 text-xs text-ink-muted mt-2">
                                            <svg class="w-4 h-4 text-brand shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>{{ $unit->opening_hours }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-6 mt-6 border-t border-line flex flex-wrap items-center justify-between gap-3">
                                    @php
                                        $unitAboutUrl = ($settings->online_booking_enabled ?? true)
                                            ? route('agendamento', ['unidade' => $unit->slug])
                                            : $settings->getWhatsappAppointmentUrl(unitName: $unit->name, phone: $unit->whatsapp ?: $unit->phone);
                                        $unitAboutTarget = ($settings->online_booking_enabled ?? true) ? '_self' : '_blank';
                                    @endphp
                                    <a href="{{ $unitAboutUrl }}" target="{{ $unitAboutTarget }}" @if($unitAboutTarget === '_blank') rel="noopener noreferrer" @endif
                                       class="inline-flex items-center gap-2 text-xs font-bold text-white px-4 py-2.5 rounded-xl shadow-xs transition-opacity hover:opacity-90"
                                       style="background-color: var(--brand-primary);">
                                        <span>Agendar nesta unidade</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>

                                    @if($unit->maps_url)
                                        <a href="{{ $unit->maps_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-muted hover:text-brand transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            <span>Ver no Mapa</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 8. Equipe Médica em Destaque --}}
    @if(isset($teamMembers) && $teamMembers->isNotEmpty())
        <section class="py-16 sm:py-20 bg-surface border-t border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                    <div>
                        <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-1">Corpo Clínico</span>
                        <h2 class="text-3xl font-extrabold text-ink tracking-tight">Especialistas Dedicados</h2>
                        <p class="text-sm text-ink-muted mt-1.5">
                            Profissionais qualificados para acolher você e sua família.
                        </p>
                    </div>

                    <a href="{{ route('equipe') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:underline">
                        <span>Ver toda a equipe médica</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($teamMembers->take(4) as $member)
                        <div class="bg-page rounded-2xl p-4 border border-line text-center group hover:shadow-xs transition-shadow">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full mx-auto mb-3 overflow-hidden bg-surface border border-line">
                                @if($member->photo_path)
                                    <img src="{{ asset('storage/' . ltrim($member->photo_path, '/')) }}"
                                         alt="{{ $member->name }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center font-bold text-lg text-brand bg-surface-muted">
                                        {{ Str::upper(mb_substr($member->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                            <strong class="text-sm font-bold text-ink block truncate">{{ $member->name }}</strong>
                            <span class="text-xs text-ink-muted block truncate">{{ $member->role_title ?? 'Especialista' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 9. Chamada para Ação Final (CTA) --}}
    <section class="py-16 sm:py-20 bg-page border-t border-line">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl p-8 sm:p-12 text-center relative overflow-hidden border border-line"
                 style="background: color-mix(in srgb, var(--brand-primary) 8%, var(--theme-surface));">
                <span class="text-xs font-bold text-brand uppercase tracking-widest block mb-2">Cuide da Sua Saúde</span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-ink tracking-tight mb-4">
                    Pronto para agendar sua consulta ou exame?
                </h2>
                <p class="text-sm sm:text-base text-ink-muted max-w-xl mx-auto mb-8 leading-relaxed">
                    Escolha a melhor data, horário e unidade pelo nosso agendamento online 24h ou converse diretamente com nossa equipe no WhatsApp.
                </p>

                <div class="flex flex-wrap items-center justify-center gap-4">
                    @if($settings->online_booking_enabled ?? true)
                        <a href="{{ route('agendamento') }}"
                           class="inline-flex items-center gap-2 text-white font-bold text-sm px-7 py-3.5 rounded-2xl shadow-md transition-opacity hover:opacity-95"
                           style="background-color: var(--brand-primary);">
                            <span>Agendar Online Agora</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @endif

                    @if($settings->whatsapp)
                        @php $cleanPhone = preg_replace('/[^0-9]/', '', $settings->whatsapp); @endphp
                        <a href="https://wa.me/55{{ $cleanPhone }}?text={{ urlencode('Olá! Gostaria de saber mais sobre a ' . $settings->clinic_name . ' e agendar um atendimento.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 bg-surface hover:bg-page text-ink font-semibold text-sm px-6 py-3.5 rounded-2xl border border-line shadow-2xs transition-colors">
                            <x-site.whatsapp-icon class="w-4 h-4 text-emerald-500" />
                            <span>Falar no WhatsApp</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

