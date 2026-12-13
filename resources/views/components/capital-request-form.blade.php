<section id="solicitar-cotacao" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24" x-data="rachiCapitalForm()">
    <div class="relative rounded-3xl overflow-hidden border border-slate-200/80 dark:border-white/10 shadow-2xl grid grid-cols-1 lg:grid-cols-12 bg-white dark:bg-[#0c1527]">
        <!-- Coluna Esquerda: Proposta de Valor & WhatsApp (Navy Profundo RACHI) -->
        <div class="lg:col-span-5 relative p-8 sm:p-10 lg:p-12 bg-gradient-to-br from-[#071326] via-[#0c1d3a] to-[#071326] text-white flex flex-col justify-between overflow-hidden">
            <div class="hidden md:block absolute -top-20 -right-20 w-72 h-72 bg-[#0050f0]/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="hidden md:block absolute -bottom-24 -left-16 w-64 h-64 bg-[#00a3e0]/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 space-y-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#00a3e0]/15 border border-[#00a3e0]/30 text-[11px] font-bold uppercase tracking-widest text-[#38bdf8]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#00a3e0]"></span>
                    Apoio Empresarial Estruturado
                </span>

                <div class="space-y-3">
                    <h2 class="text-2xl sm:text-3xl font-black text-white leading-tight tracking-tight" style="font-family: 'Outfit', sans-serif;">
                        Pronto para organizar e impulsionar a gestão da sua empresa?
                    </h2>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        Fale diretamente com os nossos consultores especializados em RH, contabilidade e legalização empresarial em Angola e garanta total conformidade.
                    </p>
                </div>

                <ul class="space-y-3 pt-2 text-xs sm:text-sm text-slate-200">
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 w-5 h-5 rounded-lg bg-[#0050f0]/25 border border-[#00a3e0]/30 text-[#38bdf8] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </span>
                        <span>Conformidade legal, fiscal (AGT) e Segurança Social (INSS) garantida</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 w-5 h-5 rounded-lg bg-[#0050f0]/25 border border-[#00a3e0]/30 text-[#38bdf8] flex items-center justify-center shrink-0">
                            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        </span>
                        <span>Retorno consultivo dedicado em até 24 horas úteis</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 w-5 h-5 rounded-lg bg-[#0050f0]/25 border border-[#00a3e0]/30 text-[#38bdf8] flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        </span>
                        <span>Protocolo oficial e acompanhamento em tempo real no Portal do Cliente</span>
                    </li>
                </ul>
            </div>

            <div class="relative z-10 pt-8 mt-8 border-t border-white/10 space-y-3">
                <p class="text-xs text-slate-400 font-medium">Prefere atendimento imediato com um consultor?</p>
                <a href="https://wa.me/244972888585?text=Ol%C3%A1!%20Gostaria%20de%20solicitar%20uma%20proposta%20de%20servi%C3%A7os%20com%20a%20RACHI%20Human%20Capital." target="_blank" rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-3.5 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-slate-950 font-bold text-sm shadow-sm transition">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <span>Falar no WhatsApp Direto</span>
                </a>
            </div>
        </div>

        <!-- Coluna Direita: Formulário de Proposta (Superfície Limpa RACHI) -->
        <div class="lg:col-span-7 p-8 sm:p-10 lg:p-12 bg-white dark:bg-[#0c1527]">
            <div class="mb-6">
                <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#0050f0] dark:text-[#38bdf8]">RACHI Human Capital</span>
                <h3 class="text-2xl font-black text-slate-900 dark:text-white mt-1" style="font-family: 'Outfit', sans-serif;">Solicitar Consultoria &amp; Proposta</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Preencha os dados abaixo. O pedido entra diretamente na fila da nossa equipa com número de protocolo.</p>
            </div>

            <form x-show="!formSubmitted" @submit.prevent="submitForm()" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                        Nome Completo *
                        <input required maxlength="255" x-model="formData.nome" type="text" autocomplete="name" placeholder="Ex: António Manuel"
                               class="w-full mt-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-[#071326] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#0050f0]/20 focus:border-[#0050f0] transition">
                    </label>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                        Empresa / Organização
                        <input maxlength="255" x-model="formData.empresa" type="text" autocomplete="organization" placeholder="Ex: Grupo Horizonte Lda."
                               class="w-full mt-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-[#071326] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#0050f0]/20 focus:border-[#0050f0] transition">
                    </label>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                        Telefone / WhatsApp *
                        <input required maxlength="40" x-model="formData.telefone" type="tel" autocomplete="tel" placeholder="+244 9XX XXX XXX"
                               class="w-full mt-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-[#071326] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#0050f0]/20 focus:border-[#0050f0] transition">
                    </label>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                        E-mail Corporativo
                        <input maxlength="255" x-model="formData.email" type="email" autocomplete="email" placeholder="rh@suaempresa.ao"
                               class="w-full mt-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-[#071326] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#0050f0]/20 focus:border-[#0050f0] transition">
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                        Serviço pretendido
                        <select x-model="capitalServiceSlug" @change="capitalService = $event.target.selectedOptions[0].textContent.trim()"
                                class="w-full mt-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-[#071326] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#0050f0]/20 focus:border-[#0050f0] transition">
                            <option value="">Consultoria Human Capital (Geral)</option>
                            @foreach($capitalServices as $capitalService)
                                <option value="{{ $capitalService['slug'] }}">{{ $capitalService['title'] }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                        Plano / Opção de interesse
                        <input maxlength="255" x-model="formData.plano" type="text" placeholder="Ex: Mensal, Pontual ou Diagnóstico"
                               class="w-full mt-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-[#071326] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#0050f0]/20 focus:border-[#0050f0] transition">
                    </label>
                </div>

                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                    Detalhes da Solicitação
                    <textarea maxlength="3000" x-model="formData.detalhes" rows="3" placeholder="Conte-nos o número de colaboradores, prazo desejado ou necessidade específica da sua empresa..."
                              class="w-full mt-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-[#071326] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#0050f0]/20 focus:border-[#0050f0] transition"></textarea>
                </label>

                <p x-show="formError" x-text="formError" role="alert" class="text-xs font-semibold text-[#b45309] dark:text-[#fbbf24] bg-[#f5a800]/10 border border-[#f5a800]/30 rounded-xl px-3.5 py-2.5"></p>

                <div class="pt-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">Os seus dados são tratados com sigilo corporativo.</span>
                    <button type="submit" :disabled="formSubmitting"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#0050f0] hover:bg-[#0040d0] text-white font-bold text-sm shadow-xs transition cursor-pointer disabled:opacity-50">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span x-text="formSubmitting ? 'A enviar…' : 'Solicitar Proposta'"></span>
                    </button>
                </div>
            </form>

            <div x-show="formSubmitted" x-cloak class="py-8 px-6 text-center rounded-2xl bg-[#f4f6fb] dark:bg-[#071326] border border-[#0050f0]/20 space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-[#0050f0]/10 text-[#0050f0] dark:text-[#38bdf8] flex items-center justify-center mx-auto">
                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white" style="font-family: 'Outfit', sans-serif;">Solicitação Registada com Sucesso!</h4>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-1">A nossa equipa da RACHI Human Capital já recebeu o seu pedido e entrará em contacto em breve.</p>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white dark:bg-[#0c1527] border border-slate-200 dark:border-white/10">
                    <span class="text-xs text-slate-500">Protocolo:</span>
                    <strong class="font-mono text-sm font-extrabold text-[#0050f0] dark:text-[#38bdf8] select-all" x-text="formProtocol"></strong>
                    <button type="button" @click="copyProtocol()" class="ml-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-white/10 dark:hover:bg-white/15 text-[11px] font-bold text-slate-700 dark:text-slate-200 transition cursor-pointer" x-text="copiedProtocol ? 'Copiado!' : 'Copiar'"></button>
                </div>
                <div class="pt-2 flex flex-wrap items-center justify-center gap-2.5">
                    <a href="/cliente/dashboard" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0050f0] hover:bg-[#0040d0] text-white font-bold text-xs shadow-xs transition">
                        <span>Acompanhar no Portal</span>
                    </a>
                    <button type="button" @click="formSubmitted = false; formProtocol = ''; formError = ''" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200/80 dark:bg-white/5 dark:hover:bg-white/10 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-white/10 font-bold text-xs transition cursor-pointer">
                        Fazer Novo Pedido
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
