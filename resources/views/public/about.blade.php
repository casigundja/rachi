<!DOCTYPE html>
<html lang="pt">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="/toast.css">
    <script src="/toast.js"></script>
    <script src="/auth-session.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quem Somos — RACHI</title>
    <meta name="description" content="RACHI — soluções inteligentes em tecnologia, educação e serviços empresariais.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="style" href="/build/assets/app-BmeisZIV.css" /><link rel="modulepreload" href="/build/assets/app-Dn06r9IG.js" /><link rel="stylesheet" href="/build/assets/app-BmeisZIV.css" />    <script defer src="/libs/alpine.js"></script>
    <script src="/libs/lucide.js"></script>
    <!-- Script de Inicialização Imediata do Tema (Anti-Flash Dark Mode) -->
    <script>
        (function() {
            var theme = localStorage.getItem('rachi_theme');
            if (theme === 'dark' || (!theme && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();

        window.toggleRachiTheme = function() {
            var isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('rachi_theme', isDark ? 'dark' : 'light');
            window.dispatchEvent(new CustomEvent('rachi-theme-changed', { detail: { dark: isDark } }));
            return isDark;
        };

        window.addEventListener('storage', function(e) {
            if (e.key === 'rachi_theme') {
                if (e.newValue === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
                window.dispatchEvent(new CustomEvent('rachi-theme-changed', { detail: { dark: e.newValue === 'dark' } }));
            }
        });
    </script>
    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0b1a2e;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }
        #especialistas {
            scroll-margin-top: 96px;
            background-color: #f4f6fb;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            padding: 4.5rem 1.5rem;
        }
        html.dark #especialistas {
            background-color: #071326;
            border-top-color: rgba(255, 255, 255, 0.1);
        }
        .esp-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1.25rem;
        }
        @media (min-width: 768px) { .esp-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .esp-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (min-width: 1280px) { .esp-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .esp-card {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.09);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .esp-card:hover {
            transform: translateY(-2px);
            border-color: rgba(0, 80, 240, 0.35);
            box-shadow: 0 12px 26px -8px rgba(0, 80, 240, 0.12);
        }
        html.dark .esp-card {
            background-color: #0c1527;
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 25px -8px rgba(0, 0, 0, 0.45);
        }
        html.dark .esp-card:hover {
            border-color: rgba(0, 163, 224, 0.4);
        }
        .esp-avatar {
            width: 3rem;
            height: 3rem;
            border-radius: 0.75rem;
            background-color: #071326;
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        html.dark .esp-avatar {
            background-color: #0050f0;
        }
        .esp-badge-formador {
            display: inline-flex;
            align-items: center;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #b45309;
        }
        html.dark .esp-badge-formador {
            color: #fbbf24;
        }
        /* ============================================================ */
        /* DUAL THEME HEADER (Dark at top -> Light when scrolled)        */
        /* Exactly matching https://klasse.ao/                          */
        /* ============================================================ */

        .site-header {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 1030 !important;
            width: 100% !important;
            transition: background-color 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                        border-color 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                        box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                        backdrop-filter 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        .brand-logo-img {
            height: 38px;
            width: auto;
            max-width: 200px;
            object-fit: contain;
            transition: transform 0.25s ease, filter 0.25s ease;
        }
        @media (min-width: 992px) {
            .brand-logo-img {
                height: 42px;
                max-width: 210px;
            }
        }

        /* ------------------------------------------------------------ */
        /* STATE 1: AT TOP (DARK LUXURY GLASS)                          */
        /* ------------------------------------------------------------ */
        .site-header.header-top-dark {
            background: rgba(7, 19, 38, 0.94) !important;
            backdrop-filter: blur(24px) saturate(190%) !important;
            -webkit-backdrop-filter: blur(24px) saturate(190%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.06) !important;
        }
        .site-header.header-top-dark .logo-light { display: block !important; }
        .site-header.header-top-dark .logo-dark { display: none !important; }

        /* Dark Nav Capsule */
        .site-header.header-top-dark .main-nav-capsule {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 9999px;
            padding: 0.3rem 0.55rem;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }
        .site-header.header-top-dark .main-nav-capsule .nav-link,
        #main-site-header.header-top-dark .main-nav-capsule .nav-link,
        #main-site-header.header-top-dark .main-nav-capsule .nav-link span,
        #main-site-header.header-top-dark .main-nav-capsule button.nav-link {
            position: relative;
            font-size: 0.835rem;
            font-weight: 500;
            letter-spacing: 0.015em;
            color: rgba(255, 255, 255, 0.92) !important;
            padding: 0.42rem 0.95rem !important;
            border-radius: 9999px;
            white-space: nowrap;
            text-decoration: none;
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }
        #main-site-header.header-top-dark .main-nav-capsule .nav-link span {
            padding: 0 !important;
        }
        .site-header.header-top-dark .main-nav-capsule .nav-link:hover,
        .site-header.header-top-dark .main-nav-capsule .nav-link.nav-link-open {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.12);
        }
        .site-header.header-top-dark .main-nav-capsule .nav-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #0077c2 0%, #00a3e0 100%);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 2px 14px rgba(0, 163, 224, 0.45);
            font-weight: 600;
        }

        .site-header.header-top-dark .btn-entrar-nav {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            height: 38px;
            padding: 0 1.25rem;
            border-radius: 9999px;
            border: 1px solid rgba(0, 163, 224, 0.45);
            background: linear-gradient(135deg, rgba(0, 163, 224, 0.18) 0%, rgba(5, 25, 55, 0.5) 100%);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 163, 224, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.15);
        }
        .site-header.header-top-dark .btn-entrar-nav:hover {
            background: linear-gradient(135deg, #00a3e0 0%, #0077c2 100%);
            border-color: #00a3e0;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 20px rgba(0, 163, 224, 0.45);
        }
        .site-header.header-top-dark .mobile-menu-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: rgba(255, 255, 255, 0.06) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            border-radius: 0.75rem;
            color: #ffffff !important;
            transition: all 0.2s ease;
        }
        .site-header.header-top-dark .mobile-menu-btn:hover {
            background: rgba(255, 255, 255, 0.12) !important;
            border-color: rgba(0, 163, 224, 0.5) !important;
            color: #00a3e0 !important;
        }

        /* ------------------------------------------------------------ */
        /* STATE 2: SCROLLED DOWN (LIGHT / WHITE GLASS - KLASSE.AO STYLE)*/
        /* ------------------------------------------------------------ */
        .site-header.header-scrolled-light {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
            border-bottom: 1px solid rgba(11, 26, 46, 0.08) !important;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.07), 0 1px 3px rgba(0, 0, 0, 0.03) !important;
        }
        .site-header.header-scrolled-light .logo-light { display: none !important; }
        .site-header.header-scrolled-light .logo-dark { display: block !important; }

        /* Light Nav Capsule */
        .site-header.header-scrolled-light .main-nav-capsule {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            background: rgba(11, 26, 46, 0.04);
            border: 1px solid rgba(11, 26, 46, 0.08);
            border-radius: 9999px;
            padding: 0.3rem 0.55rem;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.04);
        }
        .site-header.header-scrolled-light .main-nav-capsule .nav-link {
            position: relative;
            font-size: 0.835rem;
            font-weight: 600;
            letter-spacing: 0.015em;
            color: #0b1a2e !important;
            padding: 0.42rem 0.95rem !important;
            border-radius: 9999px;
            white-space: nowrap;
            text-decoration: none;
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .site-header.header-scrolled-light .main-nav-capsule .nav-link:hover,
        .site-header.header-scrolled-light .main-nav-capsule .nav-link.nav-link-open {
            color: #0077c2 !important;
            background: rgba(0, 163, 224, 0.08);
        }
        .site-header.header-scrolled-light .main-nav-capsule .nav-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #0077c2 0%, #00a3e0 100%);
            border: 1px solid rgba(0, 163, 224, 0.3);
            box-shadow: 0 2px 10px rgba(0, 163, 224, 0.35);
            font-weight: 700;
        }
        .site-header.header-scrolled-light .nav-link svg {
            color: #475569;
        }

        /* Light Dropdowns */
        html:not(.dark) .site-header .header-dropdown,
        html:not(.dark) .header-dropdown,
        .site-header.header-scrolled-light .header-dropdown {
            background: rgba(255, 255, 255, 0.98) !important;
            border: 1px solid rgba(11, 26, 46, 0.1) !important;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12), 0 5px 15px rgba(0, 0, 0, 0.06) !important;
        }
        html:not(.dark) .site-header .header-dropdown a,
        html:not(.dark) .header-dropdown a,
        .site-header.header-scrolled-light .header-dropdown a {
            color: #334155 !important;
        }
        html:not(.dark) .site-header .header-dropdown a:hover,
        html:not(.dark) .header-dropdown a:hover,
        .site-header.header-scrolled-light .header-dropdown a:hover {
            background: #f1f5f9 !important;
            color: #0077c2 !important;
        }
        html:not(.dark) .site-header .header-dropdown .dropdown-title,
        html:not(.dark) .header-dropdown .dropdown-title,
        .site-header.header-scrolled-light .header-dropdown .dropdown-title {
            color: #0f172a !important;
        }
        html:not(.dark) .site-header .header-dropdown .dropdown-desc,
        html:not(.dark) .header-dropdown .dropdown-desc,
        .site-header.header-scrolled-light .header-dropdown .dropdown-desc {
            color: #64748b !important;
        }

        .site-header.header-scrolled-light .btn-entrar-nav {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            height: 38px;
            padding: 0 1.25rem;
            border-radius: 9999px;
            border: 1px solid #00a3e0;
            background: linear-gradient(135deg, #00a3e0 0%, #0077c2 100%);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 163, 224, 0.35);
        }
        .site-header.header-scrolled-light .btn-entrar-nav:hover {
            background: linear-gradient(135deg, #0092c8 0%, #0065a5 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0, 163, 224, 0.45);
        }
        .site-header.header-scrolled-light .mobile-menu-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: rgba(11, 26, 46, 0.05) !important;
            border: 1px solid rgba(11, 26, 46, 0.1) !important;
            border-radius: 0.75rem;
            color: #0b1a2e !important;
            transition: all 0.2s ease;
        }
        .site-header.header-scrolled-light .mobile-menu-btn:hover {
            background: rgba(0, 163, 224, 0.08) !important;
            border-color: #00a3e0 !important;
            color: #0077c2 !important;
        }

        /* Mobile Header Cohesive System */
        @media (max-width: 640px) {
            .site-header {
                padding: 0.5rem 0.85rem !important;
                min-height: 56px !important;
                height: auto !important;
            }
            .site-header .site-header-inner,
            .site-header > div,
            .site-header .max-w-7xl {
                min-height: 40px !important;
                height: auto !important;
                gap: 0.5rem !important;
            }
            .site-header .brand-logo-img {
                height: 28px !important;
                max-width: 120px !important;
                width: auto !important;
                object-fit: contain !important;
            }
            .site-header .btn-entrar-nav {
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                height: 34px !important;
                padding: 0 0.85rem !important;
                font-size: 0.72rem !important;
                font-weight: 700 !important;
                letter-spacing: 0.05em !important;
                border-radius: 9999px !important;
                gap: 0.35rem !important;
                white-space: nowrap !important;
            }
            .site-header .btn-entrar-nav svg {
                width: 13px !important;
                height: 13px !important;
            }
            .site-header .mobile-menu-btn {
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                width: 34px !important;
                height: 34px !important;
                min-width: 34px !important;
                min-height: 34px !important;
                padding: 0 !important;
                border-radius: 9999px !important;
                border: 1px solid rgba(255, 255, 255, 0.14) !important;
                background: rgba(255, 255, 255, 0.08) !important;
                backdrop-filter: blur(12px) !important;
                -webkit-backdrop-filter: blur(12px) !important;
            }
            html:not(.dark) .site-header .mobile-menu-btn,
            .site-header.header-scrolled-light .mobile-menu-btn {
                background: rgba(11, 26, 46, 0.05) !important;
                border: 1px solid rgba(11, 26, 46, 0.1) !important;
                color: #0b1a2e !important;
            }
            .site-header .mobile-menu-btn svg {
                width: 18px !important;
                height: 18px !important;
            }
        }

</style>
    <link rel="stylesheet" href="/css/site.css">
<link rel="stylesheet" href="/worker-marketing.css?v=20261204-2"></head>
<body x-data="{ currentTab: 'about', mobileMenuOpen: false, solutionsOpen: false, goToHome() { location.href = '/'; }, scrollToSection(section) { location.href = '/#' + section; }, openUnitPage(unit) { location.href = '/' + unit; }, openStore() { location.href = '/loja'; }, openContacto() { location.href = '/contacto'; } }" class="min-h-screen flex flex-col justify-between">
    <!-- EXACT NAV BAR -->
    <!-- HEADER DUAL-THEME: ESCURO NO TOPO, CLARO AO ROLAR (ESTILO KLASSE.AO) -->
        <header id="main-site-header" class="site-header header-top-dark px-4 sm:px-6 lg:px-8 py-3.5 sm:py-4 transition-all duration-300">
            <div class="site-header-inner max-w-7xl mx-auto flex items-center justify-between gap-4">
                <!-- Coluna 1 (Esquerda): Logótipo RACHI -->
                <div class="flex-1 flex items-center justify-start min-w-0">
                    <a href="/#home" @click.prevent="goToHome(); solutionsOpen = false" class="flex items-center group cursor-pointer transition-transform duration-200 hover:scale-[1.02]">
                        <!-- Light Logo (for dark header at top) -->
                        <img src="/images/logo-rachi-light.png" 
                             onerror="this.onerror=null; this.src='/images/logo-rachi-light.png'"
                             alt="RACHI" 
                             class="brand-logo-img logo-light filter drop-shadow-sm group-hover:drop-shadow-[0_0_12px_rgba(0,163,224,0.3)] transition-all">
                        <!-- Dark Logo (for light header when scrolled) -->
                        <img src="/images/logo-rachi-dark.png" 
                             onerror="this.onerror=null; this.src='/images/logo-rachi.png'"
                             alt="RACHI" 
                             class="brand-logo-img logo-dark filter drop-shadow-sm group-hover:drop-shadow-[0_0_12px_rgba(0,163,224,0.2)] transition-all">
                    </a>
                </div>

                <!-- Coluna 2 (Centro): Navegação em Cápsula (Perfeitamente Centralizada) -->
                <div class="flex-shrink-0 flex items-center justify-center">
                    <nav class="hidden lg:flex items-center main-nav-capsule">
                    <a href="/#home" @click.prevent="goToHome(); solutionsOpen = false" class="nav-link cursor-pointer" :class="currentTab === 'home' ? 'active' : ''">
                        <span>Home</span>
                    </a>
                    
                    <!-- Sobre Nós Dropdown -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false; solutionsOpen = false" @keydown.escape.window="open = false; solutionsOpen = false" >
                        <button type="button" @click="open = !open; solutionsOpen = false" class="nav-link flex items-center gap-1.5 focus:outline-none" :class="open ? 'nav-link-open' : ''">
                            <span>Sobre Nós</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="opacity-70 transition-transform duration-200" :class="open ? 'rotate-180 text-[#00a3e0]' : ''">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak style="display: none;" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                             class="header-dropdown absolute top-full left-0 mt-2 w-56 bg-white/95 dark:bg-[#071326]/95 backdrop-blur-2xl border border-slate-200/90 dark:border-white/15 rounded-2xl shadow-xl dark:shadow-2xl p-2 z-50 text-sm space-y-1 before:absolute before:-top-3 before:left-0 before:right-0 before:h-3">
                            <a href="/sobre" @click="open = false; solutionsOpen = false" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                                <span class="w-7 h-7 rounded-lg bg-blue-500/15 text-blue-400 flex items-center justify-center shrink-0">
                                    <i data-lucide="info" class="w-4 h-4"></i>
                                </span>
                                <span class="font-medium text-xs dropdown-title">Quem somos</span>
                            </a>
                            <a href="/sobre#especialistas" @click="open = false; solutionsOpen = false" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                                <span class="w-7 h-7 rounded-lg bg-sky-500/15 text-sky-500 flex items-center justify-center shrink-0">
                                    <i data-lucide="users" class="w-4 h-4"></i>
                                </span>
                                <span class="font-medium text-xs dropdown-title">Especialistas RACHI</span>
                            </a>
                            <a href="/#o-que-fazemos" @click.prevent="scrollToSection('o-que-fazemos'); open = false; solutionsOpen = false" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                                <span class="w-7 h-7 rounded-lg bg-cyan-500/15 text-cyan-400 flex items-center justify-center shrink-0">
                                    <i data-lucide="layers" class="w-4 h-4"></i>
                                </span>
                                <span class="font-medium text-xs dropdown-title">O que fazemos</span>
                            </a>
                                                        <a href="/#diferencial" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                                <span class="w-7 h-7 rounded-lg bg-emerald-500/15 text-emerald-400 flex items-center justify-center shrink-0">
                                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                                </span>
                                <span class="font-medium text-xs dropdown-title">O nosso diferencial</span>
                            </a>
<a href="/#parceiros" @click.prevent="scrollToSection('parceiros'); open = false; solutionsOpen = false" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                                <span class="w-7 h-7 rounded-lg bg-amber-500/15 text-amber-400 flex items-center justify-center shrink-0">
                                    <i data-lucide="handshake" class="w-4 h-4"></i>
                                </span>
                                <span class="font-medium text-xs dropdown-title">Parceiros</span>
                            </a>
                            <a href="/#depoimentos" @click.prevent="scrollToSection('depoimentos'); open = false; solutionsOpen = false" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                                <span class="w-7 h-7 rounded-lg bg-pink-500/15 text-pink-400 flex items-center justify-center shrink-0">
                                    <i data-lucide="message-square" class="w-4 h-4"></i>
                                </span>
                                <span class="font-medium text-xs dropdown-title">Testemunhos</span>
                            </a>
                        </div>
                    </div>

                    <!-- Soluções (Mega Menu Ecossistema RACHI) -->
                    <button type="button"
                        id="btn-nav-solutions"
                        @click.stop="solutionsOpen = !solutionsOpen"
                        class="nav-link solutions-trigger-btn relative flex items-center gap-1.5 focus:outline-none cursor-pointer transition-all duration-200"
                        :class="solutionsOpen ? 'text-[#0077c2] dark:text-white font-semibold' : ''">
                        <span class="relative py-1">
                            Soluções
                            <!-- Linha ciano brilhante sob a palavra Soluções (idêntica à imagem) -->
                            <span x-show="solutionsOpen"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-x-0"
                                x-transition:enter-end="opacity-100 scale-x-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-x-100"
                                x-transition:leave-end="opacity-0 scale-x-0"
                                class="absolute -bottom-1.5 left-0 right-0 h-[2.5px] bg-[#00a3e0] rounded-full shadow-[0_0_8px_rgba(0,163,224,0.85)]"
                                style="display: none;"
                                x-cloak></span>
                        </span>
                    </button>

                    <a href="/#etica" @click.prevent="scrollToSection('etica'); solutionsOpen = false" class="nav-link" :class="currentTab === 'etica' ? 'active' : ''">
                        <span>Ética e Compliance</span>
                    </a>
                    <a href="/loja" @click.prevent="openStore(); solutionsOpen = false" class="nav-link" :class="currentTab === 'loja' ? 'active' : ''">
                        <span>Loja</span>
                    </a>
                    <a href="/contacto" @click.prevent="openContacto(); solutionsOpen = false" class="nav-link" :class="currentTab === 'contacto' ? 'active' : ''">
                        <span>Contacto</span>
                    </a>
                </nav>
            </div>

            <!-- Coluna 3 (Direita): Autenticação e Ações Rápidas -->
            <div class="flex-1 flex items-center justify-end min-w-0 gap-2.5 sm:gap-3">
                @include('components.header-preferences')

                <!-- Header Auth State -->
                @auth
                <div class="relative" x-data="{ userMenuDropdown: false }" @click.outside="userMenuDropdown = false">
                    <button @click.stop="userMenuDropdown = !userMenuDropdown"
                        class="flex items-center gap-2 py-1 pl-1.5 pr-3 rounded-full bg-white hover:bg-slate-50 dark:bg-[#0c1527] dark:hover:bg-white/10 border border-slate-200/90 dark:border-white/15 hover:border-[#0050f0]/40 shadow-xs transition cursor-pointer"
                        aria-label="Menu do Utilizador">
                        @php
                            $__uName = trim((string) (auth()->user()->name ?? 'Utilizador'));
                            $__parts = preg_split('/\s+/', $__uName) ?: ['U'];
                            $__initials = strtoupper(mb_substr($__parts[0], 0, 1) . (count($__parts) > 1 ? mb_substr(end($__parts), 0, 1) : ''));
                            $__displayName = str_starts_with($__uName, 'Super Administrador') ? 'Administrador' : $__uName;
                        @endphp
                        <span class="w-6 h-6 rounded-full bg-[#071326] dark:bg-[#0050f0] text-white font-black text-[10px] flex items-center justify-center shrink-0">
                            {{ $__initials }}
                        </span>
                        <span class="text-xs font-bold text-slate-800 dark:text-white max-w-[165px] truncate inline-block">
                            {{ $__displayName }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="userMenuDropdown" x-cloak class="absolute right-0 top-full mt-2 w-56 bg-white dark:bg-[#071326] border border-slate-200 dark:border-white/15 rounded-2xl shadow-2xl p-2 z-50 text-xs space-y-1">
                        <div class="px-3 py-2 border-b border-slate-100 dark:border-white/10">
                            <p class="font-bold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="/cliente/dashboard" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-50 dark:hover:bg-white/5 text-slate-700 dark:text-slate-300 font-medium">
                            <span>Painel do Cliente</span>
                        </a>
                        @if(auth()->user()->isAdmin())
                        <a href="/admin-dashboard" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-amber-50 dark:hover:bg-amber-950/30 text-amber-600 font-medium">
                            <span>Painel Administrativo</span>
                        </a>
                        @endif
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-rose-50 dark:hover:bg-rose-950/30 text-rose-600 font-medium cursor-pointer">
                                <span>Terminar Sessão</span>
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="/login" class="btn-entrar-nav hidden sm:inline-flex">
                    <span>ENTRAR</span>
                </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button @click.stop="mobileMenuOpen = !mobileMenuOpen" class="mobile-menu-btn lg:hidden p-2 rounded-xl text-white hover:text-[#00a3e0] focus:outline-none" aria-label="Menu Principal">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

            <!-- Mobile Menu Dropdown -->
            <div x-show="mobileMenuOpen" @click.outside="mobileMenuOpen = false" x-cloak class="header-dropdown lg:hidden bg-[#071326]/95 backdrop-blur-2xl border-t border-white/10 px-6 py-4 space-y-3 shadow-2xl mt-2 rounded-2xl">
                <a href="/#home" @click.prevent="goToHome(); solutionsOpen = false" class="block font-medium py-1.5 hover:text-[#00a3e0]">Home</a>
                <div class="border-t border-white/10 pt-2">
                    <span class="text-xs uppercase font-bold text-amber-400 tracking-wider">Sobre Nós</span>
                    <div class="pl-3 mt-1 space-y-1.5">
                        <a href="/sobre" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-white">Quem somos</a>
                        <a href="/#o-que-fazemos" @click.prevent="scrollToSection('o-que-fazemos')" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-white">O que fazemos</a>
                        <a href="/#parceiros" @click.prevent="scrollToSection('parceiros')" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-white">Parceiros</a>
                        <a href="/#depoimentos" @click.prevent="scrollToSection('depoimentos')" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-white">Testemunhos</a>
                    </div>
                </div>
                <div class="border-t border-white/10 pt-2">
                    <span class="text-xs uppercase font-bold text-[#00a3e0] tracking-wider">Soluções</span>
                    <div class="pl-3 mt-1 space-y-1.5">
                        <a href="/capital" @click.prevent="openUnitPage('capital')" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-emerald-400">RACHI Human Capital</a>
                        <a href="/academy" @click.prevent="openUnitPage('academy')" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-indigo-400">RACHI Academy</a>
                        <a href="/tec" @click.prevent="openUnitPage('tec')" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-sky-400">RACHI Tec</a>
                        <a href="/print" @click.prevent="openUnitPage('print')" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-amber-400">RACHI Print</a>
                    </div>
                </div>
                <div class="border-t border-white/10 pt-2 space-y-2">
                    <a href="/#etica" @click.prevent="scrollToSection('etica'); solutionsOpen = false" class="block font-medium py-1 hover:text-[#00a3e0]">Ética e Compliance</a>
                    <a href="/loja" @click.prevent="openStore(); mobileMenuOpen = false" class="block font-medium py-1 hover:text-[#00a3e0]">Loja</a>
                    <a href="/contacto" @click.prevent="openContacto(); mobileMenuOpen = false" class="block font-medium py-1 hover:text-[#00a3e0]" :class="currentTab === 'contacto' ? 'text-[#00a3e0]' : ''">Contacto</a>
                </div>
            </div>
        </header>

        <!-- MEGA PAINEL DE SOLUÇÕES (ECOSSISTEMA RACHI) -->
        @include('components.solutions-mega-menu')

        <!-- Script de Rolagem Inteligente (Estilo Klasse.ao): Escuro em cima, Claro ao rolar -->
        <script>
            (function() {
                function updateHeaderScroll() {
                    var header = document.getElementById('main-site-header') || document.querySelector('.site-header');
                    if (!header) return;
                    var isDark = document.documentElement.classList.contains('dark');
                    if (isDark) {
                        header.classList.remove('header-scrolled-light');
                        header.classList.add('header-top-dark');
                        return;
                    }
                    if (window.scrollY > 30) {
                        header.classList.remove('header-top-dark');
                        header.classList.add('header-scrolled-light');
                    } else {
                        header.classList.remove('header-scrolled-light');
                        header.classList.add('header-top-dark');
                    }
                }
                window.addEventListener('scroll', updateHeaderScroll, { passive: true });
                window.addEventListener('DOMContentLoaded', updateHeaderScroll);
                window.addEventListener('rachi-theme-changed', updateHeaderScroll);
                updateHeaderScroll();
            })();
        </script>

    <main class="flex-grow">
        <!-- BREADCRUMB & HERO -->
<div class="bg-[#071326] text-white px-6 lg:px-12 border-b border-slate-800" style="padding-top: 7.5rem; padding-bottom: 4rem;">
    <div class="max-w-7xl mx-auto">
        <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-[#00a3e0]">
            Sobre a RACHI
        </span>
        <h1 class="text-4xl md:text-5xl font-[850] text-white mt-4 uppercase tracking-tight">
            Quem <span class="text-[#eba72d]">Somos</span>
        </h1>
        <div class="w-20 h-1.5 bg-gradient-to-r from-[#00a3e0] to-[#eba72d] rounded-full my-6"></div>
        <p class="text-slate-300 text-lg md:text-xl max-w-3xl leading-relaxed">
            Soluções inteligentes para negócios mais fortes e sustentáveis.
        </p>
    </div>
</div>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6">
                <h2 class="text-3xl md:text-4xl font-[850] text-[#071326] uppercase">
                    Parceira estratégica para empresas em crescimento
                </h2>
                <div class="space-y-4 text-slate-600 mt-6 leading-relaxed">
                    <p>
                        A <strong>RACHI</strong> actua como parceira estratégica para empresas que precisam de soluções práticas, integradas e confiáveis em Angola.
                    </p>
                    <p>
                        Combinamos competências em quatro áreas fundamentais — tecnologia, comunicação visual e produção gráfica, formação profissional e recursos humanos — para responder com agilidade e consistência aos desafios de cada cliente.
                    </p>
                </div>
                <div class="mt-8 flex gap-4">
                    <a href="/contacto" class="px-6 py-3 rounded-lg bg-[#071326] hover:bg-slate-800 text-white font-bold text-sm transition">
                        Fale connosco &rarr;
                    </a>
                    <a href="/#o-que-fazemos" class="px-6 py-3 rounded-lg border border-slate-300 hover:border-slate-800 text-slate-700 font-bold text-sm transition">
                        O que fazemos
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-3xl overflow-hidden shadow-2xl border border-slate-200 dark:border-slate-800">
                    <img src="/images/about-team-clean.png" 
                         onerror="this.onerror=null; this.src='/images/about-team-clean.png'"
                         alt="Equipa RACHI — pessoas, processos e tecnologia" 
                         class="w-full h-auto dark:hidden">
                    <img src="/images/about-team-dark.jpg" 
                         onerror="this.onerror=null; this.src='/images/about-team-clean.png'"
                         alt="Equipa RACHI — pessoas, processos e tecnologia" 
                         class="w-full h-auto hidden dark:block">
                </div>
            </div>
        </div>

        <!-- 3 Pillars Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-20">
            <div class="p-8 rounded-2xl border border-slate-200 bg-slate-50">
                <span class="text-2xl font-black text-blue-600 block mb-3">01</span>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Negócio integrado</h3>
                <p class="text-sm text-slate-600">
                    Unimos tecnologia, produção gráfica, capacitação e recursos humanos para simplificar a operação da sua empresa.
                </p>
            </div>
            <div class="p-8 rounded-2xl border border-slate-200 bg-slate-50">
                <span class="text-2xl font-black text-amber-500 block mb-3">02</span>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Parceria B2B</h3>
                <p class="text-sm text-slate-600">
                    Trabalhamos lado a lado com equipas e lideranças, criando soluções ajustadas a cada desafio do negócio.
                </p>
            </div>
            <div class="p-8 rounded-2xl border border-slate-200 bg-slate-50">
                <span class="text-2xl font-black text-emerald-600 block mb-3">03</span>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Crescimento sustentável</h3>
                <p class="text-sm text-slate-600">
                    Focamos em eficiência, qualidade e inovação para apoiar o desenvolvimento contínuo da sua organização.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ESPECIALISTAS RACHI -->
<section id="especialistas" class="py-16 sm:py-20 px-4 sm:px-6 bg-[#f4f6fb] dark:bg-[#071326] border-t border-slate-200/80 dark:border-white/10 transition-colors duration-300">
    <div class="max-w-7xl mx-auto">
        <div class="max-w-3xl mb-10 sm:mb-12">
            <span class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#0050f0] dark:text-[#38bdf8] mb-3">
                Equipa Multidisciplinar
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 dark:text-white tracking-tight" style="font-family: 'Outfit', sans-serif;">
                Especialistas RACHI
            </h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                Profissionais que unem rigor técnico e visão estratégica na construção e operação do ecossistema RACHI.
            </p>
        </div>

        @php
            $especialistas = [
                [
                    'initials' => 'DL',
                    'name' => 'David Lussiati',
                    'role' => 'Proteção Social & Segurança Social',
                    'badge' => null,
                    'bio' => 'Mediador credenciado em proteção social, assegurando do início ao fim o registo de empresas e trabalhadores por conta própria no INSS, emissão de números/cartões de segurado, acesso ao portal digital, folhas de remuneração e guias (8% + 3%), certidão de não devedor para concursos, reformas, subsídios e licenças médicas. Une rigor técnico e visão estratégica na construção do ecossistema RACHI.'
                ],
                [
                    'initials' => 'PM',
                    'name' => 'Pedro Modesto',
                    'role' => 'Consultoria Financeira & Avaliação de Imóveis',
                    'badge' => 'Formador',
                    'bio' => 'Inscrito na Comissão do Mercado de Capitais (CMC) e Contabilista Sénior registado na Ordem. Realiza avaliações de imóveis para processos de hipoteca de crédito bancário e presta consultoria financeira e contabilística a empresas e particulares. Une rigor técnico e visão estratégica na construção do ecossistema RACHI.'
                ],
                [
                    'initials' => 'AP',
                    'name' => 'Anselmo Pedro',
                    'role' => 'Produção Gráfica, Marketing & Audiovisual',
                    'badge' => null,
                    'bio' => 'Responsável por toda a materialização dos serviços gráficos da RACHI. Da criação à compra e venda e pela produção de conteúdos de marketing e audiovisual que dão vida à imagem dos nossos clientes. Une rigor técnico e visão estratégica na construção do ecossistema RACHI.'
                ],
                [
                    'initials' => 'VC',
                    'name' => 'Valentin Chilala',
                    'role' => 'Vendas & Gestão de Stock',
                    'badge' => null,
                    'bio' => 'Acompanha de perto cada pedido na Loja RACHI, garantindo disponibilidade de produtos e um controlo rigoroso de stock, para que cada cliente receba o que precisa, no prazo certo. Une rigor técnico e visão estratégica na construção do ecossistema RACHI.'
                ],
                [
                    'initials' => 'RL',
                    'name' => 'Rodrigues Lussiate',
                    'role' => 'Redes, Infraestrutura, Cibersegurança & Gestão de Projectos',
                    'badge' => 'Formador',
                    'bio' => 'Engenheiro de Mecatrónica e Técnico em Telecomunicações, Redes e Segurança, com experiência em infraestrutura de redes e cibersegurança em ambientes institucionais. Certificado CCNA, CyberOps e CompTIA A+. Une rigor técnico e visão estratégica na construção do ecossistema RACHI.'
                ],
                [
                    'initials' => 'AM',
                    'name' => 'Adão Marques',
                    'role' => 'Direito Comercial & Penal',
                    'badge' => 'Formador',
                    'bio' => 'Advogado especialista em direito comercial e penal, com experiência também na docência jurídica. Garante segurança jurídica em contratos, litígios e conformidade legal. Une rigor técnico e visão estratégica na construção do ecossistema RACHI.'
                ],
                [
                    'initials' => 'TG',
                    'name' => 'Teresa Gomes',
                    'role' => 'Recursos Humanos & Administração',
                    'badge' => null,
                    'bio' => 'Garante a boa gestão de pessoas e dos processos administrativos da RACHI, apoiando também os clientes na estruturação de políticas de RH e rotinas administrativas mais eficientes. Une rigor técnico e visão estratégica na construção do ecossistema RACHI.'
                ],
                [
                    'initials' => 'CG',
                    'name' => 'Casimiro Gundja',
                    'role' => 'Engenharia de Software & Desenvolvimento de Sistemas',
                    'badge' => null,
                    'bio' => 'Formado em Engenharia de Software, com especialização em desenvolvimento de aplicações web e mobile, arquitetura de sistemas, integração de APIs, bases de dados e soluções tecnológicas escaláveis. Experiência na criação, evolução e gestão de produtos digitais, transformando ideias em soluções eficientes e inovadoras para empresas. Une rigor técnico e visão estratégica na construção do ecossistema RACHI.'
                ],
                [
                    'initials' => 'EH',
                    'name' => 'Edgar Hama',
                    'role' => 'Suporte Técnico, Infraestrutura & Videovigilância',
                    'badge' => null,
                    'bio' => 'Técnico de informática com experiência em ambientes institucionais e empresariais, abrangendo reparação de equipamentos, montagem e manutenção de sistemas de videovigilância, configuração de redes locais e apoio a servidores. Combina domínio de ferramentas de escritório avançadas e bases tecnológicas para manter os sistemas operacionais em pleno funcionamento. Une rigor técnico e visão estratégica na construção do ecossistema RACHI.'
                ],
            ];
        @endphp

        <div class="esp-grid">
            @foreach($especialistas as $esp)
                <article class="esp-card flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3 mb-4">
                            <div class="esp-avatar">
                                {{ $esp['initials'] }}
                            </div>
                            @if($esp['badge'])
                                <span class="esp-badge-formador">
                                    {{ $esp['badge'] }}
                                </span>
                            @endif
                        </div>

                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white leading-snug" style="font-family: 'Outfit', sans-serif;">
                            {{ $esp['name'] }}
                        </h3>
                        <p class="text-xs font-bold text-[#0050f0] dark:text-[#38bdf8] mt-1 leading-snug">
                            {{ $esp['role'] }}
                        </p>

                        <p class="mt-3 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                            {{ $esp['bio'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-100 dark:bg-[#071326] text-slate-700 dark:text-slate-300 border-t border-slate-200 dark:border-slate-800 pt-12 pb-28 sm:pb-12 px-6 transition-colors duration-300">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <img src="/images/logo-rachi-light.png" onerror="this.onerror=null; this.src='/images/logo-rachi-light.png'" alt="RACHI" class="h-10 mb-4 hidden dark:block">
                        <img src="/images/logo-rachi.png" onerror="this.onerror=null; this.src='/images/logo-rachi.png'" alt="RACHI" class="h-10 mb-4 dark:hidden">
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    Soluções inteligentes em tecnologia, comunicação visual, formação profissional e recursos humanos.
                </p>
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <a href="https://www.facebook.com/RACHI.Solucoes.Inteligente" target="_blank" rel="noopener noreferrer" aria-label="Facebook oficial da RACHI" title="Facebook RACHI" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200 hover:border-[#0050f0] hover:text-[#0050f0] dark:hover:border-[#38bdf8] dark:hover:text-[#38bdf8] text-xs font-semibold transition">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.5c0-.9.3-1.6 1.6-1.6h1.7V4c-.3 0-1.3-.1-2.5-.1-2.5 0-4.1 1.5-4.1 4.2v2.5H7.5v3.2h2.7V22h3.3z"/></svg>
                        <span>Facebook</span>
                    </a>
                    <a href="https://www.instagram.com/rachi_tec/" target="_blank" rel="noopener noreferrer" aria-label="Instagram oficial da RACHI" title="Instagram RACHI" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200 hover:border-[#0050f0] hover:text-[#0050f0] dark:hover:border-[#38bdf8] dark:hover:text-[#38bdf8] text-xs font-semibold transition">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        <span>Instagram</span>
                    </a>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-sm tracking-wider uppercase text-[#b45309] dark:text-[#f5a800] mb-3">Unidades</h4>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-300">
                    <li><a href="/tec" class="hover:text-slate-900 dark:hover:text-white transition">RACHI Tec — Tecnologia, Sistemas &amp; Suporte TI</a></li>
                    <li><a href="/print" class="hover:text-slate-900 dark:hover:text-white transition">RACHI Print — Gráfica, Branding &amp; Brindes</a></li>
                    <li><a href="/academy" class="hover:text-slate-900 dark:hover:text-white transition">RACHI Academy — Formação Executiva &amp; Cursos</a></li>
                    <li><a href="/capital" class="hover:text-slate-900 dark:hover:text-white transition">RACHI Human Capital — RH, Contabilidade &amp; Legalização</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-sm tracking-wider uppercase text-[#b45309] dark:text-[#f5a800] mb-3">Links Úteis</h4>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-300">
                    <li><a href="/loja" class="hover:text-slate-900 dark:hover:text-white transition">Loja Online</a></li>
                    <li><a href="/#etica" class="hover:text-slate-900 dark:hover:text-white transition">Ética e Compliance</a></li>
                    <li><a href="/contacto" class="hover:text-slate-900 dark:hover:text-white transition">Contactos</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-sm tracking-wider uppercase text-[#b45309] dark:text-[#f5a800] mb-3">Sede &amp; Contactos</h4>
                <p class="text-sm text-slate-600 dark:text-slate-300 font-semibold">Rua Ndunduma</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 font-medium">Miramar • Luanda, Angola</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Por detrás do BFA</p>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">geral@rachi.ao</p>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Tel: <a href="tel:+244972888583" class="hover:text-[#0050f0] dark:hover:text-[#38bdf8] transition">+244 972 888 583</a></p>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-0.5">WhatsApp: <a href="https://wa.me/244972888585" target="_blank" rel="noopener noreferrer" class="hover:text-[#0050f0] dark:hover:text-[#38bdf8] transition">+244 972 888 585</a></p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto mt-8 pt-6 border-t border-slate-200 dark:border-slate-800/80 text-xs text-slate-500 dark:text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>&copy; 2026 <strong class="text-slate-900 dark:text-white">RACHI</strong> — Soluções Inteligentes. Todos os direitos reservados.</div>
            <div class="flex gap-3 items-center text-xs">
                        <button type="button" onclick="setRachiLanguage('pt')" data-rachi-lang="pt" class="cursor-pointer font-bold text-amber-500 dark:text-amber-400 hover:opacity-100 transition" title="Português">PT</button>
                        <span class="text-slate-500 opacity-60">|</span>
                        <button type="button" onclick="setRachiLanguage('en')" data-rachi-lang="en" class="cursor-pointer opacity-70 hover:opacity-100 hover:text-amber-500 dark:hover:text-amber-400 transition" title="English">EN</button>
                        <span class="text-slate-500 opacity-60">|</span>
                        <button type="button" onclick="setRachiLanguage('zh-CN')" data-rachi-lang="zh-CN" class="cursor-pointer opacity-70 hover:opacity-100 hover:text-amber-500 dark:hover:text-amber-400 transition" title="中文 (Mandarim)">中文</button>
                    </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
    <script src="/worker-public.js"></script>    @include('components.theme-toggle-fab')
</body>
</html>
