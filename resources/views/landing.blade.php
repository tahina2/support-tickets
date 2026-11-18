<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SupportDesk : une plateforme simple pour créer, gérer et suivre vos demandes de support.">
    <meta name="theme-color" content="#ffffff">

    <title>{{ config('app.name', 'SupportDesk') }} — Gestion des tickets</title>

    <link rel="icon" href="/favicon.ico" sizes="any">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white font-sans text-slate-800 antialiased">

    {{-- Navigation --}}
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex size-11 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-200">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 5h14v11H12l-5 4v-4H5z" stroke-linejoin="round"/>
                        <path d="M9 9h6M9 12h4" stroke-linecap="round"/>
                    </svg>
                </span>

                <span>
                    <span class="block text-xl font-bold tracking-tight text-slate-900">
                        Support<span class="text-indigo-600">Desk</span>
                    </span>
                    <span class="block text-xs text-slate-500">Votre espace de support</span>
                </span>
            </a>

            {{-- Menu --}}
            <div class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                <a href="#accueil" class="transition hover:text-indigo-600">Accueil</a>
                <a href="#fonctionnalites" class="transition hover:text-indigo-600">Fonctionnalités</a>
                <a href="#fonctionnement" class="transition hover:text-indigo-600">Comment ça marche</a>
                <a href="#contact" class="transition hover:text-indigo-600">Contact</a>
            </div>

            {{-- Boutons --}}
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Mon espace →
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:inline-flex">
                        Connexion
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                        S'inscrire
                    </a>
                @endauth
            </div>
        </nav>
    </header>


    <main>

        {{-- Accueil --}}
        <section id="accueil" class="relative overflow-hidden bg-gradient-to-br from-indigo-50 via-white to-slate-50">

            <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 py-20 sm:px-8 lg:grid-cols-2 lg:py-28">

                {{-- Présentation --}}
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-white px-4 py-2 text-sm font-semibold text-indigo-700 shadow-sm">
                        <span class="size-2 rounded-full bg-emerald-500"></span>
                        Une gestion simple et efficace
                    </span>

                    <h1 class="mt-7 text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                        Chaque demande mérite une réponse claire.
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                        <span class="font-semibold text-indigo-600">Tout le suivi, au même endroit.</span>
                        Avec SupportDesk, créez vos tickets, suivez leur évolution et échangez facilement avec votre équipe depuis une seule plateforme.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">

                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                                Accéder à mon espace
                                <span>→</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                                Commencer maintenant
                                <span>→</span>
                            </a>

                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3.5 font-semibold text-slate-700 transition hover:bg-slate-50">
                                Se connecter
                            </a>
                        @endauth

                    </div>

                    <div class="mt-8 flex flex-wrap gap-5 text-sm text-slate-500">
                        <span class="flex items-center gap-2">
                            <span class="text-emerald-500">✓</span>
                            Facile à utiliser
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-emerald-500">✓</span>
                            Suivi organisé
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-emerald-500">✓</span>
                            Espace sécurisé
                        </span>
                    </div>
                </div>


                {{-- Aperçu visuel --}}
                <div class="relative mx-auto w-full max-w-xl">

                    <div class="absolute -inset-5 rounded-[2rem] bg-indigo-100/70 blur-3xl"></div>

                    <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl shadow-indigo-100">

                        {{-- Barre supérieure --}}
                        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Tableau de bord</p>
                                <h2 class="mt-1 text-lg font-bold text-slate-900">Bienvenue sur SupportDesk</h2>
                            </div>

                            <span class="flex size-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>

                        {{-- Statistiques --}}
                        <div class="grid grid-cols-2 gap-4 p-6">

                            <div class="rounded-xl bg-indigo-50 p-4">
                                <p class="text-sm font-medium text-indigo-700">Total des tickets</p>
                                <p class="mt-3 text-3xl font-bold text-indigo-900">128</p>
                                <p class="mt-1 text-xs text-indigo-500">Demandes enregistrées</p>
                            </div>

                            <div class="rounded-xl bg-amber-50 p-4">
                                <p class="text-sm font-medium text-amber-700">En cours</p>
                                <p class="mt-3 text-3xl font-bold text-amber-900">24</p>
                                <p class="mt-1 text-xs text-amber-600">En traitement</p>
                            </div>

                            <div class="rounded-xl bg-sky-50 p-4">
                                <p class="text-sm font-medium text-sky-700">Ouverts</p>
                                <p class="mt-3 text-3xl font-bold text-sky-900">18</p>
                                <p class="mt-1 text-xs text-sky-600">En attente</p>
                            </div>

                            <div class="rounded-xl bg-emerald-50 p-4">
                                <p class="text-sm font-medium text-emerald-700">Résolus</p>
                                <p class="mt-3 text-3xl font-bold text-emerald-900">86</p>
                                <p class="mt-1 text-xs text-emerald-600">Terminés</p>
                            </div>

                        </div>

                        {{-- Exemple de ticket --}}
                        <div class="border-t border-slate-100 p-6">

                            <div class="mb-4 flex items-center justify-between">
                                <h3 class="font-bold text-slate-900">Demandes récentes</h3>
                                <span class="text-xs font-medium text-indigo-600">Exemple</span>
                            </div>

                            <div class="space-y-4">

                                <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 p-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-10 items-center justify-center rounded-lg bg-indigo-100 font-bold text-indigo-700">#01</span>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-800">Problème de connexion</p>
                                            <p class="text-xs text-slate-500">Assistance technique</p>
                                        </div>
                                    </div>

                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                        En cours
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 p-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-10 items-center justify-center rounded-lg bg-emerald-100 font-bold text-emerald-700">#02</span>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-800">Demande d'information</p>
                                            <p class="text-xs text-slate-500">Service client</p>
                                        </div>
                                    </div>

                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Résolu
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>

                    <p class="relative mt-4 text-center text-xs text-slate-400">
                        Aperçu illustratif du tableau de bord
                    </p>
                </div>

            </div>
        </section>


        {{-- Fonctionnalités --}}
        <section id="fonctionnalites" class="scroll-mt-24 py-20 sm:py-24">

            <div class="mx-auto max-w-7xl px-5 sm:px-8">

                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                        Nos fonctionnalités
                    </p>

                    <h2 class="mt-4 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                        Tout ce qu'il faut pour bien gérer vos tickets
                    </h2>

                    <p class="mt-5 leading-7 text-slate-600">
                        Une solution pratique pour organiser les demandes et améliorer le suivi du support.
                    </p>
                </div>


                <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                    {{-- Fonctionnalité 1 --}}
                    <article class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-100/60">

                        <span class="flex size-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                            </svg>
                        </span>

                        <h3 class="mt-6 font-bold text-slate-900">Créer des tickets</h3>

                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Enregistrez facilement vos demandes avec une description et une catégorie.
                        </p>
                    </article>


                    {{-- Fonctionnalité 2 --}}
                    <article class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-100/60">

                        <span class="flex size-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2" stroke-linecap="round"/>
                            </svg>
                        </span>

                        <h3 class="mt-6 font-bold text-slate-900">Suivre les statuts</h3>

                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Consultez les demandes ouvertes, en cours et résolues.
                        </p>
                    </article>


                    {{-- Fonctionnalité 3 --}}
                    <article class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-100/60">

                        <span class="flex size-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600 transition group-hover:bg-amber-500 group-hover:text-white">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" stroke-linejoin="round"/>
                            </svg>
                        </span>

                        <h3 class="mt-6 font-bold text-slate-900">Gérer les priorités</h3>

                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Identifiez les demandes importantes pour mieux organiser le travail.
                        </p>
                    </article>


                    {{-- Fonctionnalité 4 --}}
                    <article class="group rounded-2xl border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-100/60">

                        <span class="flex size-12 items-center justify-center rounded-xl bg-sky-50 text-sky-600 transition group-hover:bg-sky-600 group-hover:text-white">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M5 5h14v11H12l-5 4v-4H5z" stroke-linejoin="round"/>
                                <path d="M9 9h6M9 12h4" stroke-linecap="round"/>
                            </svg>
                        </span>

                        <h3 class="mt-6 font-bold text-slate-900">Communiquer facilement</h3>

                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Retrouvez les commentaires et les réponses directement dans chaque ticket.
                        </p>
                    </article>

                </div>
            </div>
        </section>


        {{-- Fonctionnement --}}
        <section id="fonctionnement" class="scroll-mt-24 border-y border-slate-200 bg-slate-50 py-20 sm:py-24">

            <div class="mx-auto max-w-7xl px-5 sm:px-8">

                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                        Comment ça marche ?
                    </p>

                    <h2 class="mt-4 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                        Trois étapes pour commencer
                    </h2>

                    <p class="mt-4 leading-7 text-slate-600">
                        Un fonctionnement simple pour les clients et les agents de support.
                    </p>
                </div>


                <div class="mt-14 grid gap-8 md:grid-cols-3">

                    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
                        <span class="flex size-12 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">01</span>

                        <h3 class="mt-6 text-lg font-bold text-slate-900">
                            Créez votre demande
                        </h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            Inscrivez-vous et décrivez votre problème en créant un nouveau ticket.
                        </p>
                    </div>


                    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
                        <span class="flex size-12 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">02</span>

                        <h3 class="mt-6 text-lg font-bold text-slate-900">
                            Suivez son évolution
                        </h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            Consultez le statut de votre demande et recevez les notifications.
                        </p>
                    </div>


                    <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
                        <span class="flex size-12 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">03</span>

                        <h3 class="mt-6 text-lg font-bold text-slate-900">
                            Échangez avec notre équipe
                        </h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            Recevez une réponse et échangez avec l’équipe de support jusqu’à la résolution de votre demande.
                        </p>
                    </div>

                </div>
            </div>
        </section>


        {{-- Contact --}}
        <section id="contact" class="scroll-mt-24 bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">
                        Contact
                    </p>

                    <h2 class="mt-4 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                        Besoin d’aide ? Parlons-en.
                    </h2>

                    <p class="mt-4 leading-7 text-slate-600">
                        Contactez le créateur de SupportDesk pour toute question ou demande d’assistance.
                    </p>
                </div>

                <div class="mx-auto mt-10 flex max-w-4xl flex-col gap-8 rounded-3xl border border-slate-200 bg-gradient-to-br from-indigo-50 via-white to-slate-50 p-8 shadow-lg shadow-indigo-100/50 sm:p-10 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-4">
                        <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-200">
                            <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M5 5h14v11H12l-5 4v-4H5z" stroke-linejoin="round"/>
                                <path d="M9 9h6M9 12h4" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-medium text-indigo-600">Créateur de SupportDesk</p>
                            <h3 class="mt-1 text-xl font-bold text-slate-900">Tahina Andriamamonjy</h3>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 text-sm">
                        <a href="tel:+261387135965" class="inline-flex items-center gap-3 font-semibold text-slate-700 transition hover:text-indigo-600">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-white text-indigo-600 shadow-sm" aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M5 4h4l2 5-2.5 1.5a15 15 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1C10 20 4 14 4 5a1 1 0 0 1 1-1Z" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span>
                                <span class="block text-xs font-medium text-slate-500">Téléphone</span>
                                0387135965
                            </span>
                        </a>

                        <a href="mailto:notahinaandria94@gmail.com" class="inline-flex items-center gap-3 font-semibold text-slate-700 transition hover:text-indigo-600">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-white text-indigo-600 shadow-sm" aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 6 9-6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span>
                                <span class="block text-xs font-medium text-slate-500">E-mail</span>
                                notahinaandria94@gmail.com
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>


    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-7 text-sm text-slate-500 sm:px-8 md:flex-row md:items-center md:justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-semibold text-slate-700 transition hover:text-indigo-600">
                <span class="flex size-8 items-center justify-center rounded-lg bg-indigo-600 text-white">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M5 5h14v11H12l-5 4v-4H5z" stroke-linejoin="round"/>
                        <path d="M9 9h6M9 12h4" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>Support<span class="text-indigo-600">Desk</span></span>
            </a>

            <p>Créé par Tahina Andriamamonjy · <a href="mailto:notahinaandria94@gmail.com" class="transition hover:text-indigo-600">notahinaandria94@gmail.com</a> · <a href="tel:+261387135965" class="transition hover:text-indigo-600">0387135965</a></p>
        </div>
    </footer>
</body>
</html>