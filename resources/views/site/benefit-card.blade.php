@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-2">Clube de Saúde Exclusivo</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Cartão de Benefícios da Saúde</h1>
            <p class="text-base text-slate-600 mt-2 max-w-2xl">
                Acesse consultas e exames com descontos de até 50% na rede própria da clínica sem carência e sem burocracia.
            </p>
        </div>
    </section>

    {{-- Planos Disponíveis --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto mb-16">
                @foreach($plans as $plano)
                    <div class="bg-slate-50 border-2 border-slate-200 hover:border-sky-500 rounded-3xl p-8 flex flex-col justify-between transition-all duration-200 shadow-sm hover:shadow-md">
                        <div>
                            <span class="bg-sky-100 text-sky-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider block w-fit mb-4">
                                {{ $plano->title }}
                            </span>
                            <div class="flex items-baseline gap-1 mb-4">
                                <span class="text-3xl sm:text-4xl font-extrabold text-slate-900">R$ {{ number_format((float) ($plano->monthly_price ?? 0), 2, ',', '.') }}</span>
                                <span class="text-xs text-slate-500">/mês</span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed mb-6">
                                {{ $plano->summary ?? 'Proteção acessível e economia imediata para suas necessidades médicas regulares.' }}
                            </p>

                            @if(is_array($plano->benefits_list) && count($plano->benefits_list) > 0)
                                <div class="border-t border-slate-200/60 pt-4 mb-6">
                                    <span class="text-xs font-bold text-slate-900 block mb-3 uppercase tracking-wide">Vantagens:</span>
                                    <ul class="space-y-2.5 text-xs text-slate-700">
                                        @foreach($plano->benefits_list as $vantagem)
                                            <li class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                <span>{{ $vantagem }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <div class="border-t border-slate-200/60 pt-6">
                            <a href="#solicitar" class="w-full block text-center bg-sky-600 hover:bg-sky-700 text-white font-semibold py-3 rounded-xl transition-colors">
                                Quero este Plano
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Área de Contato do Cartão com os 2 Canais Distintos (Sem CPF) --}}
            <div id="solicitar" class="max-w-3xl mx-auto bg-slate-900 text-white rounded-3xl p-8 sm:p-12 shadow-xl">
                <div class="text-center mb-10">
                    <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-1">Duas formas de atendimento</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold">Como Deseja Contratar ou Tirar Dúvidas?</h2>
                    <p class="text-xs text-slate-400 mt-2 max-w-lg mx-auto">
                        Escolha o canal de sua preferência. Não solicitamos dados bancários nem CPF nesta etapa.
                    </p>
                </div>

                {{-- Canal 1: WhatsApp Direto --}}
                @if($settings->whatsapp)
                    @php $cleanWhats = preg_replace('/[^0-9]/', '', $settings->whatsapp); @endphp
                    <div class="mb-10 p-6 rounded-2xl bg-emerald-950/60 border border-emerald-500/40 text-center">
                        <span class="text-xs uppercase tracking-wider text-emerald-300 font-bold block mb-2">Canal Direto no WhatsApp</span>
                        <p class="text-xs text-emerald-100 mb-4">Converse agora mesmo com nosso consultor comercial sem preencher formulários.</p>
                        <a href="https://wa.me/55{{ $cleanWhats }}?text=Ol%C3%A1!%20Gostaria%20de%20adquirir%20o%20Cart%C3%A3o%20de%20Benef%C3%ADcios%20da%20{{ urlencode($settings->clinic_name) }}."
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-md transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            Falar no WhatsApp Comercial
                        </a>
                    </div>
                @endif

                {{-- Canal 2: Formulário de Contato do Cartão (Salva no Painel) --}}
                <div class="border-t border-slate-800 pt-8">
                    <span class="text-xs uppercase tracking-wider text-sky-300 font-bold block mb-4 text-center">Ou Preencha o Formulário para Retorno</span>

                    @if($errors->any())
                        <div class="bg-red-950/70 border border-red-500/50 text-red-200 rounded-xl p-4 mb-6 text-xs">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('cartao-de-beneficios.lead') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="block text-xs font-medium text-slate-300 mb-1">Seu Nome Completo *</label>
                            <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Como prefere ser chamado"
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="phone" class="block text-xs font-medium text-slate-300 mb-1">Telefone / WhatsApp com DDD *</label>
                                <input type="tel" name="phone" id="phone" required value="{{ old('phone') }}" placeholder="(11) 98765-4321"
                                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            </div>
                            <div>
                                <label for="email" class="block text-xs font-medium text-slate-300 mb-1">E-mail (Opcional)</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="seu.email@exemplo.com"
                                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            </div>
                        </div>

                        <div>
                            <label for="plan_id" class="block text-xs font-medium text-slate-300 mb-1">Plano de Interesse</label>
                            <select name="plan_id" id="plan_id" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                                <option value="">Desejo receber orientação geral sobre os planos</option>
                                @foreach($plans as $p)
                                    <option value="{{ $p->id }}" {{ old('plan_id') == $p->id ? 'selected' : '' }}>{{ $p->title }} (R$ {{ number_format((float) $p->monthly_price, 2, ',', '.') }}/mês)</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-medium text-slate-300 mb-1">Dúvida ou Mensagem (Opcional)</label>
                            <textarea name="message" id="message" rows="2" placeholder="Gostaria de saber se o plano cobre exames de sangue..."
                                      class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500">{{ old('message') }}</textarea>
                        </div>

                        <div>
                            <label class="flex items-start gap-2.5 cursor-pointer">
                                <input type="checkbox" name="consent" required value="1" {{ old('consent') ? 'checked' : '' }}
                                       class="mt-1 w-4 h-4 rounded text-sky-500 focus:ring-sky-400 border-slate-600 bg-slate-800">
                                <span class="text-xs text-slate-400">
                                    Concordo em receber contato da clínica exclusivamente para informações sobre o Cartão de Benefícios.
                                </span>
                            </label>
                        </div>

                        @if($settings->turnstile_enabled && $settings->turnstile_site_key)
                            <div class="pt-2 flex justify-center">
                                <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="dark"></div>
                            </div>
                        @endif

                        <div class="pt-2">
                            <button type="submit" class="w-full bg-sky-500 hover:bg-sky-400 text-slate-900 font-bold py-3.5 rounded-xl transition-colors text-sm">
                                Enviar e Solicitar Contato
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
