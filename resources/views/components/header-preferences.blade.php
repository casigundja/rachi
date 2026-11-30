<!-- ============================================================================== -->
<!-- RACHI HEADER PREFERENCES: IDIOMA (🌐 PT ▾) & TEMA CIRCULAR (☼ / ☾)             -->
<!-- Padrão Apple, Stripe, Linear, Vercel — 100% Nativo no Cabeçalho              -->
<!-- ============================================================================== -->
<script>
    if (!window.rachiFloatingDock) {
        window.rachiFloatingDock = function() {
            return {
                langMenuOpen: false,
                currentLang: (function() {
                    try {
                        return localStorage.getItem('rachi_lang') || 'pt';
                    } catch(e) { return 'pt'; }
                })(),
                langLabels: { 'pt': 'PT', 'en': 'EN', 'zh-CN': '中文' },
                init() {
                    window.addEventListener('rachi-lang-changed', (e) => {
                        this.currentLang = e.detail.lang;
                    });
                },
                changeLang(lang) {
                    this.langMenuOpen = false;
                    this.currentLang = lang;
                    if (typeof window.setRachiLanguage === 'function') {
                        window.setRachiLanguage(lang);
                    }
                }
            };
        };
    }
</script>

<style>
/* DOCK NO CABEÇALHO (NAVBAR) */
.rachi-dock-header {
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.45rem !important;
    position: relative !important;
    z-index: 50 !important;
}

/* BOTÃO DE IDIOMA COMPACTO (🌐 PT ▾) */
.rachi-dock-header .rachi-lang-fab {
    height: 38px !important;
    padding: 0 0.72rem !important;
    border-radius: 9999px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 0.35rem !important;
    cursor: pointer !important;
    user-select: none !important;
    white-space: nowrap !important;
    outline: none !important;
    box-sizing: border-box !important;
    font-size: 0.785rem !important;
    font-weight: 700 !important;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
}
html:not(.dark) .rachi-dock-header .rachi-lang-fab {
    background: rgba(255, 255, 255, 0.92) !important;
    border: 1px solid rgba(203, 213, 225, 0.9) !important;
    box-shadow: 0 2px 8px -1px rgba(15, 23, 42, 0.08) !important;
    color: #1e293b !important;
}
html:not(.dark) .site-header.header-top-dark .rachi-dock-header .rachi-lang-fab,
html:not(.dark) header#main-site-header:not(.header-scrolled-light) .rachi-dock-header .rachi-lang-fab {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    box-shadow: 0 2px 8px -1px rgba(0, 0, 0, 0.3) !important;
    color: #ffffff !important;
}
html:not(.dark) .rachi-dock-header .rachi-lang-fab:hover {
    background: #ffffff !important;
    border-color: #0050f0 !important;
    color: #0050f0 !important;
    box-shadow: 0 4px 14px -2px rgba(0, 80, 240, 0.2) !important;
    transform: translateY(-1px) !important;
}
html.dark .rachi-dock-header .rachi-lang-fab {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    box-shadow: 0 2px 8px -1px rgba(0, 0, 0, 0.4) !important;
    color: #ffffff !important;
}
html.dark .rachi-dock-header .rachi-lang-fab:hover {
    background: rgba(255, 255, 255, 0.14) !important;
    border-color: #00a3e0 !important;
    color: #00a3e0 !important;
    box-shadow: 0 0 14px rgba(0, 163, 224, 0.3) !important;
    transform: translateY(-1px) !important;
}

/* POPOVER DO IDIOMA */
.rachi-dock-header .rachi-lang-menu {
    position: absolute !important;
    top: calc(100% + 0.5rem) !important;
    right: 0 !important;
    width: 14.5rem !important;
    border-radius: 1.15rem !important;
    padding: 0.45rem !important;
    z-index: 10000 !important;
}
html:not(.dark) .rachi-dock-header .rachi-lang-menu {
    background: rgba(255, 255, 255, 0.98) !important;
    backdrop-filter: blur(20px) saturate(190%) !important;
    -webkit-backdrop-filter: blur(20px) saturate(190%) !important;
    border: 1px solid rgba(226, 232, 240, 0.95) !important;
    box-shadow: 0 16px 36px -6px rgba(15, 23, 42, 0.15) !important;
}
html.dark .rachi-dock-header .rachi-lang-menu {
    background: rgba(7, 19, 38, 0.98) !important;
    backdrop-filter: blur(20px) saturate(190%) !important;
    -webkit-backdrop-filter: blur(20px) saturate(190%) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    box-shadow: 0 20px 45px -8px rgba(0, 0, 0, 0.7) !important;
}

