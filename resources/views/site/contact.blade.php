@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-2">Fale Conosco</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Canais de Atendimento e Localização</h1>
            <p class="text-base text-slate-600 mt-2 max-w-2xl">
                Estamos prontos para atender você. Tire suas dúvidas, envie sugestões ou venha nos visitar.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                {{-- Informações de Contato e Mapa --}}
                <div class="lg:col-span-5 space-y-8">
                    <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/80 space-y-6">
                        <h2 class="text-xl font-bold text-slate-900">Nossos Contatos</h2>

                        @if($settings->phone)
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-500 block uppercase">Telefone Fixo</span>
                                    <span class="text-sm font-bold text-slate-900">{{ $settings->phone }}</span>
                                </div>
                            </div>
                        @endif

                        @if($settings->whatsapp)
                            @php $cleanPhone = preg_replace('/[^0-9]/', '', $settings->whatsapp); @endphp
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-500 block uppercase">WhatsApp Oficial</span>
                                    <a href="https://wa.me/55{{ $cleanPhone }}" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-emerald-600 hover:underline">
                                        {{ $settings->whatsapp }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($settings->email)
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-500 block uppercase">E-mail</span>
                                    <span class="text-sm font-bold text-slate-900">{{ $settings->email }}</span>
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start gap-4 pt-4 border-t border-slate-200">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <span class="text-xs text-slate-500 block uppercase">Endereço</span>
                                <span class="text-xs text-slate-800 leading-relaxed block">
                                    {{ $settings->address_street }} {{ $settings->address_number }}<br>
                                    {{ $settings->address_neighborhood }} - {{ $settings->address_city }}/{{ $settings->address_state }}<br>
                                    CEP: {{ $settings->address_zipcode }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Formulário de Envio de Mensagem --}}
                <div class="lg:col-span-7">
                    <div class="bg-white border border-slate-200 rounded-3xl p-8 sm:p-10 shadow-sm">
                        <h2 class="text-2xl font-bold text-slate-900 mb-2">Envie uma Mensagem</h2>
                        <p class="text-xs text-slate-500 mb-6">Nossa equipe retornará no seu e-mail ou telefone o mais breve possível.</p>

                        @if($errors->any())
                            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 mb-6 text-xs">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contato.submit') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="contact_name" class="block text-xs font-semibold text-slate-700 mb-1">Seu Nome *</label>
                                <input type="text" name="name" id="contact_name" required value="{{ old('name') }}" placeholder="Nome completo"
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="contact_email" class="block text-xs font-semibold text-slate-700 mb-1">Seu E-mail *</label>
                                    <input type="email" name="email" id="contact_email" required value="{{ old('email') }}" placeholder="seu.email@exemplo.com"
                                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                                </div>
                                <div>
                                    <label for="contact_phone" class="block text-xs font-semibold text-slate-700 mb-1">Telefone com DDD</label>
                                    <input type="tel" name="phone" id="contact_phone" value="{{ old('phone') }}" placeholder="(11) 98765-4321"
                                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                                </div>
                            </div>

                            <div>
                                <label for="contact_subject" class="block text-xs font-semibold text-slate-700 mb-1">Assunto</label>
                                <input type="text" name="subject" id="contact_subject" value="{{ old('subject') }}" placeholder="Dúvida sobre exames, horário, etc."
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            </div>

                            <div>
                                <label for="contact_message" class="block text-xs font-semibold text-slate-700 mb-1">Mensagem *</label>
                                <textarea name="message" id="contact_message" rows="4" required placeholder="Como podemos ajudar você hoje?"
                                          class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">{{ old('message') }}</textarea>
                            </div>

                            <div>
                                <label class="flex items-start gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="consent" required value="1" {{ old('consent') ? 'checked' : '' }}
                                           class="mt-1 w-4 h-4 rounded text-sky-600 focus:ring-sky-500 border-slate-300">
                                    <span class="text-xs text-slate-600">
                                        Concordo com o tratamento dos dados informados para resposta ao meu contato conforme a LGPD.
                                    </span>
                                </label>
                            </div>

                            @if($settings->turnstile_enabled && $settings->turnstile_site_key)
                                <div class="pt-2 flex justify-center">
                                    <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
                                </div>
                            @endif

                            <div class="pt-2">
                                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3.5 rounded-xl shadow-xs transition-colors text-sm">
                                    Enviar Mensagem
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
