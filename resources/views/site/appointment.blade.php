@extends('layouts.site')

@section('content')
    <section class="bg-gradient-to-b from-sky-50 to-white py-12 border-b border-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-xs font-bold text-sky-600 uppercase tracking-widest block mb-2">Agendamento em Tempo Real</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Agende sua Consulta ou Exame</h1>
            <p class="text-base text-slate-600 mt-2 max-w-xl mx-auto">
                Escolha o profissional, selecione o dia e veja os horários disponíveis em tempo real sem fila de espera.
            </p>
        </div>
    </section>

    <section class="py-12 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 mb-8 text-sm">
                    <strong class="font-bold block mb-1">Por favor, verifique os erros abaixo:</strong>
                    <ul class="list-disc pl-5 space-y-1 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('agendamento.store') }}" method="POST" id="appointment-form" class="space-y-8 bg-slate-50 border border-slate-200/80 rounded-3xl p-6 sm:p-10 shadow-xs">
                @csrf

                {{-- Passo 1: Seleção de Tipo e Serviço --}}
                <div class="space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-sky-600 text-white text-xs flex items-center justify-center font-bold">1</span>
                        Qual procedimento deseja agendar?
                    </h2>

                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer border-2 rounded-2xl p-4 bg-white flex flex-col items-center justify-center text-center transition-colors hover:border-sky-400 has-checked:border-sky-600 has-checked:bg-sky-50">
                            <input type="radio" name="bookable_type" value="consultation" checked class="sr-only" id="type-consultation">
                            <svg class="w-6 h-6 text-sky-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7 7z"/></svg>
                            <span class="text-sm font-bold text-slate-900">Consulta Médica</span>
                        </label>

                        <label class="cursor-pointer border-2 rounded-2xl p-4 bg-white flex flex-col items-center justify-center text-center transition-colors hover:border-sky-400 has-checked:border-sky-600 has-checked:bg-sky-50">
                            <input type="radio" name="bookable_type" value="exam" class="sr-only" id="type-exam">
                            <svg class="w-6 h-6 text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <span class="text-sm font-bold text-slate-900">Exame Diagnóstico</span>
                        </label>
                    </div>

                    {{-- Select do Procedimento Específico --}}
                    <div id="service-consultations" class="space-y-1">
                        <label for="bookable_id_consultation" class="block text-xs font-semibold text-slate-700">Selecione a Especialidade</label>
                        <select name="bookable_id" id="bookable_id_consultation" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            @foreach($consultations as $c)
                                <option value="{{ $c->id }}" {{ old('bookable_id') == $c->id ? 'selected' : '' }}>{{ $c->title }} ({{ $c->specialty }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Passo 2: Seleção do Profissional --}}
                <div class="space-y-4 pt-6 border-t border-slate-200">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-sky-600 text-white text-xs flex items-center justify-center font-bold">2</span>
                        Escolha o Médico / Profissional
                    </h2>

                    <div>
                        <label for="professional_id" class="block text-xs font-semibold text-slate-700 mb-1">Profissional Disponível</label>
                        <select name="professional_id" id="professional_id" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            @foreach($professionals as $prof)
                                <option value="{{ $prof->id }}" {{ old('professional_id') == $prof->id ? 'selected' : '' }}>
                                    {{ $prof->teamMember->name }} — {{ $prof->teamMember->role_title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Passo 3: Data e Horário em Tempo Real --}}
                <div class="space-y-4 pt-6 border-t border-slate-200">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-sky-600 text-white text-xs flex items-center justify-center font-bold">3</span>
                        Data e Horário
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="date" class="block text-xs font-semibold text-slate-700 mb-1">Data da Consulta</label>
                            <input type="date" name="date" id="date" min="{{ date('Y-m-d') }}" value="{{ old('date', date('Y-m-d', strtotime('+1 day'))) }}"
                                   class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Horário Selecionado</label>
                            <input type="text" name="time" id="selected-time" readonly placeholder="Clique em um horário abaixo"
                                   value="{{ old('time') }}"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-sky-700 focus:outline-none cursor-not-allowed">
                        </div>
                    </div>

                    {{-- Lista de Slots Carregados Dinamicamente --}}
                    <div>
                        <span class="block text-xs font-semibold text-slate-700 mb-2">Horários Livres nesta Data:</span>
                        <div id="slots-container" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2">
                            <span class="col-span-full text-xs text-slate-500 py-3 text-center">Carregando horários disponíveis...</span>
                        </div>
                    </div>
                </div>

                {{-- Passo 4: Dados do Paciente --}}
                <div class="space-y-4 pt-6 border-t border-slate-200">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-sky-600 text-white text-xs flex items-center justify-center font-bold">4</span>
                        Dados do Paciente
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="patient_name" class="block text-xs font-semibold text-slate-700 mb-1">Nome Completo *</label>
                            <input type="text" name="patient_name" id="patient_name" required value="{{ old('patient_name') }}"
                                   placeholder="Nome de quem passará em consulta"
                                   class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        </div>

                        <div>
                            <label for="patient_phone" class="block text-xs font-semibold text-slate-700 mb-1">WhatsApp / Telefone com DDD *</label>
                            <input type="tel" name="patient_phone" id="patient_phone" required value="{{ old('patient_phone') }}"
                                   placeholder="(11) 98765-4321"
                                   class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        </div>

                        <div>
                            <label for="patient_email" class="block text-xs font-semibold text-slate-700 mb-1">E-mail para Confirmação *</label>
                            <input type="email" name="patient_email" id="patient_email" required value="{{ old('patient_email') }}"
                                   placeholder="seu.email@exemplo.com"
                                   class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Observações ou Sintomas (Opcional)</label>
                            <textarea name="notes" id="notes" rows="2" placeholder="Alguma informação importante para a recepção médica..."
                                      class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-sky-500">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    {{-- Checkbox LGPD --}}
                    <div class="pt-2">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" name="consent" required value="1" {{ old('consent') ? 'checked' : '' }}
                                   class="mt-1 w-4 h-4 rounded text-sky-600 focus:ring-sky-500 border-slate-300">
                            <span class="text-xs text-slate-600 leading-relaxed">
                                Concordo com o tratamento dos meus dados informados para finalidade de agendamento e contato sobre a consulta médica, em total conformidade com a Lei Geral de Proteção de Dados (LGPD).
                            </span>
                        </label>
                    </div>

                    {{-- Turnstile se ativo --}}
                    @if($settings->turnstile_enabled && $settings->turnstile_site_key)
                        <div class="pt-4 flex justify-center">
                            <div class="cf-turnstile" data-sitekey="{{ $settings->turnstile_site_key }}" data-theme="light"></div>
                        </div>
                    @endif
                </div>

                {{-- Botão Final de Submissão --}}
                <div class="pt-4">
                    <button type="submit" id="submit-btn" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-4 rounded-2xl shadow-md hover:shadow-lg transition-all text-base flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Confirmar e Reservar Horário
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Script Vanilla para busca assíncrona de horários --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const profSelect = document.getElementById('professional_id');
            const dateInput = document.getElementById('date');
            const slotsContainer = document.getElementById('slots-container');
            const selectedTimeInput = document.getElementById('selected-time');

            function loadSlots() {
                const profId = profSelect.value;
                const date = dateInput.value;

                if (!profId || !date) {
                    slotsContainer.innerHTML = '<span class="col-span-full text-xs text-slate-500 py-3 text-center">Selecione o médico e a data.</span>';
                    return;
                }

                slotsContainer.innerHTML = '<span class="col-span-full text-xs text-slate-500 py-3 text-center">Buscando horários disponíveis...</span>';

                fetch(`/agendamento/horarios-disponiveis?professional_id=${profId}&date=${date}`)
                    .then(response => response.json())
                    .then(data => {
                        slotsContainer.innerHTML = '';
                        if (!data.slots || data.slots.length === 0) {
                            slotsContainer.innerHTML = '<span class="col-span-full text-xs text-amber-700 bg-amber-50 rounded-xl p-3 text-center">Nenhum horário livre nesta data. Por favor, selecione outro dia.</span>';
                            selectedTimeInput.value = '';
                            return;
                        }

                        data.slots.forEach(slot => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.textContent = slot;
                            btn.className = 'py-2 px-3 text-xs font-bold rounded-xl border border-slate-200 bg-white hover:bg-sky-50 hover:border-sky-400 text-slate-800 transition-colors cursor-pointer text-center';

                            if (selectedTimeInput.value === slot) {
                                btn.classList.add('bg-sky-600', 'text-white', 'border-sky-600');
                            }

                            btn.addEventListener('click', function () {
                                document.querySelectorAll('#slots-container button').forEach(b => {
                                    b.classList.remove('bg-sky-600', 'text-white', 'border-sky-600');
                                    b.classList.add('bg-white', 'text-slate-800');
                                });
                                btn.classList.remove('bg-white', 'text-slate-800');
                                btn.classList.add('bg-sky-600', 'text-white', 'border-sky-600');
                                selectedTimeInput.value = slot;
                            });

                            slotsContainer.appendChild(btn);
                        });
                    })
                    .catch(() => {
                        slotsContainer.innerHTML = '<span class="col-span-full text-xs text-red-600 py-3 text-center">Erro ao consultar horários. Tente novamente.</span>';
                    });
            }

            profSelect.addEventListener('change', loadSlots);
            dateInput.addEventListener('change', loadSlots);
            loadSlots();
        });
    </script>
@endsection
