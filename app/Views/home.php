<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriPlan — Régime Alimentaire Intelligent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #050505; color: #fff; overflow-x: hidden; }

        /* Noise overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 50;
            pointer-events: none;
            opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        .glass-panel {
            background: rgba(10, 10, 10, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.07);
        }

        .glass-card {
            background: rgba(10, 10, 10, 0.5);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.06);
        }

        .gradient-text {
            background: linear-gradient(to right, #34d399, #2dd4bf);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .gradient-btn {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
            transition: all 0.3s ease;
        }
        .gradient-btn:hover {
            box-shadow: 0 0 35px rgba(16, 185, 129, 0.5);
            transform: translateY(-1px);
        }

        .glow-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
        }

        .feature-card {
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .feature-card:hover {
            border-color: rgba(255,255,255,0.12);
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }
        .feature-card:hover .feature-icon {
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
        }

        .feature-icon {
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .stat-item {
            transition: all 0.3s ease;
        }
        .stat-item:hover {
            background: rgba(255,255,255,0.03);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }

        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 0.6; }
            100% { transform: scale(1.5); opacity: 0; }
        }

        .float-anim { animation: float 6s ease-in-out infinite; }
        .float-anim-delay { animation: float 6s ease-in-out 2s infinite; }

        .step-line {
            background: linear-gradient(to bottom, rgba(16,185,129,0.5), rgba(16,185,129,0));
        }

        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background: #34d399;
            transition: width 0.3s ease;
        }
        .nav-link:hover { color: #fff; }
        .nav-link:hover::after { width: 100%; }

        .toast {
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #050505; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }
    </style>
</head>
<body>

    <!-- Background Orbs -->
    <div class="glow-orb" style="width:500px;height:500px;background:rgba(16,185,129,0.08);top:-100px;right:-150px;"></div>
    <div class="glow-orb" style="width:400px;height:400px;background:rgba(34,211,238,0.05);bottom:200px;left:-100px;"></div>
    <div class="glow-orb" style="width:300px;height:300px;background:rgba(52,211,153,0.06);top:50%;left:50%;transform:translate(-50%,-50%);"></div>

    <!-- Navigation -->
    <nav class="fixed top-6 left-1/2 -translate-x-1/2 z-40 glass-panel rounded-full px-6 py-3 flex items-center gap-8" style="box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
        <a href="#" class="flex items-center gap-2 text-white font-semibold text-sm tracking-tight">
            <div class="w-7 h-7 rounded-lg bg-emerald-500 flex items-center justify-center">
                <iconify-icon icon="lucide:leaf" width="15" style="color:#fff"></iconify-icon>
            </div>
            NutriPlan
        </a>
        <div class="hidden md:flex items-center gap-6">
            <a href="#features" class="nav-link text-neutral-400 text-xs font-medium tracking-wide uppercase">Fonctions</a>
            <a href="#steps" class="nav-link text-neutral-400 text-xs font-medium tracking-wide uppercase">Parcours</a>
            <a href="#stats" class="nav-link text-neutral-400 text-xs font-medium tracking-wide uppercase">Métriques</a>
        </div>
        <div class="flex items-center gap-3">
            <a href="/login" class="hidden sm:inline-flex text-neutral-400 text-xs font-medium hover:text-white transition-colors">Connexion</a>
            <a href="/register" class="gradient-btn text-white text-xs font-medium px-4 py-2 rounded-full inline-flex items-center gap-1.5">
                Commencer
                <iconify-icon icon="lucide:arrow-right" width="13"></iconify-icon>
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center relative pt-20 pb-10 px-6">
        <div class="max-w-5xl mx-auto text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 glass-card rounded-full px-4 py-2 mb-8" style="animation: fadeIn 0.8s ease-out forwards;">
                <span class="w-2 h-2 rounded-full bg-emerald-400 relative">
                    <span class="absolute inset-0 rounded-full bg-emerald-400" style="animation: pulse-ring 2s cubic-bezier(0.215,0.61,0.355,1) infinite;"></span>
                </span>
                <span class="text-xs font-medium text-neutral-300 tracking-wide">IMC · Régimes · Activités · Wallet · Gold</span>
            </div>

            <!-- Heading -->
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-semibold leading-[0.95] tracking-[-0.05em] mb-6" style="animation: fadeIn 1s ease-out 0.15s both;">
                Régime alimentaire<br>
                <span class="gradient-text">adapté à vos objectifs.</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-neutral-400 text-sm md:text-base font-light leading-relaxed max-w-xl mx-auto mb-10" style="animation: fadeIn 1s ease-out 0.3s both;">
                Inscription en 2 étapes, calcul d'IMC intelligent, suggestion de régime personnalisé, suivi du wallet et accès back-office complet.
            </p>

            <!-- Primary Actions -->
            <div class="grid gap-4 sm:grid-cols-3 mb-16" style="animation: fadeIn 1s ease-out 0.45s both;">
                <a href="/register" class="glass-card rounded-3xl p-8 text-left hover:shadow-2xl transition-all border border-white/10">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <div class="rounded-2xl bg-emerald-500/15 p-3 text-emerald-400">
                            <iconify-icon icon="lucide:user-plus" width="20"></iconify-icon>
                        </div>
                        <span class="text-xs uppercase tracking-[0.2em] text-emerald-300">Action</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">S'inscrire</h3>
                    <p class="text-sm text-neutral-400">Créer un compte utilisateur et commencer votre suivi santé.</p>
                </a>
                <a href="/login" class="glass-card rounded-3xl p-8 text-left hover:shadow-2xl transition-all border border-white/10">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <div class="rounded-2xl bg-emerald-500/15 p-3 text-emerald-400">
                            <iconify-icon icon="lucide:log-in" width="20"></iconify-icon>
                        </div>
                        <span class="text-xs uppercase tracking-[0.2em] text-emerald-300">Utilisateur</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Connexion utilisateur</h3>
                    <p class="text-sm text-neutral-400">Accéder à votre espace personnel et gérer votre programme.</p>
                </a>
                <a href="/admin/login" class="glass-card rounded-3xl p-8 text-left hover:shadow-2xl transition-all border border-white/10">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <div class="rounded-2xl bg-emerald-500/15 p-3 text-emerald-400">
                            <iconify-icon icon="lucide:shield-check" width="20"></iconify-icon>
                        </div>
                        <span class="text-xs uppercase tracking-[0.2em] text-emerald-300">Admin</span>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Connexion administrateur</h3>
                    <p class="text-sm text-neutral-400">Accéder à l'administration RegimeAliment pour gérer l’application.</p>
                </a>
            </div>

            <!-- Feature Preview Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 max-w-3xl mx-auto" style="animation: fadeIn 1.2s ease-out 0.6s both;">
                <div class="glass-card rounded-2xl p-5 text-center feature-card">
                    <iconify-icon icon="lucide:calculator" width="22" class="text-emerald-400 mb-3 block mx-auto"></iconify-icon>
                    <div class="text-xs font-medium text-white mb-1">IMC</div>
                    <div class="text-[10px] text-neutral-500">Calcul précis</div>
                </div>
                <div class="glass-card rounded-2xl p-5 text-center feature-card">
                    <iconify-icon icon="lucide:utensils" width="22" class="text-emerald-400 mb-3 block mx-auto"></iconify-icon>
                    <div class="text-xs font-medium text-white mb-1">Régimes</div>
                    <div class="text-[10px] text-neutral-500">Personnalisés</div>
                </div>
                <div class="glass-card rounded-2xl p-5 text-center feature-card">
                    <iconify-icon icon="lucide:wallet" width="22" class="text-emerald-400 mb-3 block mx-auto"></iconify-icon>
                    <div class="text-xs font-medium text-white mb-1">Wallet</div>
                    <div class="text-[10px] text-neutral-500">Code recharge</div>
                </div>
                <div class="glass-card rounded-2xl p-5 text-center feature-card">
                    <iconify-icon icon="lucide:crown" width="22" class="text-yellow-400 mb-3 block mx-auto"></iconify-icon>
                    <div class="text-xs font-medium text-white mb-1">Gold</div>
                    <div class="text-[10px] text-neutral-500">-15% remise</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 px-6 relative">
        <div class="max-w-5xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="text-[10px] font-medium tracking-[0.15em] uppercase text-emerald-400 block mb-4">Fonctionnalités</span>
                <h2 class="text-2xl md:text-4xl font-semibold tracking-tight mb-4">Tout ce qu'il faut pour<br><span class="gradient-text">atteindre vos objectifs</span></h2>
                <p class="text-neutral-500 text-sm font-light max-w-md mx-auto">Chaque fonctionnalité est pensée pour offrir une expérience fluide et un suivi rigoureux.</p>
            </div>

            <!-- Feature Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Feature 1 -->
                <div class="glass-card rounded-2xl p-6 feature-card">
                    <div class="feature-icon w-11 h-11 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mb-5">
                        <iconify-icon icon="lucide:user-check" width="18" class="text-emerald-400"></iconify-icon>
                    </div>
                    <h3 class="text-sm font-medium text-white mb-2">Inscription en 2 étapes</h3>
                    <p class="text-xs text-neutral-500 leading-relaxed">Identité d'abord, puis données de santé. Un processus simple qui respecte votre temps.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glass-card rounded-2xl p-6 feature-card">
                    <div class="feature-icon w-11 h-11 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mb-5">
                        <iconify-icon icon="lucide:activity" width="18" class="text-emerald-400"></iconify-icon>
                    </div>
                    <h3 class="text-sm font-medium text-white mb-2">Calcul IMC intelligent</h3>
                    <p class="text-xs text-neutral-500 leading-relaxed">Évaluation automatique de votre indice de masse corporelle avec recommandations adaptées.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-card rounded-2xl p-6 feature-card">
                    <div class="feature-icon w-11 h-11 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mb-5">
                        <iconify-icon icon="lucide:salad" width="18" class="text-emerald-400"></iconify-icon>
                    </div>
                    <h3 class="text-sm font-medium text-white mb-2">Régimes personnalisés</h3>
                    <p class="text-xs text-neutral-500 leading-relaxed">Suggestions de régimes alignées sur votre objectif : perte de poids, maintien ou prise de masse.</p>
                </div>

                <!-- Feature 4 -->
                <div class="glass-card rounded-2xl p-6 feature-card">
                    <div class="feature-icon w-11 h-11 rounded-xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
                        <iconify-icon icon="lucide:crown" width="18" class="text-yellow-400"></iconify-icon>
                    </div>
                    <h3 class="text-sm font-medium text-white mb-2">Option Gold</h3>
                    <p class="text-xs text-neutral-500 leading-relaxed">Accès premium avec 15% de remise sur l'ensemble des services et régimes proposés.</p>
                </div>

                <!-- Feature 5 -->
                <div class="glass-card rounded-2xl p-6 feature-card">
                    <div class="feature-icon w-11 h-11 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mb-5">
                        <iconify-icon icon="lucide:credit-card" width="18" class="text-emerald-400"></iconify-icon>
                    </div>
                    <h3 class="text-sm font-medium text-white mb-2">Wallet par recharge</h3>
                    <p class="text-xs text-neutral-500 leading-relaxed">Système de portefeuille interne alimenté par codes de recharge, simple et sécurisé.</p>
                </div>

                <!-- Feature 6 -->
                <div class="glass-card rounded-2xl p-6 feature-card">
                    <div class="feature-icon w-11 h-11 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mb-5">
                        <iconify-icon icon="lucide:layout-dashboard" width="18" class="text-emerald-400"></iconify-icon>
                    </div>
                    <h3 class="text-sm font-medium text-white mb-2">Administration RegimeAliment</h3>
                    <p class="text-xs text-neutral-500 leading-relaxed">Tableau de bord administratif avec statistiques en temps réel et CRUD utilisateur.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Steps Section -->
    <section id="steps" class="py-24 px-6 relative">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-[10px] font-medium tracking-[0.15em] uppercase text-emerald-400 block mb-4">Parcours utilisateur</span>
                <h2 class="text-2xl md:text-4xl font-semibold tracking-tight mb-4">Prêt en <span class="gradient-text">quelques minutes</span></h2>
                <p class="text-neutral-500 text-sm font-light max-w-md mx-auto">Un parcours fluide, pensé pour une mise en route rapide sans friction.</p>
            </div>

            <div class="relative">
                <!-- Vertical Line -->
                <div class="absolute left-6 md:left-8 top-0 bottom-0 w-px step-line hidden md:block"></div>

                <!-- Step 1 -->
                <div class="flex gap-6 md:gap-8 mb-10 items-start">
                    <div class="flex-shrink-0 w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center relative z-10 float-anim">
                        <span class="text-emerald-400 font-semibold text-sm md:text-base">01</span>
                    </div>
                    <div class="glass-card rounded-2xl p-6 flex-1 feature-card">
                        <h3 class="text-sm font-medium text-white mb-1.5">Création du compte</h3>
                        <p class="text-xs text-neutral-500 leading-relaxed">Inscrivez vos informations d'identité : nom, email et mot de passe. Validation instantanée.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex gap-6 md:gap-8 mb-10 items-start">
                    <div class="flex-shrink-0 w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center relative z-10 float-anim-delay">
                        <span class="text-emerald-400 font-semibold text-sm md:text-base">02</span>
                    </div>
                    <div class="glass-card rounded-2xl p-6 flex-1 feature-card">
                        <h3 class="text-sm font-medium text-white mb-1.5">Profil santé</h3>
                        <p class="text-xs text-neutral-500 leading-relaxed">Renseignez votre taille, poids, âge et objectif. L'IMC est calculé automatiquement.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="flex gap-6 md:gap-8 mb-10 items-start">
                    <div class="flex-shrink-0 w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center relative z-10 float-anim">
                        <span class="text-emerald-400 font-semibold text-sm md:text-base">03</span>
                    </div>
                    <div class="glass-card rounded-2xl p-6 flex-1 feature-card">
                        <h3 class="text-sm font-medium text-white mb-1.5">Régime suggéré</h3>
                        <p class="text-xs text-neutral-500 leading-relaxed">Recevez un plan alimentaire adapté à votre profil et vos objectifs nutritionnels.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="flex gap-6 md:gap-8 items-start">
                    <div class="flex-shrink-0 w-12 h-12 md:w-16 md:h-16 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center relative z-10 float-anim-delay">
                        <iconify-icon icon="lucide:crown" width="18" class="text-yellow-400"></iconify-icon>
                    </div>
                    <div class="glass-card rounded-2xl p-6 flex-1 feature-card" style="border-color: rgba(234,179,8,0.1);">
                        <h3 class="text-sm font-medium text-white mb-1.5">Activation Gold <span class="text-[10px] text-yellow-400 bg-yellow-400/10 px-2 py-0.5 rounded-full ml-1.5">Optionnel</span></h3>
                        <p class="text-xs text-neutral-500 leading-relaxed">Activez l'option Gold via votre wallet pour bénéficier de -15% sur tous les régimes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="py-24 px-6 relative">
        <div class="max-w-4xl mx-auto">
            <div class="glass-panel rounded-3xl p-8 md:p-12 relative overflow-hidden">
                <!-- Decorative -->
                <div class="absolute -top-20 -right-20 w-60 h-60 rounded-full bg-emerald-500/5 blur-3xl pointer-events-none"></div>

                <div class="text-center mb-10 relative z-10">
                    <span class="text-[10px] font-medium tracking-[0.15em] uppercase text-emerald-400 block mb-4">Métriques clés</span>
                    <h2 class="text-2xl md:text-3xl font-semibold tracking-tight">Des chiffres qui <span class="gradient-text">parlent</span></h2>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 relative z-10">
                    <div class="stat-item text-center p-4 rounded-2xl transition-all cursor-default">
                        <div class="text-3xl md:text-4xl font-semibold text-white mb-1" data-count="5">5</div>
                        <div class="text-[11px] text-neutral-500 uppercase tracking-wider font-medium">Modules</div>
                    </div>
                    <div class="stat-item text-center p-4 rounded-2xl transition-all cursor-default">
                        <div class="text-3xl md:text-4xl font-semibold gradient-text mb-1">15%</div>
                        <div class="text-[11px] text-neutral-500 uppercase tracking-wider font-medium">Remise Gold</div>
                    </div>
                    <div class="stat-item text-center p-4 rounded-2xl transition-all cursor-default">
                        <div class="text-3xl md:text-4xl font-semibold text-white mb-1">2</div>
                        <div class="text-[11px] text-neutral-500 uppercase tracking-wider font-medium">Étapes inscription</div>
                    </div>
                    <div class="stat-item text-center p-4 rounded-2xl transition-all cursor-default">
                        <div class="text-3xl md:text-4xl font-semibold text-white mb-1">24/7</div>
                        <div class="text-[11px] text-neutral-500 uppercase tracking-wider font-medium">Accès wallet</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 px-6 relative">
        <div class="max-w-3xl mx-auto text-center">
            <div class="glass-panel rounded-3xl p-10 md:p-16 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-transparent pointer-events-none"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mx-auto mb-6">
                        <iconify-icon icon="lucide:rocket" width="22" class="text-emerald-400"></iconify-icon>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-semibold tracking-tight mb-4">Prêt à transformer<br><span class="gradient-text">votre alimentation ?</span></h2>
                    <p class="text-neutral-500 text-sm font-light max-w-sm mx-auto mb-8">Rejoignez NutriPlan et obtenez un plan sur mesure en moins de 2 minutes.</p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a href="/register" class="gradient-btn text-white text-sm font-medium px-8 py-3.5 rounded-full inline-flex items-center gap-2">
                            Créer mon compte gratuit
                            <iconify-icon icon="lucide:arrow-right" width="15"></iconify-icon>
                        </a>
                    </div>
                    <p class="text-[11px] text-neutral-600 mt-5">Aucune carte bancaire requise · Inscription gratuite</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/5 py-10 px-6">
        <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-md bg-emerald-500 flex items-center justify-center">
                    <iconify-icon icon="lucide:leaf" width="13" style="color:#fff"></iconify-icon>
                </div>
                <span class="text-xs text-neutral-500">NutriPlan © 2025</span>
            </div>
            <div class="flex items-center gap-6">
                <a href="#" class="text-neutral-500 hover:text-white transition-colors">
                    <iconify-icon icon="lucide:github" width="16"></iconify-icon>
                </a>
                <a href="#" class="text-neutral-500 hover:text-white transition-colors">
                    <iconify-icon icon="lucide:twitter" width="16"></iconify-icon>
                </a>
                <a href="#" class="text-neutral-500 hover:text-white transition-colors">
                    <iconify-icon icon="lucide:mail" width="16"></iconify-icon>
                </a>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-[60] flex flex-col gap-2"></div>

    <script>
        // Smooth scroll for nav links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Intersection Observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.feature-card, .stat-item, .glass-panel').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(el);
        });

        // Toast notification on page load
        setTimeout(() => {
            showToast('Bienvenue sur NutriPlan 🌿', 'Votre parcours nutritionnel commence ici.', 'emerald');
        }, 2000);

        function showToast(title, message, color = 'emerald') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast glass-panel rounded-xl p-4 flex items-start gap-3 max-w-xs';
            toast.innerHTML = `
                <div class="w-8 h-8 rounded-lg bg-${color}-500/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <iconify-icon icon="lucide:sparkles" width="14" class="text-${color}-400"></iconify-icon>
                </div>
                <div>
                    <div class="text-xs font-medium text-white mb-0.5">${title}</div>
                    <div class="text-[11px] text-neutral-500 leading-relaxed">${message}</div>
                </div>
            `;
            container.appendChild(toast);
            requestAnimationFrame(() => toast.classList.add('show'));
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 400);
            }, 4000);
        }

        // Navbar background on scroll
        const nav = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(5, 5, 5, 0.85)';
            } else {
                nav.style.background = 'rgba(10, 10, 10, 0.6)';
            }
        });
    </script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

</body>
</html>