/* BOTÃO CIRCULAR DE TEMA (38px x 38px) COM EFEITO TOGGLE */
.rachi-dock-header .rachi-theme-fab {
    width: 38px !important;
    min-width: 38px !important;
    max-width: 38px !important;
    height: 38px !important;
    min-height: 38px !important;
    max-height: 38px !important;
    padding: 0 !important;
    border-radius: 9999px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    user-select: none !important;
    white-space: nowrap !important;
    box-sizing: border-box !important;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    outline: none !important;
    position: relative !important;
}
.rachi-dock-header .rachi-theme-fab:active {
    transform: translateY(0) scale(0.92) !important;
}
.rachi-dock-header .rachi-theme-fab .fab-label {
    display: none !important;
}
html:not(.dark) .rachi-dock-header .rachi-theme-fab {
    background: rgba(255, 255, 255, 0.92) !important;
    border: 1px solid rgba(203, 213, 225, 0.9) !important;
    box-shadow: 0 2px 8px -1px rgba(15, 23, 42, 0.08) !important;
    color: #1e293b !important;
}
html:not(.dark) .site-header.header-top-dark .rachi-dock-header .rachi-theme-fab,
html:not(.dark) header#main-site-header:not(.header-scrolled-light) .rachi-dock-header .rachi-theme-fab {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    box-shadow: 0 2px 8px -1px rgba(0, 0, 0, 0.3) !important;
    color: #f8fafc !important;
}
html:not(.dark) .rachi-dock-header .rachi-theme-fab:hover {
    background: #ffffff !important;
    border-color: #0050f0 !important;
    color: #0050f0 !important;
    box-shadow: 0 4px 14px -2px rgba(0, 80, 240, 0.22) !important;
    transform: translateY(-1px) rotate(-12deg) !important;
}
html:not(.dark) .rachi-dock-header .rachi-theme-fab .fab-light-content {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 0 !important;
}
html:not(.dark) .rachi-dock-header .rachi-theme-fab .fab-dark-content {
    display: none !important;
}
html.dark .rachi-dock-header .rachi-theme-fab {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(245, 168, 0, 0.35) !important;
    box-shadow: 0 2px 8px -1px rgba(0, 0, 0, 0.4), 0 0 8px rgba(245, 168, 0, 0.15) !important;
    color: #f5a800 !important;
}
html.dark .rachi-dock-header .rachi-theme-fab:hover {
    background: rgba(255, 255, 255, 0.14) !important;
    border-color: #f5a800 !important;
    color: #ffffff !important;
    transform: translateY(-1px) rotate(45deg) !important;
    box-shadow: 0 0 16px rgba(245, 168, 0, 0.35) !important;
}
html.dark .rachi-dock-header .rachi-theme-fab .fab-light-content {
    display: none !important;
}
html.dark .rachi-dock-header .rachi-theme-fab .fab-dark-content {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 0 !important;
}

/* No mobile reduzido, os botões do header dão lugar ao drawer */
@media (max-width: 768px) {
    .site-header .rachi-dock-header,
    header .rachi-dock-header,
    #main-site-header .rachi-dock-header {
        display: none !important;
    }
}

/* ==========================================================================
   BUTTON ENTRAR (PORTAL & AUTH ACTION) - 100% GARANTIDO INLINE
   ========================================================================== */
