<!DOCTYPE html>
<html lang="pt-AO" class="h-full">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RACHI — Portal Administrativo &amp; Área do Cliente</title>
    <meta name="description" content="Autenticação segura e gestão integrada das unidades TEC, PRINT, ACADEMY e HUMAN CAPITAL — RACHI.">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="manifest" href="/site.webmanifest">

    <!-- Anti-Flash Dark Mode Script -->
    <script>
        (function() {
            var theme = localStorage.getItem('rachi_theme');
            if (theme === 'dark' || (!theme && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();

        window.toggleRachiTheme = function() {
            var isDark = document.documentElement.classList.toggle('dark');
            var theme = isDark ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('rachi_theme', theme);
            window.dispatchEvent(new CustomEvent('rachi-theme-changed', { detail: { dark: isDark } }));
            return isDark;
        };
    </script>

    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/toast.css">
    <script src="/toast.js"></script>
    <script src="/auth-session.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', '"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        rachiNavy: '#071326',
                        rachiBlue: '#0050f0',
                        rachiCyan: '#00a3e0',
                        rachiGold: '#f5a800',
                    }
                }
            }
        };
    </script>

    <style>
        [x-cloak] { display: none !important; }
        a { text-decoration: none !important; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        /* MODO CLARO */
        html:not(.dark) body {
            background-color: #f4f6fb !important;
            color: #0f172a !important;
        }
        html:not(.dark) .login-sidebar {
            background-color: #ffffff !important;
            border-right: 1px solid #e2e8f0 !important;
        }
        html:not(.dark) .login-title { color: #0f172a !important; }
        html:not(.dark) .login-subtitle { color: #475569 !important; }
        html:not(.dark) .login-label { color: #334155 !important; }
        html:not(.dark) .input-rachi {
            background-color: #f8fafc !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #0f172a !important;
        }
        html:not(.dark) .input-rachi:focus {
            background-color: #ffffff !important;
            border-color: #0050f0 !important;
            box-shadow: 0 0 0 3px rgba(0, 80, 240, 0.18) !important;
            outline: none;
        }
        html:not(.dark) .input-rachi::placeholder { color: #94a3b8 !important; }
        html:not(.dark) .login-sublink { color: #475569 !important; }
        html:not(.dark) .login-sublink:hover { color: #0f172a !important; }
        html:not(.dark) .login-action-link { color: #0050f0 !important; }
        html:not(.dark) .login-action-link:hover { color: #0040d0 !important; }
        html:not(.dark) .login-footer-text { color: #64748b !important; }
        html:not(.dark) .logo-light-mode { display: block !important; }
        html:not(.dark) .logo-dark-mode { display: none !important; }

        /* MODO ESCURO */
        html.dark body {
            background-color: #071326 !important;
            color: #ffffff !important;
        }
        html.dark .login-sidebar {
            background-color: #0c1527 !important;
            border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        html.dark .login-title { color: #ffffff !important; }
        html.dark .login-subtitle { color: #94a3b8 !important; }
        html.dark .login-label { color: #cbd5e1 !important; }
        html.dark .input-rachi {
            background-color: #121d33 !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            color: #ffffff !important;
        }
        html.dark .input-rachi:focus {
            background-color: #16233d !important;
            border-color: #00a3e0 !important;
            box-shadow: 0 0 0 3px rgba(0, 163, 224, 0.22) !important;
            outline: none;
        }
        html.dark .input-rachi::placeholder { color: #64748b !important; }
        html.dark .login-sublink { color: #94a3b8 !important; }
        html.dark .login-sublink:hover { color: #ffffff !important; }
        html.dark .login-action-link { color: #38bdf8 !important; }
        html.dark .login-action-link:hover { color: #7dd3fc !important; }
        html.dark .login-footer-text { color: #64748b !important; }
        html.dark .logo-light-mode { display: none !important; }
        html.dark .logo-dark-mode { display: block !important; }

        @keyframes nebulaFlow {
            0% { transform: scale(1.02) translate(0px, 0px) rotate(0deg); }
            33% { transform: scale(1.06) translate(-10px, -6px) rotate(0.5deg); }
            66% { transform: scale(1.04) translate(8px, 10px) rotate(-0.5deg); }
            100% { transform: scale(1.02) translate(0px, 0px) rotate(0deg); }
        }
        .animate-nebula-flow {
            animation: nebulaFlow 28s ease-in-out infinite alternate;
            will-change: transform;
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-radius: 50%;
            border-top-color: #ffffff;
            animation: spin 0.7s linear infinite;
            display: none;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .feedback-msg {
            margin-top: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.75rem;
            display: none;
            line-height: 1.4;
        }
        .feedback-msg.error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #dc2626;
        }
        html.dark .feedback-msg.error { color: #f87171; }
        .feedback-msg.success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #059669;
        }
        html.dark .feedback-msg.success { color: #34d399; }
    </style>
</head>
<body class="min-h-screen selection:bg-[#00a3e0] selection:text-white">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-[26rem_1fr] xl:grid-cols-[28rem_1fr]">
        <!-- COLUNA ESQUERDA: FORMULÁRIO DE INÍCIO DE SESSÃO (ADMIN & CLIENTE) -->
        <section class="login-sidebar flex flex-col justify-between px-6 sm:px-12 pt-6 pb-8 relative z-20 min-h-screen transition-colors duration-300">

            <div class="w-full max-w-sm mx-auto mt-2 sm:mt-4 mb-auto">

                <!-- Barra Superior com Voltar e Alternador de Tema -->
                <div class="flex items-center justify-between gap-4 mb-6">
                    <a href="/" class="inline-flex items-center gap-2 text-xs font-semibold login-sublink transition-colors group">
                        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Voltar ao site</span>
                    </a>

                    <button type="button" onclick="toggleRachiTheme()" aria-label="Alternar tema claro/escuro" title="Alternar tema"
                        class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-white/5 dark:hover:bg-white/10 border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4 text-[#f5a800] hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                        <svg class="w-4 h-4 text-[#0050f0] block dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>
                </div>

                <!-- Logotipo RACHI + Badge -->
                <div class="flex items-center gap-2 mb-6">
                    <img src="/images/logo-rachi-light.png" alt="RACHI" class="logo-dark-mode h-7 w-auto">
                    <img src="/images/logo-rachi-dark.png" alt="RACHI" class="logo-light-mode h-7 w-auto">
                    <span class="text-[10px] font-bold tracking-widest px-2 py-0.5 rounded-md bg-[#0050f0]/10 dark:bg-[#00a3e0]/10 text-[#0050f0] dark:text-[#00a3e0] border border-[#0050f0]/20 dark:border-[#00a3e0]/30 uppercase">Portal</span>
                </div>

                <!-- Título e Subtítulo -->
                <header class="mb-6">
                    <h1 class="login-title font-heading text-3xl font-bold leading-[1.2] tracking-tight">
                        Aceda ao seu<br>Portal RACHI
                    </h1>
                    <p class="login-subtitle mt-2 text-xs leading-relaxed">
                        Inicie sessão para aceder ao Painel Administrativo ou à Área do Cliente.
                    </p>
                </header>

                <!-- Feedback de Erro / Sucesso -->
                <div id="login-feedback" class="feedback-msg" role="alert"></div>

                <!-- FORMULÁRIO DE LOGIN -->
                <form id="admin-login-form" method="POST" action="/login" onsubmit="handleAdminLogin(event)" class="space-y-4">
                    <div>
                        <label for="login-email" class="login-label block text-xs font-semibold mb-1.5">
                            E-mail ou Utilizador
                        </label>
                        <input
                            type="email"
                            id="login-email"
                            name="email"
                            required
                            autocomplete="username"
                            placeholder="seu.email@rachi.ao"
                            autofocus
                            class="input-rachi w-full h-11 px-3.5 rounded-xl text-xs transition"
                        >
                    </div>

                    <div>
                        <label for="login-password" class="login-label block text-xs font-semibold mb-1.5">
                            Palavra-passe
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="login-password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••••••"
                                class="input-rachi w-full h-11 px-3.5 pr-10 rounded-xl text-xs transition"
                            >
                            <button
                                type="button"
                                onclick="togglePassVisibility('login-password', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 dark:hover:text-white p-1 cursor-pointer"
                                aria-label="Mostrar palavra-passe">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Botão ENTRAR NO PORTAL -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            id="btn-login-submit"
                            class="w-full h-12 rounded-xl bg-gradient-to-r from-[#0050f0] to-[#00a3e0] hover:from-[#0040d0] hover:to-[#008ec4] active:scale-[0.99] text-white font-bold text-xs tracking-widest uppercase transition-all duration-200 flex items-center justify-center gap-2 shadow-lg shadow-[#0050f0]/25 hover:shadow-xl hover:shadow-[#0050f0]/35 cursor-pointer">
                            <span class="spinner" id="login-spinner"></span>
                            <span class="btn-text">ENTRAR NO PORTAL</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </div>

                    <!-- Esqueci a Palavra-passe e Lembrar-me -->
                    <div class="flex items-center justify-between pt-3 text-xs">
                        <a href="#recuperar" onclick="handleForgotPassword(event)" class="login-sublink hover:underline underline-offset-2 transition">
                            Esqueci-me da palavra-passe
                        </a>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="remember"
                                checked
                                class="w-4 h-4 rounded border-slate-300 dark:border-slate-700 bg-white dark:bg-[#121d33] text-[#0050f0] focus:ring-[#0050f0] cursor-pointer accent-[#0050f0]">
                            <span class="login-sublink text-xs font-medium">Lembrar-me</span>
                        </label>
                    </div>
                </form>

            </div>

            <!-- Rodapé esquerdo -->
            <div class="pt-6 flex items-center justify-between text-xs login-footer-text">
                <span>&copy; {{ date('Y') }} RACHI — Soluções Inteligentes</span>
                <a href="/" class="login-action-link hover:underline transition font-semibold">Voltar ao site</a>
            </div>
        </section>

        <!-- COLUNA DIREITA: CÓSMICA / BRANDING (RÉPLICA OFICIAL DO MODELO ACADEMY) -->
        <aside class="relative hidden lg:flex flex-col items-center justify-center min-h-screen overflow-hidden bg-slate-950 select-none">
            <!-- Nebulosa Cósmica -->
            <div class="absolute inset-[-6%] bg-cover bg-center bg-no-repeat animate-nebula-flow opacity-85 pointer-events-none"
                 style="background-image: url('/images/bg-login-alura.png');">
            </div>

            <!-- Estrelas em Movimento Canvas -->
            <canvas id="cosmicParticlesCanvas" class="absolute inset-0 w-full h-full pointer-events-none z-10"></canvas>

            <div class="relative z-20 flex flex-col items-center justify-center text-center my-auto px-6">
                <div class="flex flex-col items-center justify-center gap-2">
                    <img src="/images/logo-rachi-light.png" alt="RACHI" class="h-16 w-auto object-contain drop-shadow-[0_4px_30px_rgba(0,163,224,0.65)]">
                    <span class="text-xs font-heading font-black tracking-[0.3em] uppercase text-cyan-200 border border-[#00a3e0]/40 px-3.5 py-0.5 rounded-full bg-[#00a3e0]/15 shadow-sm shadow-[#00a3e0]/20">
                        PORTAL ADMINISTRATIVO
                    </span>
                </div>
            </div>
        </aside>
    </div>

    <script>
        function initCosmicParticles() {
            const canvas = document.getElementById('cosmicParticlesCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];

            function resize() {
                width = canvas.width = canvas.offsetWidth;
                height = canvas.height = canvas.offsetHeight;
            }
            window.addEventListener('resize', resize);
            resize();

            for (let i = 0; i < 55; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    size: Math.random() * 2 + 0.5,
                    speedX: (Math.random() - 0.5) * 0.4,
                    speedY: (Math.random() - 0.5) * 0.4 - 0.1,
                    alpha: Math.random() * 0.6 + 0.2
                });
            }

            function animate() {
                ctx.clearRect(0, 0, width, height);
                for (let p of particles) {
                    p.x += p.speedX;
                    p.y += p.speedY;
                    if (p.x < 0) p.x = width;
                    if (p.x > width) p.x = 0;
                    if (p.y < 0) p.y = height;
                    if (p.y > height) p.y = 0;
                    ctx.fillStyle = 'rgba(100, 180, 255, ' + p.alpha + ')';
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                    ctx.fill();
                }
                requestAnimationFrame(animate);
            }
            animate();
        }

        document.addEventListener('DOMContentLoaded', initCosmicParticles);

        function togglePassVisibility(inputId, btn) {
            var input = document.getElementById(inputId);
            if (!input) return;
            var isPass = input.type === 'password';
            input.type = isPass ? 'text' : 'password';
            btn.setAttribute('aria-label', isPass ? 'Ocultar palavra-passe' : 'Mostrar palavra-passe');
            btn.innerHTML = isPass
                ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>'
                : '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        }

        function handleForgotPassword(e) {
            e.preventDefault();
            if (window.RachiToast) {
                RachiToast.info('Para redefinição de palavra-passe, contacte o suporte: suporte@rachi.ao');
            } else {
                alert('Para redefinição de palavra-passe, contacte o suporte: suporte@rachi.ao');
            }
        }

        async function handleAdminLogin(e) {
            e.preventDefault();
            var btn = document.getElementById('btn-login-submit');
            var btnText = btn.querySelector('.btn-text');
            var spinner = document.getElementById('login-spinner');
            var feedback = document.getElementById('login-feedback');

            var email = document.getElementById('login-email').value.trim();
            var password = document.getElementById('login-password').value;

            if (!email || !password) {
                if (window.RachiToast) RachiToast.error('Por favor, informe o e-mail e a palavra-passe.');
                return;
            }

            btn.disabled = true;
            btnText.textContent = 'AUTENTICANDO...';
            spinner.style.display = 'inline-block';
            feedback.style.display = 'none';
            feedback.textContent = '';

            try {
                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                var headers = {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                };
                if (csrfMeta && csrfMeta.content) {
                    headers['X-CSRF-TOKEN'] = csrfMeta.content;
                }

                var response = await fetch('/login', {
                    method: 'POST',
                    headers: headers,
                    body: JSON.stringify({ email: email, password: password }),
                    credentials: 'same-origin'
                });

                var data = await response.json().catch(function() {
                    return { success: false, message: 'Resposta inválida do servidor.' };
                });

                if (!response.ok || !data.success) {
                    var msg = data.message || 'Credenciais incorretas ou utilizador inativo.';
                    if (window.RachiToast) RachiToast.error(msg);
                    feedback.className = 'feedback-msg error';
                    feedback.textContent = msg;
                    feedback.style.display = 'block';
                    return;
                }

                if (window.RachiToast) RachiToast.success('Autenticação bem-sucedida! A redirecionar...');

                if (window.RachiSession) {
                    try { await window.RachiSession.session(); } catch(err) {}
                }

                var role = data.user ? data.user.role_slug : null;
                var isAdmin = ['admin', 'super_admin'].indexOf(role) !== -1;
                var urlParams = new URLSearchParams(window.location.search);
                var redirectParam = urlParams.get('redirect');

                setTimeout(function() {
                    if (redirectParam) {
                        window.location.href = redirectParam;
                    } else if (isAdmin) {
                        window.location.href = '/admin-dashboard';
                    } else if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        window.location.href = '/cliente/dashboard';
                    }
                }, 350);

            } catch (err) {
                var msg = err.message || 'Falha na ligação com o servidor.';
                if (window.RachiToast) RachiToast.error(msg);
                feedback.className = 'feedback-msg error';
                feedback.textContent = msg;
                feedback.style.display = 'block';
            } finally {
                btn.disabled = false;
                btnText.textContent = 'ENTRAR NO PORTAL';
                spinner.style.display = 'none';
            }
        }
    </script>
</body>
</html>
