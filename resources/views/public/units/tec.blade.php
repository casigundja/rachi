<!DOCTYPE html>
<html lang="pt" class="scroll-smooth">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="/toast.css">
    <script src="/toast.js"></script>
    <script src="/auth-session.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RACHI Tec — Digitalização, Sistemas de Gestão, Websites &amp; Transformação Digital</title>
    <meta name="description" content="RACHI Tec — Digitalização, sistemas de gestão, websites, transformação digital e suporte técnico especializado em Angola.">

    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <link rel="stylesheet" href="/worker-marketing.css?v=20261204-2">
    <!-- Alpine.js -->
    <script defer src="/libs/alpine.js"></script>
    <!-- Lucide Icons -->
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
    <link rel="stylesheet" href="/css/site.css?v=1790340043">
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        section[id], div[id] { scroll-margin-top: 85px; }

        body {
            font-family: 'Inter', sans-serif;
            color: #0b1a2e;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .font-display {
            font-family: 'Outfit', sans-serif;
        }

                /* HEADER THEME SYSTEM (LIGHT & DARK MODES) */
        .site-header {
            position: fixed !important;
            top: 0 !important; left: 0 !important; right: 0 !important;
            z-index: 1030 !important;
            width: 100% !important;
            transition: background-color 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                        border-color 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                        box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                        backdrop-filter 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        /* 1. DARK MODE (html.dark) */
        html.dark .site-header {
            background: rgba(7, 19, 38, 0.94) !important;
            backdrop-filter: blur(20px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.35) !important;
        }
        html.dark .site-header.header-scrolled {
            background: rgba(7, 19, 38, 0.98) !important;
            box-shadow: 0 6px 35px rgba(0, 0, 0, 0.5) !important;
        }
        html.dark .site-header .brand-logo-box {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
        }
        html.dark .site-header .brand-logo-text {
            color: #ffffff !important;
        }
        html.dark .site-header .brand-subtitle {
            color: #94a3b8 !important;
        }
        html.dark .site-header .theme-toggle-btn {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            color: #f8fafc !important;
        }
        html.dark .site-header .mobile-menu-btn {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
        }

        /* 2. LIGHT MODE (html:not(.dark)) */
        html:not(.dark) .site-header {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
            border-bottom: 1px solid rgba(11, 26, 46, 0.08) !important;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06) !important;
        }
        html:not(.dark) .site-header.header-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 4px 28px rgba(0, 0, 0, 0.1) !important;
        }
        html:not(.dark) .site-header .brand-logo-box {
            background: rgba(11, 26, 46, 0.04) !important;
            border: 1px solid rgba(11, 26, 46, 0.08) !important;
        }
        html:not(.dark) .site-header .brand-logo-text {
            color: #071326 !important;
        }
        html:not(.dark) .site-header .brand-subtitle {
            color: #64748b !important;
        }
        html:not(.dark) .site-header .theme-toggle-btn {
            background: rgba(11, 26, 46, 0.04) !important;
            border: 1px solid rgba(11, 26, 46, 0.08) !important;
            color: #0b1a2e !important;
        }
        html:not(.dark) .site-header .mobile-menu-btn {
            color: #0b1a2e !important;
            background: rgba(11, 26, 46, 0.05) !important;
            border: 1px solid rgba(11, 26, 46, 0.08) !important;
        }

        /* Action Buttons */
        .btn-cta-blue {
            background: linear-gradient(135deg, #00a3e0 0%, #0077c2 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 0.75rem 1.6rem;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 15px rgba(0, 163, 224, 0.35);
        }
        .btn-cta-blue:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(0, 163, 224, 0.45);
            background: linear-gradient(135deg, #0092c8 0%, #0065a5 100%);
            color: #ffffff;
        }

        /* Card Service Hover Effects */
        .service-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            padding: 2rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            will-change: transform, box-shadow;
        }
        .service-card:hover {
            transform: translateY(-6px);
        }

        /* Hover Accents Individualized per Service */
        .card-accent-sky:hover {
            border-color: #00a3e0 !important;
            box-shadow: 0 20px 35px -10px rgba(0, 163, 224, 0.22), 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        .card-accent-indigo:hover {
            border-color: #6366f1 !important;
            box-shadow: 0 20px 35px -10px rgba(99, 102, 241, 0.22), 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        .card-accent-amber:hover {
            border-color: #f59e0b !important;
            box-shadow: 0 20px 35px -10px rgba(245, 158, 11, 0.22), 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        .card-accent-emerald:hover {
            border-color: #10b981 !important;
            box-shadow: 0 20px 35px -10px rgba(16, 185, 129, 0.22), 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        .card-accent-cyan:hover {
            border-color: #06b6d4 !important;
            box-shadow: 0 20px 35px -10px rgba(6, 182, 212, 0.22), 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        /* Category Badges */
        .badge-category {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            border-width: 1px;
            display: inline-flex;
            align-items: center;
        }
        .badge-cat-sky     { background-color: #f0f9ff; color: #0284c7; border-color: #bae6fd; }
        .badge-cat-indigo  { background-color: #eef2ff; color: #4f46e5; border-color: #c7d2fe; }
        .badge-cat-amber   { background-color: #fffbeb; color: #b45309; border-color: #fde68a; }
        .badge-cat-emerald { background-color: #ecfdf5; color: #047857; border-color: #a7f3d0; }
        .badge-cat-cyan    { background-color: #ecfeff; color: #0e7490; border-color: #a5f3fc; }

        html.dark .badge-cat-sky     { background-color: rgba(2, 132, 199, 0.4); color: #38bdf8; border-color: rgba(56, 189, 248, 0.3); }
        html.dark .badge-cat-indigo  { background-color: rgba(79, 70, 229, 0.4); color: #818cf8; border-color: rgba(129, 140, 248, 0.3); }
        html.dark .badge-cat-amber   { background-color: rgba(180, 83, 9, 0.4); color: #fbbf24; border-color: rgba(251, 191, 36, 0.3); }
        html.dark .badge-cat-emerald { background-color: rgba(6, 78, 59, 0.4); color: #34d399; border-color: rgba(52, 211, 153, 0.3); }
        html.dark .badge-cat-cyan    { background-color: rgba(14, 116, 144, 0.4); color: #22d3ee; border-color: rgba(34, 211, 238, 0.3); }

        /* Bullets */
        .card-bullet {
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .bullet-sky     { background-color: #e0f2fe; color: #0284c7; }
        .bullet-indigo  { background-color: #e0e7ff; color: #4f46e5; }
        .bullet-amber   { background-color: #fef3c7; color: #d97706; }
        .bullet-emerald { background-color: #d1fae5; color: #059669; }
        .bullet-cyan    { background-color: #cffafe; color: #0891b2; }

        html.dark .bullet-sky     { background-color: rgba(2, 132, 199, 0.35); color: #38bdf8; }
        html.dark .bullet-indigo  { background-color: rgba(79, 70, 229, 0.35); color: #818cf8; }
        html.dark .bullet-amber   { background-color: rgba(217, 119, 6, 0.35); color: #fbbf24; }
        html.dark .bullet-emerald { background-color: rgba(5, 150, 105, 0.35); color: #34d399; }
        html.dark .bullet-cyan    { background-color: rgba(8, 145, 178, 0.35); color: #22d3ee; }

        /* Suporte Dark Mode & Light Mode RACHI Tec */
        html.dark body {
            background-color: #030814 !important;
            color: #f8fafc !important;
        }
        
        /* Breadcrumbs bar */
        .breadcrumb-nav-bar {
            background-color: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        html.dark .breadcrumb-nav-bar {
            background-color: #030d1c !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #94a3b8 !important;
        }

        /* Hero Carousel Aspect Ratio */
        .hero-carousel-container {
            position: relative;
            width: 100%;
            aspect-ratio: 2048 / 710;
            overflow: hidden;
            background-color: #030d1c;
        }
        @supports not (aspect-ratio: 2048 / 710) {
            .hero-carousel-container {
                padding-top: 34.66%;
            }
        }
        

        /* 4 Feature Cards Strip */
        .feature-cards-strip {
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        html.dark .feature-cards-strip {
            background-color: #071326 !important;
            border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        .feature-card-title {
            color: #0f172a;
            transition: color 0.3s ease;
        }
        html.dark .feature-card-title {
            color: #ffffff !important;
        }
        .feature-card-desc {
            color: #64748b;
            transition: color 0.3s ease;
        }
        html.dark .feature-card-desc {
            color: #94a3b8 !important;
        }
        .feature-card-divider {
            border-color: #e2e8f0;
        }
        html.dark .feature-card-divider {
            border-color: rgba(255, 255, 255, 0.08) !important;
        }

        /* Services Section */
        html.dark #servicos-tec {
            background-color: #030814 !important;
        }
        html.dark #servicos-tec h2 {
            color: #ffffff !important;
        }
        html.dark #servicos-tec p {
            color: #94a3b8 !important;
        }
        html.dark .tag-services-pill {
            background-color: rgba(0, 163, 224, 0.15) !important;
            border-color: rgba(0, 163, 224, 0.35) !important;
            color: #38bdf8 !important;
        }
        html.dark .badge-trust-emerald {
            background-color: rgba(6, 78, 59, 0.4) !important;
            color: #34d399 !important;
            border-color: rgba(52, 211, 153, 0.3) !important;
        }
        html.dark .badge-trust-amber {
            background-color: rgba(180, 83, 9, 0.4) !important;
            color: #fbbf24 !important;
            border-color: rgba(251, 191, 36, 0.3) !important;
        }
        html.dark .badge-trust-sky {
            background-color: rgba(2, 132, 199, 0.4) !important;
            color: #38bdf8 !important;
            border-color: rgba(56, 189, 248, 0.3) !important;
        }

        html.dark .service-card {
            background: #071326 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #f8fafc !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4) !important;
        }
        html.dark .card-accent-sky:hover {
            border-color: #00a3e0 !important;
            box-shadow: 0 20px 45px -10px rgba(0, 163, 224, 0.35), 0 0 25px rgba(0, 163, 224, 0.15) !important;
        }
        html.dark .card-accent-indigo:hover {
            border-color: #818cf8 !important;
            box-shadow: 0 20px 45px -10px rgba(99, 102, 241, 0.35), 0 0 25px rgba(99, 102, 241, 0.15) !important;
        }
        html.dark .card-accent-amber:hover {
            border-color: #f59e0b !important;
            box-shadow: 0 20px 45px -10px rgba(245, 158, 11, 0.35), 0 0 25px rgba(245, 158, 11, 0.15) !important;
        }
        html.dark .card-accent-emerald:hover {
            border-color: #10b981 !important;
            box-shadow: 0 20px 45px -10px rgba(16, 185, 129, 0.35), 0 0 25px rgba(16, 185, 129, 0.15) !important;
        }
        html.dark .card-accent-cyan:hover {
            border-color: #06b6d4 !important;
            box-shadow: 0 20px 45px -10px rgba(6, 182, 212, 0.35), 0 0 25px rgba(6, 182, 212, 0.15) !important;
        }
        html.dark .service-card h3 {
            color: #ffffff !important;
        }
        html.dark .service-card p {
            color: #94a3b8 !important;
        }
        html.dark .service-card .text-slate-700 {
            color: #cbd5e1 !important;
        }
        html.dark .service-card .border-slate-100 {
            border-color: rgba(255, 255, 255, 0.08) !important;
        }

        /* Premium Hover Shimmer Effect */
        .service-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transform: skewX(-20deg);
            transition: left 0.75s ease;
            pointer-events: none;
        }
        html.dark .service-card::after {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.08), transparent);
        }
        .service-card:hover::after {
            left: 160%;
        }

        /* Scroll Reveal Animations */
        .tec-reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .tec-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        .delay-100 { transition-delay: 0.1s; }
        .delay-150 { transition-delay: 0.15s; }
        .delay-200 { transition-delay: 0.2s; }
        .delay-250 { transition-delay: 0.25s; }
        .delay-300 { transition-delay: 0.3s; }

        /* Floating & Glow Keyframes */
        @keyframes tecHotspotGlow {
            0%, 100% { box-shadow: 0 0 15px rgba(212, 238, 48, 0.45); }
            50% { box-shadow: 0 0 35px rgba(212, 238, 48, 0.85), 0 0 15px rgba(255, 255, 255, 0.6); }
        }
        .tec-hotspot-pulse {
            animation: tecHotspotGlow 3s infinite ease-in-out;
        }
    
        @media (max-width: 1023px) {
            .site-header .main-nav-capsule, html.dark .site-header .main-nav-capsule, html:not(.dark) .site-header .main-nav-capsule { display: none !important; }
        }

        @media (max-width: 640px) {
            
            .site-header .brand-logo-text { font-size: 1rem !important; }
            
        }

        @media (max-width: 768px) {
            .site-header,
            html:not(.dark) .site-header,
            html.dark .site-header,
            header#main-site-header {
                padding-top: 0.75rem !important;
                padding-bottom: 0.75rem !important;
                -webkit-backdrop-filter: none !important;
                backdrop-filter: none !important;
            }
            html:not(.dark) .site-header {
                background: #ffffff !important;
                border-bottom: 1px solid rgba(0, 0, 0, 0.08) !important;
            }
            html:not(.dark) .site-header .mobile-menu-btn {
                background: rgba(0, 0, 0, 0.05) !important;
                border: 1px solid rgba(0, 0, 0, 0.08) !important;
                color: #071326 !important;
            }
            html.dark .site-header {
                background: #071326 !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            }
            .hero-ambient-orb,
            .ambient-blur-orb,
            .ambient-orb,
            div.blur-3xl:not([class*="backdrop-blur"]),
            div.blur-2xl:not([class*="backdrop-blur"]),
            div.blur-xl:not([class*="backdrop-blur"]) {
                display: none !important;
                filter: none !important;
                -webkit-filter: none !important;
            }
            html.dark .site-header .mobile-menu-btn {
                background: rgba(255, 255, 255, 0.08) !important;
                border: 1px solid rgba(255, 255, 255, 0.14) !important;
                color: #ffffff !important;
            }
        }
</style>

</head>
<body x-data="{ mobileMenuOpen: false, tecModalOpen: false, tecService: 'Consultoria e Transformação Digital', tecNome: '', tecEmail: '', tecTelefone: '', tecEmpresa: '', tecDetalhes: '', tecSubmitting: false, tecProtocol: '', tecError: '' }">

    <!-- ============================================================ -->
    <!-- DUAL THEME HEADER (Dark top -> Light scrolled)               -->
    <!-- ============================================================ -->
    <header id="main-site-header" class="site-header px-4 sm:px-6 lg:px-8 py-3.5 sm:py-4 transition-all duration-300">
        <div class="site-header-inner max-w-7xl mx-auto flex items-center justify-between gap-4">
            
            <!-- Logo Oficial -->
            <div class="header-col-logo flex-1 flex items-center gap-2 sm:gap-4 justify-start min-w-0 z-10">
                <a href="/" class="flex items-center gap-2.5 sm:gap-3 group text-decoration-none select-none" title="Ir para a página inicial (Portal RACHI)">
                    <picture class="flex items-center shrink-0">
                        <source srcset="/images/areas/rachi-tec.webp" type="image/webp">
                        <img src="/images/areas/rachi-tec.png" 
                             onerror="this.onerror=null; this.src='/images/areas/rachi-tec.png'" 
                             alt="RACHI Tec" 
                             class="brand-logo-img transition-transform duration-200 group-hover:scale-105 filter drop-shadow-[0_2px_8px_rgba(0,163,224,0.35)]">
                    </picture>
                </a>
            </div>

            <!-- Main Navigation -->
            <div class="header-col-nav flex-shrink-0 hidden lg:flex items-center justify-center px-2">
            <nav class="flex items-center main-nav-capsule flex-shrink-0">
                <a href="/" class="nav-link cursor-pointer">
                    <span>Home</span>
                </a>
                <!-- Sobre Nós Dropdown -->
                <div class="relative" x-data="{ openSobre: false }" @click.outside="openSobre = false" @keydown.escape.window="openSobre = false">
                    <button type="button" @click.stop="openSobre = !openSobre" class="nav-link flex items-center gap-1.5 focus:outline-none cursor-pointer">
                        <span>Sobre Nós</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="opacity-70 transition-transform duration-200" :class="openSobre ? 'rotate-180 text-[#00a3e0]' : ''">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div x-show="openSobre" x-cloak style="display: none;"
                         class="header-dropdown absolute top-full left-0 mt-2 w-56 bg-white/95 dark:bg-[#071326]/95 backdrop-blur-2xl border border-slate-200/90 dark:border-white/15 rounded-2xl shadow-xl dark:shadow-2xl p-2 z-50 text-sm space-y-1">
                        <a href="/sobre" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                            <span class="w-7 h-7 rounded-lg bg-blue-500/15 text-blue-400 flex items-center justify-center shrink-0"><i data-lucide="info" class="w-4 h-4"></i></span>
                            <span class="font-medium text-xs">Quem somos</span>
                        </a>
                        <a href="/sobre#especialistas" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                            <span class="w-7 h-7 rounded-lg bg-sky-500/15 text-sky-500 flex items-center justify-center shrink-0"><i data-lucide="users" class="w-4 h-4"></i></span>
                            <span class="font-medium text-xs">Especialistas RACHI</span>
                        </a>
                        <a href="/o-que-fazemos" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                            <span class="w-7 h-7 rounded-lg bg-cyan-500/15 text-cyan-400 flex items-center justify-center shrink-0"><i data-lucide="layers" class="w-4 h-4"></i></span>
                            <span class="font-medium text-xs">O que fazemos</span>
                        </a>
                        <a href="/#diferencial" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                            <span class="w-7 h-7 rounded-lg bg-emerald-500/15 text-emerald-400 flex items-center justify-center shrink-0"><i data-lucide="sparkles" class="w-4 h-4"></i></span>
                            <span class="font-medium text-xs">O nosso diferencial</span>
                        </a>
                        <a href="/#missao" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                            <span class="w-7 h-7 rounded-lg bg-indigo-500/15 text-indigo-400 flex items-center justify-center shrink-0"><i data-lucide="compass" class="w-4 h-4"></i></span>
                            <span class="font-medium text-xs">Missão, visão e valores</span>
                        </a>
                        <a href="/parceiros" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                            <span class="w-7 h-7 rounded-lg bg-amber-500/15 text-amber-400 flex items-center justify-center shrink-0"><i data-lucide="handshake" class="w-4 h-4"></i></span>
                            <span class="font-medium text-xs">Parceiros</span>
                        </a>
                        <a href="/depoimentos" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-300 hover:text-[#0050f0] dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-blue-600/20 transition">
                            <span class="w-7 h-7 rounded-lg bg-pink-500/15 text-pink-400 flex items-center justify-center shrink-0"><i data-lucide="message-square" class="w-4 h-4"></i></span>
                            <span class="font-medium text-xs">Testemunhos</span>
                        </a>
                    </div>
                </div>
                
                <!-- Soluções Dropdown -->
                <div class="relative" x-data="{ openSol: false }" @click.outside="openSol = false" @keydown.escape.window="openSol = false" >
                    <button @click.stop="openSol = !openSol" class="nav-link flex items-center gap-1.5 focus:outline-none active cursor-pointer">
                        <span>Soluções</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="opacity-70 transition-transform duration-200" :class="openSol ? 'rotate-180 text-[#00a3e0]' : ''">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div x-show="openSol" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         x-cloak
                         class="header-dropdown absolute top-full left-0 mt-3 w-80 bg-white/95 dark:bg-[#071326]/95 backdrop-blur-2xl border border-slate-200/90 dark:border-white/15 rounded-2xl shadow-2xl p-2.5 z-50 text-sm space-y-1.5 transition-colors">
                        
                        <a href="/capital" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-emerald-500/15 text-slate-700 dark:text-slate-300 hover:text-emerald-600 dark:hover:text-emerald-300 transition group">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-emerald-500/15 text-emerald-400 flex items-center justify-center font-black text-xs">01</span>
                                <div>
                                    <div class="font-bold text-xs dropdown-title">RACHI Human Capital</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 dropdown-desc">Pessoas &amp; Gestão</div>
                                </div>
                            </div>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 opacity-0 group-hover:opacity-100 -translate-x-1 group-hover:translate-x-0 transition"></i>
                        </a>

                        <a href="/academy" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-indigo-500/15 text-slate-700 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition group">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-indigo-500/15 text-indigo-400 flex items-center justify-center font-black text-xs">02</span>
                                <div>
                                    <div class="font-bold text-xs dropdown-title">RACHI Academy</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 dropdown-desc">Capacitação &amp; Ensino</div>
                                </div>
                            </div>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 opacity-0 group-hover:opacity-100 -translate-x-1 group-hover:translate-x-0 transition"></i>
                        </a>

                        <a href="/tec" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-sky-500/15 text-sky-400 transition group">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-sky-500/20 text-sky-400 flex items-center justify-center font-black text-xs">03</span>
                                <div>
                                    <div class="font-bold text-xs dropdown-title text-sky-300">RACHI Tec</div>
                                    <div class="text-[11px] text-sky-400/80 dropdown-desc">Sistemas &amp; TI</div>
                                </div>
                            </div>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 opacity-100 transition"></i>
                        </a>

                        <a href="/print" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-amber-500/15 text-slate-700 dark:text-slate-300 hover:text-amber-600 dark:hover:text-amber-300 transition group">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-amber-500/15 text-amber-400 flex items-center justify-center font-black text-xs">04</span>
                                <div>
                                    <div class="font-bold text-xs dropdown-title">RACHI Print</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 dropdown-desc">Gráfica &amp; Produção</div>
                                </div>
                            </div>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 opacity-0 group-hover:opacity-100 -translate-x-1 group-hover:translate-x-0 transition"></i>
                        </a>
                    </div>
                </div>

                <a href="#servicos-tec" class="nav-link">
                    <span>Serviços</span>
                </a>

                <a href="/loja" class="nav-link">
                    <span>Loja</span>
                </a>

                <a href="/contacto" class="nav-link">
                    <span>Contacto</span>
                </a>
            </nav>
            </div>

            <!-- Header Actions: Preferências & Acesso -->
            <div class="header-col-auth flex-1 flex items-center justify-end min-w-0 gap-2 sm:gap-2.5 z-10">
                @include('components.header-preferences')

                @auth
                <div class="relative" x-data="{ userMenuDropdown: false }" @click.outside="userMenuDropdown = false">
                    <button @click.stop="userMenuDropdown = !userMenuDropdown"
                        class="flex items-center gap-2 py-1.5 px-3 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-white/10 dark:hover:bg-white/15 transition cursor-pointer select-none">
                        <span class="text-xs font-bold text-slate-800 dark:text-white max-w-[120px] truncate">
                            {{ auth()->user()->name }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="userMenuDropdown" x-cloak class="absolute right-0 top-full mt-2 w-56 bg-white dark:bg-[#071326] border border-slate-200 dark:border-white/15 rounded-2xl shadow-2xl p-2 z-50 text-xs space-y-1">
                        <div class="px-3 py-2 border-b border-slate-100 dark:border-white/10">
                            <p class="font-bold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="/cliente/dashboard" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-50 dark:hover:bg-white/5 text-slate-700 dark:text-slate-300 font-medium">
                            <span>Área do Cliente</span>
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
                @endauth

                <button type="button" @click="openTecQuoteModal('Consultoria & Infraestrutura TI', 'RACHI Tec')" onclick="return window.rachiOpenTecQuoteModal('Consultoria & Infraestrutura TI', 'RACHI Tec')" class="btn-cta-unit btn-cta-tec hidden sm:inline-flex">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="4" width="16" height="16" rx="2"/>
                        <rect x="9" y="9" width="6" height="6"/>
                        <path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>
                    </svg>
                    <span>Solicitar Proposta</span>
                </button>

                <!-- Mobile Menu Button -->
                <button @click.stop="mobileMenuOpen = !mobileMenuOpen" class="mobile-menu-btn lg:hidden p-2 rounded-xl hover:text-[#00a3e0] focus:outline-none cursor-pointer" aria-label="Menu Principal">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown (Floating Overlay) -->
        <div x-show="mobileMenuOpen" @click.outside="mobileMenuOpen = false" x-cloak class="header-dropdown absolute top-full left-3 right-3 mt-2 lg:hidden bg-white/98 dark:bg-[#071326]/98 text-slate-800 dark:text-white backdrop-blur-2xl border border-slate-200 dark:border-white/10 px-6 py-4 space-y-3 shadow-2xl rounded-2xl transition-colors z-50">
            <!-- Top Bar de Preferências Mobile: Idioma & Tema -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-200/80 dark:border-white/10 notranslate">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Preferências</span>
                <div class="flex items-center gap-2">
                    <div class="relative" x-data="{ mobileLangOpen: false }" @click.outside="mobileLangOpen = false">
                        <button type="button" @click="mobileLangOpen = !mobileLangOpen"
                                class="flex items-center gap-1.5 h-8.5 px-3 rounded-full bg-slate-100 hover:bg-slate-200/80 dark:bg-white/10 dark:hover:bg-white/15 border border-slate-200 dark:border-white/15 text-xs font-bold text-slate-800 dark:text-white transition"
                                title="Alterar Idioma">
                            <svg class="w-3.5 h-3.5 text-[#00a3e0]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                            </svg>
                            <span class="rachi-lang-fab-label">PT</span>
                            <svg class="w-2.5 h-2.5 opacity-60" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="mobileLangOpen" x-cloak class="absolute right-0 top-full mt-2 w-48 bg-white dark:bg-[#071326] border border-slate-200 dark:border-white/15 rounded-xl shadow-2xl p-1.5 z-50 text-xs space-y-1">
                            <button type="button" @click="mobileLangOpen = false; if(typeof window.setRachiLanguage==='function') window.setRachiLanguage('pt')" class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5 text-slate-800 dark:text-white font-medium text-left">
                                <span>🇦🇴 Português (PT)</span>
                            </button>
                            <button type="button" @click="mobileLangOpen = false; if(typeof window.setRachiLanguage==='function') window.setRachiLanguage('en')" class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5 text-slate-800 dark:text-white font-medium text-left">
                                <span>🇬🇧 English (EN)</span>
                            </button>
                            <button type="button" @click="mobileLangOpen = false; if(typeof window.setRachiLanguage==='function') window.setRachiLanguage('zh-CN')" class="w-full flex items-center justify-between px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5 text-slate-800 dark:text-white font-medium text-left">
                                <span>🇨🇳 中文 (ZH)</span>
                            </button>
                        </div>
                    </div>
                    <button type="button"
                            onclick="if(typeof toggleRachiTheme==='function'){toggleRachiTheme()}else if(typeof window.toggleRachiTheme==='function'){window.toggleRachiTheme()}"
                            class="w-[34px] h-[34px] rounded-full flex items-center justify-center bg-slate-100 hover:bg-slate-200/80 dark:bg-white/10 dark:hover:bg-white/15 border border-slate-200 dark:border-white/15 text-slate-800 dark:text-amber-400 transition cursor-pointer"
                            aria-label="Alternar Tema" title="Alternar entre Modo Claro e Modo Escuro">
                        <svg class="w-4 h-4 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                    </button>
                </div>
            </div>
            <a href="/" class="block font-medium py-1.5 text-slate-800 dark:text-white hover:text-[#00a3e0]">Home</a>
            <div class="border-t border-slate-200 dark:border-white/10 pt-2">
                <span class="text-xs uppercase font-bold text-[#00a3e0] tracking-wider">Soluções</span>
                <div class="pl-3 mt-1 space-y-1.5">
                    <a href="/capital" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-emerald-400">RACHI Human Capital</a>
                    <a href="/academy" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-indigo-400">RACHI Academy</a>
                    <a href="/tec" class="block text-sm text-sky-400 font-bold">RACHI Tec</a>
                    <a href="/print" class="block text-sm text-slate-600 dark:text-slate-400 hover:text-amber-400">RACHI Print</a>
                </div>
            </div>
            <div class="border-t border-white/10 pt-2 space-y-1">
                <a href="#servicos-tec" @click="mobileMenuOpen = false" class="block font-medium py-1 text-slate-700 dark:text-slate-300 hover:text-sky-500 dark:hover:text-white">Os nossos serviços</a>
                <a href="/contacto" class="block font-medium py-1 text-[#00a3e0] font-bold">Pedir Proposta / Contacto</a>
            </div>
        </div>
    </header>

        <!-- Header Scroll Script -->
    <script>
        (function() {
            function updateHeaderScroll() {
                var header = document.getElementById('main-site-header') || document.querySelector('.site-header');
                if (!header) return;
                if (window.scrollY > 20) {
                    header.classList.add('header-scrolled');
                } else {
                    header.classList.remove('header-scrolled');
                }
            }
            window.addEventListener('scroll', updateHeaderScroll, { passive: true });
            window.addEventListener('DOMContentLoaded', updateHeaderScroll);
            updateHeaderScroll();
        })();
    </script>

    <!-- ============================================================ -->
    <!-- MAIN CONTENT                                                 -->
    <!-- ============================================================ -->
    <main class="flex-1" style="padding-top: 75px;">
        
        <!-- ======================================================== -->
        <!-- 1. HERO BANNER: RACHI TEC — TECNOLOGIA PARA CRESCER     -->
        <!-- ======================================================== -->
        <!-- Breadcrumbs Navigation Bar (Theme Adaptive) -->
        <div class="breadcrumb-nav-bar py-3 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <nav class="flex items-center gap-2 text-xs font-medium">
                    <a href="/" class="hover:text-sky-500 transition cursor-pointer">Início</a>
                    <span class="opacity-50">/</span>
                    <span class="opacity-70">Soluções</span>
                    <span class="opacity-50">/</span>
                    <span class="text-[#00a3e0] font-bold">RACHI Tec</span>
                </nav>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- 1. HERO BANNER: RACHI TEC — TECNOLOGIA PARA CRESCER     -->
        <!-- ======================================================== -->
        <section id="tec-hero-banner" class="relative w-full bg-[#eef2f6] dark:bg-[#030d1c] overflow-hidden select-none transition-colors duration-300">
            <!-- 2048 x 710 Aspect Ratio Container -->
            <div class="hero-carousel-container w-full" style="aspect-ratio: 2048 / 710;">
                
                <!-- Dark Mode Artwork (Default & Dark) -->
                <img src="{{ asset('images/tec-hero-banner@2x.png') }}"
                     alt="TECNOLOGIA PARA CRESCER — AS MELHORES SOLUÇÕES PASSAM PELA RACHI TEC"
                     class="w-full h-full object-cover hidden dark:block select-none pointer-events-none">
                
                <!-- Light Mode Artwork -->
                <img src="{{ asset('images/tec-hero-banner-light@2x.png') }}"
                     alt="TECNOLOGIA PARA CRESCER — AS MELHORES SOLUÇÕES PASSAM PELA RACHI TEC"
                     class="w-full h-full object-cover block dark:hidden select-none pointer-events-none">

                <!-- Hotspot Desktop: VER LOJA RACHI TEC -->
                <a href="/loja"
                   class="hidden sm:block absolute z-20 group rounded-2xl transition-all duration-300 hover:scale-[1.03] active:scale-95 cursor-pointer"
                   style="left: 7.76%; top: 82.39%; width: 15.23%; height: 8.17%; outline: none !important; border: none !important; box-shadow: none !important; -webkit-tap-highlight-color: transparent;"
                   title="Explorar Loja RACHI Tec"
                   aria-label="Ver Loja RACHI Tec">
                    <span class="absolute inset-0 rounded-2xl transition-all duration-300 tec-hotspot-pulse group-hover:shadow-[0_0_35px_rgba(212,238,48,0.9)] pointer-events-none"></span>
                </a>

                <!-- Link Touch Overlay no Mobile (Toda a área do banner ativa a loja) -->
                <a href="/loja"
                   class="sm:hidden absolute inset-0 z-10 cursor-pointer"
                   title="Explorar Loja RACHI Tec"
                   aria-label="Ver Loja RACHI Tec">
                </a>
            </div>

            <!-- Faixa CTA Mobile Direta da Loja -->
            <div class="sm:hidden bg-slate-100 dark:bg-[#071326] border-b border-slate-200 dark:border-white/10 px-4 py-2.5 flex items-center justify-between text-xs">
                <span class="text-slate-700 dark:text-slate-300 flex items-center gap-1.5 font-medium">
                    <span class="text-[#d4ee30]">⚡</span>
                    Equipamentos &amp; Produtos TI
                </span>
                <a href="/loja" class="inline-flex items-center gap-1 font-bold text-[#00a3e0] hover:underline">
                    <span>Ver Loja</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </section>

        <!-- ======================================================== -->
        <!-- 4 FEATURE CARDS: Suporte, Instalação, Entrega, Garantia -->
        <!-- ======================================================== -->
        <section class="feature-cards-strip w-full shadow-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x feature-card-divider">
                    
                    <!-- 1. Suporte Técnico -->
                    <div class="flex items-center gap-4 px-4 sm:px-6 py-3.5 sm:py-2 group">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-105"
                             style="background-color: #d97706;">
                            <svg class="w-6 h-6 text-white transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                                <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="font-extrabold text-[15px] sm:text-base leading-tight font-heading feature-card-title">
                                Suporte Técnico
                            </div>
                            <div class="text-xs mt-1 truncate feature-card-desc">
                                Equipa RACHI Tec dedicada
                            </div>
                        </div>
                    </div>

                    <!-- 2. Instalação Incluída -->
                    <div class="flex items-center gap-4 px-4 sm:px-6 py-3.5 sm:py-2 group">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-105"
                             style="background-color: #00a3e0;">
                            <svg class="w-6 h-6 text-white transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="4" width="16" height="16" rx="2"></rect>
                                <rect x="9" y="9" width="6" height="6"></rect>
                                <line x1="9" y1="1" x2="9" y2="4"></line>
                                <line x1="15" y1="1" x2="15" y2="4"></line>
                                <line x1="9" y1="20" x2="9" y2="23"></line>
                                <line x1="15" y1="20" x2="15" y2="23"></line>
                                <line x1="20" y1="9" x2="23" y2="9"></line>
                                <line x1="20" y1="15" x2="23" y2="15"></line>
                                <line x1="1" y1="9" x2="4" y2="9"></line>
                                <line x1="1" y1="15" x2="4" y2="15"></line>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="font-extrabold text-[15px] sm:text-base leading-tight font-heading feature-card-title">
                                Instalação Incluída
                            </div>
                            <div class="text-xs mt-1 truncate feature-card-desc">
                                Configuração no local
                            </div>
                        </div>
                    </div>

                    <!-- 3. Entrega em Luanda -->
                    <div class="flex items-center gap-4 px-4 sm:px-6 py-3.5 sm:py-2 group">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-105"
                             style="background-color: #d90466;">
                            <svg class="w-6 h-6 text-white transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="3" width="15" height="13"></rect>
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                <circle cx="18.5" cy="18.5" r="2.5"></circle>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="font-extrabold text-[15px] sm:text-base leading-tight font-heading feature-card-title">
                                Entrega em Luanda
                            </div>
                            <div class="text-xs mt-1 truncate feature-card-desc">
                                Em dias úteis
                            </div>
                        </div>
                    </div>

                    <!-- 4. Garantia RACHI -->
                    <div class="flex items-center gap-4 px-4 sm:px-6 py-3.5 sm:py-2 group">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-105"
                             style="background-color: #16a34a;">
                            <svg class="w-6 h-6 text-white transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <polyline points="9 12 11 14 15 10"></polyline>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="font-extrabold text-[15px] sm:text-base leading-tight font-heading feature-card-title">
                                Garantia RACHI
                            </div>
                            <div class="text-xs mt-1 truncate feature-card-desc">
                                Assistência pós-venda
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ======================================================== -->
        <!-- 2. OS NOSSOS SERVIÇOS (As 5 Soluções Especializadas)    -->
        <!-- ======================================================== -->
        <section id="servicos-tec" class="py-12 sm:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-16 tec-reveal">
                <span class="tag-services-pill text-[#00a3e0] font-bold text-xs uppercase tracking-widest bg-sky-50 px-3.5 py-1.5 rounded-full border border-sky-200">
                    Os nossos serviços
                </span>
                
                <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white mt-4 tracking-tight">
                    Escolha o serviço ideal para impulsionar o seu negócio
                </h2>

                <p class="text-slate-600 dark:text-slate-400 text-sm sm:text-lg mt-3.5 leading-relaxed">
                    Soluções completas e especializadas para apoiar todas as etapas da sua empresa.
                </p>
            </div>

            <!-- Grade de Serviços (5 Serviços Oficiais com Imagens e Personagens RACHI) -->
            <!-- Linha 1: 3 Serviços -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">

                <!-- SERVIÇO 1: Consultoria em transformação digital -->
                <a href="{{ route('tec.service.show', 'consultoria-transformacao-digital') }}" class="service-card card-accent-sky group text-decoration-none tec-reveal delay-100">
                    <div>
                        <!-- Imagem Oficial do Serviço com Logótipo RACHI no Fundo -->
                        <div class="relative w-full h-48 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-800/80 shadow-xs">
                            <img src="{{ asset('images/services/service-consultoria-transformacao-digital.jpg') }}" alt="Consultoria em transformação digital" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                            <span class="badge-category badge-cat-sky absolute top-3 right-3 shadow-md backdrop-blur-md">
                                01 • Estratégia
                            </span>
                        </div>

                        <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug group-hover:text-[#00a3e0] transition-colors">
                            Consultoria em transformação digital
                        </h3>

                        <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed min-h-[44px]">
                            Apoio estratégico para modernizar a empresa com tecnologia, processos e cultura digital.
                        </p>

                        <!-- 3 Bullets Oficiais -->
                        <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800/80 space-y-2.5">
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-sky">✓</span>
                                <span>Roteiro de transformação</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-sky">✓</span>
                                <span>Priorização de investimentos</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-sky">✓</span>
                                <span>Acompanhamento da implementação</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80">
                        <div class="flex items-baseline justify-between mb-3.5">
                            <span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">A partir de</span>
                            <div class="text-right">
                                <span class="text-xl font-black text-slate-900 dark:text-white">120.000 Kz</span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">projeto base</span>
                            </div>
                        </div>

                        <div class="w-full py-3 px-4 rounded-xl bg-slate-900 dark:bg-slate-800 text-white font-bold text-xs transition-all duration-300 flex items-center justify-center gap-2 group-hover:bg-[#00a3e0] group-hover:shadow-lg group-hover:shadow-sky-500/25">
                            <span>Ver Detalhes &amp; Aderir</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1.5"></i>
                        </div>
                    </div>
                </a>

                <!-- SERVIÇO 2: Criação de websites -->
                <a href="{{ route('tec.service.show', 'criacao-websites') }}" class="service-card card-accent-indigo group text-decoration-none tec-reveal delay-200">
                    <div>
                        <!-- Imagem Oficial do Serviço com Logótipo RACHI no Fundo -->
                        <div class="relative w-full h-48 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-800/80 shadow-xs">
                            <img src="{{ asset('images/services/service-criacao-websites.jpg') }}" alt="Criação de websites" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                            <span class="badge-category badge-cat-indigo absolute top-3 right-3 shadow-md backdrop-blur-md">
                                02 • Presença Online
                            </span>
                        </div>

                        <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug group-hover:text-indigo-500 transition-colors">
                            Criação de websites
                        </h3>

                        <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed min-h-[44px]">
                            Desenvolvimento de websites institucionais, páginas comerciais e lojas online responsivas.
                        </p>

                        <!-- 3 Bullets Oficiais -->
                        <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800/80 space-y-2.5">
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-indigo">✓</span>
                                <span>Design moderno e responsivo</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-indigo">✓</span>
                                <span>SEO e performance</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-indigo">✓</span>
                                <span>Gestão de conteúdos simples</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80">
                        <div class="flex items-baseline justify-between mb-3.5">
                            <span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">A partir de</span>
                            <div class="text-right">
                                <span class="text-xl font-black text-slate-900 dark:text-white">95.000 Kz</span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">taxa única</span>
                            </div>
                        </div>

                        <div class="w-full py-3 px-4 rounded-xl bg-slate-900 dark:bg-slate-800 text-white font-bold text-xs transition-all duration-300 flex items-center justify-center gap-2 group-hover:bg-[#6366f1] group-hover:shadow-lg group-hover:shadow-indigo-500/25">
                            <span>Ver Detalhes &amp; Aderir</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1.5"></i>
                        </div>
                    </div>
                </a>

                <!-- SERVIÇO 3: Digitalização de processos empresariais -->
                <a href="{{ route('tec.service.show', 'digitalizacao-processos') }}" class="service-card card-accent-amber group text-decoration-none tec-reveal delay-300">
                    <div>
                        <!-- Imagem Oficial do Serviço com Logótipo RACHI no Fundo -->
                        <div class="relative w-full h-48 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-800/80 shadow-xs">
                            <img src="{{ asset('images/services/service-digitalizacao-processos.jpg') }}" alt="Digitalização de processos empresariais" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                            <span class="badge-category badge-cat-amber absolute top-3 right-3 shadow-md backdrop-blur-md">
                                03 • Automação
                            </span>
                        </div>

                        <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug group-hover:text-amber-500 transition-colors">
                            Digitalização de processos empresariais
                        </h3>

                        <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed min-h-[44px]">
                            Mapeamos e digitalizamos processos internos para reduzir papel, erros e tempos de operação.
                        </p>

                        <!-- 3 Bullets Oficiais -->
                        <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800/80 space-y-2.5">
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-amber">✓</span>
                                <span>Diagnóstico de processos</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-amber">✓</span>
                                <span>Automação de fluxos</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-amber">✓</span>
                                <span>Ganho de eficiência operacional</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80">
                        <div class="flex items-baseline justify-between mb-3.5">
                            <span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">A partir de</span>
                            <div class="text-right">
                                <span class="text-xl font-black text-slate-900 dark:text-white">140.000 Kz</span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">projeto base</span>
                            </div>
                        </div>

                        <div class="w-full py-3 px-4 rounded-xl bg-slate-900 dark:bg-slate-800 text-white font-bold text-xs transition-all duration-300 flex items-center justify-center gap-2 group-hover:bg-[#f59e0b] group-hover:shadow-lg group-hover:shadow-amber-500/25">
                            <span>Ver Detalhes &amp; Aderir</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1.5"></i>
                        </div>
                    </div>
                </a>

            </div>

            <!-- Linha 2: 2 Serviços Centralizados e Harmonizados -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto mt-8 items-stretch">

                <!-- SERVIÇO 4: Implementação de sistemas de gestão -->
                <a href="{{ route('tec.service.show', 'implementacao-sistemas-gestao') }}" class="service-card card-accent-emerald group text-decoration-none tec-reveal delay-150">
                    <div>
                        <!-- Imagem Oficial do Serviço com Logótipo RACHI no Fundo -->
                        <div class="relative w-full h-48 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-800/80 shadow-xs">
                            <img src="{{ asset('images/services/service-implementacao-sistemas-gestao.jpg') }}" alt="Implementação de sistemas de gestão" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                            <span class="badge-category badge-cat-emerald absolute top-3 right-3 shadow-md backdrop-blur-md">
                                04 • ERP &amp; Gestão
                            </span>
                        </div>

                        <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug group-hover:text-emerald-500 transition-colors">
                            Implementação de sistemas de gestão
                        </h3>

                        <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed min-h-[44px]">
                            Implementação e configuração de sistemas de gestão adaptados à realidade da sua empresa.
                        </p>

                        <!-- 3 Bullets Oficiais -->
                        <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800/80 space-y-2.5">
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-emerald">✓</span>
                                <span>Sistemas sob medida</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-emerald">✓</span>
                                <span>Integração com processos actuais</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-emerald">✓</span>
                                <span>Formação da equipa utilizadora</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80">
                        <div class="flex items-baseline justify-between mb-3.5">
                            <span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">A partir de</span>
                            <div class="text-right">
                                <span class="text-xl font-black text-slate-900 dark:text-white">160.000 Kz</span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">implantação base</span>
                            </div>
                        </div>

                        <div class="w-full py-3 px-4 rounded-xl bg-slate-900 dark:bg-slate-800 text-white font-bold text-xs transition-all duration-300 flex items-center justify-center gap-2 group-hover:bg-[#10b981] group-hover:shadow-lg group-hover:shadow-emerald-500/25">
                            <span>Ver Detalhes &amp; Aderir</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1.5"></i>
                        </div>
                    </div>
                </a>

                <!-- SERVIÇO 5: Suporte técnico especializado -->
                <a href="{{ route('tec.service.show', 'suporte-tecnico-especializado') }}" class="service-card card-accent-cyan group text-decoration-none tec-reveal delay-250">
                    <div>
                        <!-- Imagem Oficial do Serviço com Logótipo RACHI no Fundo -->
                        <div class="relative w-full h-48 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-800/80 shadow-xs">
                            <img src="{{ asset('images/services/service-suporte-tecnico-especializado.jpg') }}" alt="Suporte técnico especializado" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                            <span class="badge-category badge-cat-cyan absolute top-3 right-3 shadow-md backdrop-blur-md">
                                05 • Helpdesk &amp; Manutenção
                            </span>
                        </div>

                        <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug group-hover:text-cyan-500 transition-colors">
                            Suporte técnico especializado
                        </h3>

                        <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed min-h-[44px]">
                            Assistência técnica contínua a sistemas, equipamentos e utilizadores para manter a operação estável.
                        </p>

                        <!-- 3 Bullets Oficiais -->
                        <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800/80 space-y-2.5">
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-cyan">✓</span>
                                <span>Atendimento remoto e presencial</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-cyan">✓</span>
                                <span>Manutenção preventiva e corretiva</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium">
                                <span class="card-bullet bullet-cyan">✓</span>
                                <span>Segurança e cópias de segurança</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80">
                        <div class="flex items-baseline justify-between mb-3.5">
                            <span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">A partir de</span>
                            <div class="text-right">
                                <span class="text-xl font-black text-slate-900 dark:text-white">75.000 Kz</span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">/ mês</span>
                            </div>
                        </div>

                        <div class="w-full py-3 px-4 rounded-xl bg-slate-900 dark:bg-slate-800 text-white font-bold text-xs transition-all duration-300 flex items-center justify-center gap-2 group-hover:bg-[#06b6d4] group-hover:shadow-lg group-hover:shadow-cyan-500/25">
                            <span>Ver Detalhes &amp; Aderir</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1.5"></i>
                        </div>
                    </div>
                </a>

            </div>

        </section>

        <!-- ======================================================== -->
        <!-- 3. CTA SECTION (Contacto & Proposta)                     -->
        <!-- ======================================================== -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24 tec-reveal delay-100">
            <div class="relative rounded-3xl p-6 sm:p-14 bg-gradient-to-br from-[#071326] via-[#0d1f3d] to-[#071326] border border-sky-500/30 overflow-hidden shadow-2xl text-center text-white">
                <div class="hidden md:block absolute -top-20 -right-20 w-80 h-80 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="hidden md:block absolute -bottom-20 -left-20 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 max-w-2xl mx-auto space-y-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#00a3e0] px-3.5 py-1.5 rounded-full bg-sky-500/15 border border-sky-500/30">
                        Modernização Tecnológica
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-black text-white">
                        Pronto para transformar digitalmente a sua empresa?
                    </h2>
                    <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                        Converse com a equipa de engenheiros e consultores da RACHI Tec e receba um plano estruturado para modernizar sistemas, processos e presença online.
                    </p>
                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-4">
                        <button type="button" @click="tecModalOpen = true" class="btn-cta-blue text-sm px-6 py-3.5 cursor-pointer inline-flex items-center gap-2">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                            <span>Pedir Proposta Imediata</span>
                        </button>
                        <a href="https://wa.me/244972888585?text=Ol%C3%A1!%20Gostaria%20de%20solicitar%20uma%20proposta%20de%20tecnologia%20com%20a%20RACHI%20Tec." target="_blank" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold text-sm transition">
                            <i data-lucide="message-circle" class="w-4 h-4 text-emerald-400"></i>
                            <span>WhatsApp Direto</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- ============================================================ -->
    <!-- FOOTER                                                       -->
    <!-- ============================================================ -->
    <footer class="bg-slate-100 dark:bg-[#071326] text-slate-700 dark:text-slate-300 pt-16 pb-28 sm:pb-12 border-t border-slate-200 dark:border-slate-800 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div>
                    <!-- Footer Logo Oficial RACHI Tec -->
                    <a href="/" class="inline-flex items-center gap-2.5 mb-4 group text-decoration-none">
                        <picture class="flex items-center">
                            <source srcset="/images/areas/rachi-tec.webp" type="image/webp">
                            <img src="/images/areas/rachi-tec.png" 
                                 onerror="this.onerror=null; this.src='/images/areas/rachi-tec.png'" 
                                 alt="RACHI Tec" 
                                 class="h-8 w-auto object-contain filter drop-shadow-[0_0_4px_rgba(255,255,255,0.35)] group-hover:scale-105 transition-all">
                        </picture>
                        <span class="font-display font-bold text-base text-slate-900 dark:text-white">RACHI <span class="text-[#00a3e0]">Tec</span></span>
                    </a>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                        Digitalização, sistemas de gestão, websites, transformação digital e suporte técnico de padrão corporativo.
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-[#00a3e0] mb-3">Soluções RACHI</h4>
                    <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                        <li><a href="/capital" class="hover:text-emerald-400 transition">RACHI Human Capital</a></li>
                        <li><a href="/academy" class="hover:text-indigo-400 transition">RACHI Academy</a></li>
                        <li><a href="/tec" class="hover:text-sky-400 transition text-sky-400 font-bold">RACHI Tec</a></li>
                        <li><a href="/print" class="hover:text-amber-400 transition">RACHI Print</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-[#00a3e0] mb-3">Navegação</h4>
                    <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                        <li><a href="/" class="hover:text-slate-900 dark:hover:text-white transition">Portal RACHI</a></li>
                        <li><a href="#servicos-tec" class="hover:text-slate-900 dark:hover:text-white transition">Os nossos serviços</a></li>
                        <li><a href="/#sobre" class="hover:text-slate-900 dark:hover:text-white transition">Sobre a RACHI</a></li>
                        <li><a href="/contacto" class="hover:text-slate-900 dark:hover:text-white transition">Contacto</a></li>
                        <li><a href="/reclamacoes-e-denuncia" class="hover:text-slate-900 dark:hover:text-white transition">Reclamações e Denúncia</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-[#00a3e0] mb-3">Contacto</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400">Luanda — Angola</p>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Horário: Seg-Sex 08h às 17h</p>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-2">Atendimento remoto e presencial para empresas.</p>
                </div>
            </div>
            <div class="border-t border-slate-200 dark:border-slate-800/80 pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 dark:text-slate-400 gap-4">
                <div>&copy; 2026 <strong class="text-slate-900 dark:text-white">RACHI Tec</strong>. Todos os direitos reservados.</div>
                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="setRachiLanguage('pt')" data-rachi-lang="pt" class="hover:text-[#00a3e0] transition font-bold text-[#00a3e0] cursor-pointer" title="Português">PT</button>
                    <span class="text-slate-400 opacity-60">|</span>
                    <button type="button" onclick="setRachiLanguage('en')" data-rachi-lang="en" class="hover:text-[#00a3e0] transition opacity-70 cursor-pointer" title="English">EN</button>
                    <span class="text-slate-400 opacity-60">|</span>
                    <button type="button" onclick="setRachiLanguage('zh-CN')" data-rachi-lang="zh-CN" class="hover:text-[#00a3e0] transition opacity-70 cursor-pointer" title="中文 (Mandarim)">中文</button>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();

            const reveals = document.querySelectorAll('.tec-reveal');
            if ('IntersectionObserver' in window && reveals.length > 0) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('active');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });
                reveals.forEach(el => observer.observe(el));
            } else {
                reveals.forEach(el => el.classList.add('active'));
            }
        });
    </script>
    <!-- MODAL INTERATIVO DE PROPOSTA RACHI TEC -->
    <div x-show="tecModalOpen" x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">
        
        <div @click.away="tecModalOpen = false"
            class="bg-white dark:bg-[#071326] border border-slate-200 dark:border-white/15 rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative text-left"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            
            <button @click="tecModalOpen = false" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 dark:hover:text-white transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <div class="mb-5">
                <span class="text-xs uppercase font-extrabold tracking-widest text-[#00a3e0] block">RACHI Tec &bull; Proposta Técnica</span>
                <h3 class="text-xl sm:text-2xl font-black font-heading text-slate-900 dark:text-white mt-1">
                    Solicitar Proposta de TI
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-1">
                    Preencha os dados da sua empresa para receber uma estimativa e contacto da nossa equipa técnica.
                </p>
            </div>

            <div x-show="tecProtocol" x-cloak class="p-6 text-center space-y-3 bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-300 dark:border-emerald-700/50 rounded-2xl">
                <div class="w-12 h-12 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mx-auto">
                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                </div>
                <h4 class="text-lg font-bold text-slate-900 dark:text-white">Solicitação Registada com Sucesso!</h4>
                <p class="text-xs text-slate-600 dark:text-slate-300">O seu número de protocolo oficial:</p>
                <div class="py-2 px-4 rounded-xl bg-white dark:bg-[#071326] border border-emerald-400 font-mono font-bold text-sm text-emerald-600 dark:text-emerald-400 select-all" x-text="tecProtocol"></div>
                <button type="button" @click="tecModalOpen = false; tecProtocol = ''" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white dark:bg-white/10 dark:hover:bg-white/20 text-xs font-bold transition cursor-pointer">Concluir</button>
            </div>

            <form x-show="!tecProtocol" @submit.prevent="
                if(tecSubmitting) return;
                tecError = '';
                if(!tecNome.trim() || !tecTelefone.trim()) { tecError = 'Preencha o nome e o contacto.'; return; }
                tecSubmitting = true;
                fetch('/api/tec/solicitar-proposta', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ nome: tecNome, telefone: tecTelefone, email: tecEmail, empresa: tecEmpresa, servico: tecService, detalhes: tecDetalhes })
                })
                .then(r => r.json())
                .then(data => {
                    if(data.success && data.protocol) {
                        tecProtocol = data.protocol;
                    } else {
                        tecError = data.message || 'Erro ao submeter pedido.';
                    }
                })
                .catch(e => { tecError = 'Erro na comunicação com o servidor.'; })
                .finally(() => { tecSubmitting = false; });
            " class="space-y-4">
                <p x-show="tecError" x-text="tecError" class="text-xs text-rose-500 font-semibold"></p>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Serviço Pretendido</label>
                    <select x-model="tecService" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#00a3e0]">
                        <option value="Consultoria & Transformação Digital">Consultoria e Transformação Digital</option>
                        <option value="Criação de Websites & Aplicações">Criação de Websites & Aplicações</option>
                        <option value="Digitalização & Automação de Processos">Digitalização e Automação de Processos</option>
                        <option value="Implementação de Sistemas de Gestão (ERP/CRM)">Implementação de Sistemas de Gestão</option>
                        <option value="Suporte Técnico Especializado (Helpdesk)">Suporte Técnico Especializado</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Nome do Responsável *</label>
                    <input type="text" x-model="tecNome" required placeholder="Ex: Eng.º Casimiro Gundja" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#00a3e0]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Empresa / Organização</label>
                    <input type="text" x-model="tecEmpresa" placeholder="Ex: Empresa Lda." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#00a3e0]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Telefone / WhatsApp *</label>
                        <input type="tel" x-model="tecTelefone" required placeholder="Ex: +244 9..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#00a3e0]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">E-mail Corporativo</label>
                        <input type="email" x-model="tecEmail" placeholder="Ex: ti@empresa.ao" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#00a3e0]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">Detalhes da Necessidade</label>
                    <textarea x-model="tecDetalhes" rows="2" placeholder="Descreva brevemente o projeto ou desafio técnico..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#00a3e0]"></textarea>
                </div>

                <div class="pt-3 flex items-center justify-end gap-3">
                    <button type="button" @click="tecModalOpen = false" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 transition cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" :disabled="tecSubmitting" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#00a3e0] to-[#0284c7] hover:from-[#0284c7] hover:to-[#0369a1] text-white font-bold text-xs uppercase tracking-wider transition-all shadow-md shadow-sky-500/25 cursor-pointer inline-flex items-center gap-2 disabled:opacity-50">
                        <span x-text="tecSubmitting ? 'A Enviar...' : 'Solicitar Proposta'">Solicitar Proposta</span>
                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

<script src="/worker-public.js"></script>    @include('components.theme-toggle-fab')
</body>
</html>