.btn-entrar-nav {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 0.45rem !important;
    height: 38px !important;
    min-height: 38px !important;
    max-height: 38px !important;
    padding: 0 1.15rem !important;
    border-radius: 9999px !important;
    font-size: 0.78rem !important;
    font-weight: 800 !important;
    letter-spacing: 0.08em !important;
    text-transform: uppercase !important;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    cursor: pointer !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    box-sizing: border-box !important;
    user-select: none !important;
}
.btn-entrar-nav svg {
    width: 15px !important;
    height: 15px !important;
    stroke-width: 2.2 !important;
    flex-shrink: 0 !important;
}
html.dark .btn-entrar-nav,
.site-header.header-top-dark .btn-entrar-nav {
    border: 1px solid rgba(0, 163, 224, 0.45) !important;
    background: linear-gradient(135deg, rgba(0, 163, 224, 0.18) 0%, rgba(5, 25, 55, 0.6) 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 2px 10px rgba(0, 163, 224, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.15) !important;
}
html.dark .btn-entrar-nav:hover,
.site-header.header-top-dark .btn-entrar-nav:hover {
    background: linear-gradient(135deg, #00a3e0 0%, #0077c2 100%) !important;
    border-color: #00a3e0 !important;
    color: #ffffff !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 20px rgba(0, 163, 224, 0.45) !important;
}
html:not(.dark) .btn-entrar-nav {
    border: 1px solid #0050f0 !important;
    background: #0050f0 !important;
    color: #ffffff !important;
    box-shadow: 0 3px 12px rgba(0, 80, 240, 0.25) !important;
}
html:not(.dark) .btn-entrar-nav:hover {
    background: #0040d0 !important;
    border-color: #0040d0 !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 5px 18px rgba(0, 80, 240, 0.35) !important;
}

/* ==========================================================================
   UNIT CTA BUTTONS (STANDARDIZED PILL, 38px HEIGHT)
   ========================================================================== */
.btn-cta-unit {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 0.45rem !important;
    height: 38px !important;
    min-height: 38px !important;
    max-height: 38px !important;
    padding: 0 1.15rem !important;
    border-radius: 9999px !important;
    font-size: 0.78rem !important;
    font-weight: 800 !important;
    letter-spacing: 0.04em !important;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    cursor: pointer !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    box-sizing: border-box !important;
    user-select: none !important;
}
.btn-cta-unit svg,
.btn-cta-unit i {
    width: 15px !important;
    height: 15px !important;
    flex-shrink: 0 !important;
}
.btn-cta-print {
    background: linear-gradient(135deg, #f5a800 0%, #e09400 100%) !important;
    color: #071326 !important;
    border: 1px solid rgba(245, 168, 0, 0.4) !important;
    box-shadow: 0 4px 14px rgba(245, 168, 0, 0.3) !important;
}
.btn-cta-print:hover {
    background: linear-gradient(135deg, #ffb319 0%, #f5a800 100%) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 20px rgba(245, 168, 0, 0.45) !important;
}
.btn-cta-tec {
    background: linear-gradient(135deg, #0050f0 0%, #00a3e0 100%) !important;
    color: #ffffff !important;
    border: 1px solid rgba(0, 163, 224, 0.4) !important;
    box-shadow: 0 4px 14px rgba(0, 80, 240, 0.3) !important;
}
.btn-cta-tec:hover {
    background: linear-gradient(135deg, #0060ff 0%, #00b4f5 100%) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 20px rgba(0, 163, 224, 0.45) !important;
}
.btn-cta-capital {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    border: 1px solid rgba(16, 185, 129, 0.4) !important;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3) !important;
}
.btn-cta-capital:hover {
    background: linear-gradient(135deg, #34d399 0%, #10b981 100%) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.45) !important;
}
.btn-cta-academy {
    background: linear-gradient(135deg, #0050f0 0%, #003db5 100%) !important;
    color: #ffffff !important;
    border: 1px solid rgba(0, 80, 240, 0.4) !important;
    box-shadow: 0 4px 14px rgba(0, 80, 240, 0.3) !important;
}
.btn-cta-academy:hover {
    background: linear-gradient(135deg, #0060ff 0%, #004bd9 100%) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 20px rgba(0, 80, 240, 0.45) !important;
}
</style>

<div class="rachi-dock-header flex items-center gap-1.5 sm:gap-2 notranslate" x-data="rachiFloatingDock()" @click.outside="langMenuOpen = false">

    <!-- 1. POPUP DE SELEÇÃO DE IDIOMA (PT / EN / ZH) -->
    <div class="relative">
        <button type="button"
                id="rachi-lang-header-btn"
                @click="langMenuOpen = !langMenuOpen"
                class="rachi-lang-fab group"
                aria-label="Alterar Idioma"
                title="Alterar Idioma / Change Language / 更改语言">
            <svg class="w-4 h-4 text-[#00a3e0] group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
            </svg>
            <span class="rachi-lang-fab-label font-bold text-xs tracking-wide" x-text="langLabels[currentLang] || 'PT'">PT</span>
            <svg class="w-3 h-3 opacity-60 transition-transform duration-200" :class="langMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="langMenuOpen"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 translate-y-1 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-1 scale-95"
             x-cloak
             class="rachi-lang-menu shadow-2xl">
            <div class="rachi-lang-menu-header">
                <span class="text-[10px] font-black uppercase tracking-widest text-[#00a3e0]">Idioma / Language / 语言</span>
            </div>
            <div class="rachi-lang-menu-list">
                <!-- Português -->
                <button type="button" @click="changeLang('pt')" onclick="setRachiLanguage('pt')" class="rachi-lang-item" :class="currentLang === 'pt' ? 'active' : ''" data-lang-option="pt">
                    <span class="rachi-lang-flag">🇦🇴</span>
                    <div class="rachi-lang-text">
                        <strong class="text-xs">Português</strong>
                        <span class="text-[10px] opacity-70">Padrão Oficial (PT)</span>
                    </div>
                    <span x-show="currentLang === 'pt'" class="rachi-lang-check">✓</span>
                </button>

                <!-- English -->
                <button type="button" @click="changeLang('en')" onclick="setRachiLanguage('en')" class="rachi-lang-item" :class="currentLang === 'en' ? 'active' : ''" data-lang-option="en">
                    <span class="rachi-lang-flag">🇬🇧</span>
                    <div class="rachi-lang-text">
                        <strong class="text-xs">English</strong>
                        <span class="text-[10px] opacity-70">English (EN)</span>
                    </div>
                    <span x-show="currentLang === 'en'" class="rachi-lang-check">✓</span>
                </button>

                <!-- Mandarim (中文) -->
                <button type="button" @click="changeLang('zh-CN')" onclick="setRachiLanguage('zh-CN')" class="rachi-lang-item" :class="currentLang === 'zh-CN' ? 'active' : ''" data-lang-option="zh-CN">
                    <span class="rachi-lang-flag">🇨🇳</span>
                    <div class="rachi-lang-text">
                        <strong class="text-xs">中文 (Mandarim)</strong>
                        <span class="text-[10px] opacity-70">Simplified Chinese (ZH)</span>
                    </div>
                    <span x-show="currentLang === 'zh-CN'" class="rachi-lang-check">✓</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 2. BOTÃO CIRCULAR DE TEMA (CLARO / ESCURO) COM EFEITO TOGGLE -->
    <button type="button"
        id="rachi-theme-header-btn"
        onclick="if(typeof toggleRachiTheme==='function'){toggleRachiTheme()}else if(typeof window.toggleRachiTheme==='function'){window.toggleRachiTheme()}else{var d=document.documentElement.classList.toggle('dark');localStorage.setItem('rachi_theme',d?'dark':'light');window.dispatchEvent(new CustomEvent('rachi-theme-changed',{detail:{dark:d}}));}"
        class="rachi-theme-fab group"
        aria-label="Alternar entre Modo Claro e Modo Escuro"
        title="Alternar entre Modo Claro e Modo Escuro">
        
        <!-- MODO CLARO ATIVO -> Exibe Lua (Moon) -->
        <span class="fab-light-content">
            <svg class="w-4 h-4 text-slate-700 group-hover:text-[#0050f0] transition-transform duration-300 group-hover:-rotate-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
            <span class="fab-label sr-only">Modo Escuro</span>
        </span>

        <!-- MODO ESCURO ATIVO -> Exibe Sol (Sun) -->
        <span class="fab-dark-content">
            <svg class="w-4 h-4 text-amber-400 group-hover:text-amber-300 transition-transform duration-300 group-hover:rotate-45" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="4"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
            </svg>
            <span class="fab-label sr-only">Modo Claro</span>
        </span>
    </button>
</div>
