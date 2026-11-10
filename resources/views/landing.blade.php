<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Centralisez vos demandes d'assistance, suivez leur avancement et échangez avec votre équipe depuis un espace simple et sécurisé.">
        <title>{{ config('app.name', 'SupportDesk') }} — Un support clair, de bout en bout</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-slate-900 antialiased">
        <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-indigo-700 focus:shadow-lg">
            Aller au contenu
        </a>

        <header class="border-b border-slate-200/80 bg-white">
            <nav aria-label="Navigation principale" class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ config('app.name', 'SupportDesk') }} — accueil">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm shadow-indigo-200">
                        <svg viewBox="0 0 24 24" fill="none" class="size-6" aria-hidden="true">
                            <path d="M5 6.75A2.75 2.75 0 0 1 7.75 4h8.5A2.75 2.75 0 0 1 19 6.75v6.5A2.75 2.75 0 0 1 16.25 16h-4.1l-4.9 3.5V16h-.5A2.75 2.75 0 0 1 4 13.25v-6.5A2.75 2.75 0 0 1 6.75 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8 9h8M8 12h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight">{{ config('app.name', 'SupportDesk') }}</span>
                </a>

                <div class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                    <a href="#fonctionnalites" class="transition hover:text-indigo-700">Fonctionnalités</a>
                    <a href="#comment-ca-marche" class="transition hover:text-indigo-700">Comment ça marche</a>
                    <a href="#securite" class="transition hover:text-indigo-700">Sécurité</a>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Ouvrir mon espace
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:inline-flex">
                            Se connecter
                        </a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Créer un compte
                        </a>
                    @endauth
                </div>
            </nav>
        </header>

        <main id="contenu">
            <section class="relative isolate overflow-hidden bg-slate-950">
                <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-indigo-700/40 via-slate-950 to-slate-950"></div>
                <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-indigo-300/20 bg-indigo-400/10 px-3.5 py-1.5 text-sm font-medium text-indigo-200">
                            <span class="size-2 rounded-full bg-emerald-400"></span>
                            Le support, sans demandes perdues
                        </span>
                        <h1 class="mt-7 text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                            Chaque demande mérite une réponse claire.
                        </h1>
                        <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                            Centralisez les demandes, gardez le fil des échanges et sachez à tout moment où en est chaque ticket — dans un espace simple pour vos clients et votre équipe.
                        </p>
                        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                            @auth
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-950/30 transition hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-950">
                                    Accéder à mon espace
                                    <span aria-hidden="true">→</span>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-950/30 transition hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-950">
                                    Déposer une demande
                                    <span aria-hidden="true">→</span>
                                </a>
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-lg border border-white/15 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                                    J’ai déjà un compte
                                </a>
                            @endauth
                        </div>
                        <p class="mt-5 text-sm text-slate-400">Un espace dédié pour suivre vos demandes et retrouver chaque échange.</p>
                    </div>

                    <div class="mx-auto w-full max-w-xl">
                        <div class="rounded-2xl border border-white/10 bg-white p-5 shadow-2xl shadow-black/30 sm:p-7">
                            <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-5">
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Aperçu d’une demande</p>
                                    <h2 class="mt-1 text-lg font-bold text-slate-900">Accès à mon espace</h2>
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                    <span class="size-1.5 rounded-full bg-amber-500"></span>
                                    En cours
                                </span>
                            </div>
                            <div class="space-y-5 py-6">
                                <div class="flex gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">M</span>
                                    <div class="rounded-xl rounded-tl-sm bg-slate-50 p-4">
                                        <p class="text-sm leading-6 text-slate-700">Bonjour, je n’arrive plus à accéder à mon espace depuis ce matin. Pouvez-vous m’aider ?</p>
                                        <p class="mt-2 text-xs text-slate-400">Message du client · Aujourd’hui</p>
                                    </div>
                                </div>
                                <div class="flex justify-end gap-3">
                                    <div class="rounded-xl rounded-tr-sm bg-indigo-50 p-4">
                                        <p class="text-sm leading-6 text-slate-700">Bonjour, nous vérifions votre accès et revenons vers vous ici dès que possible.</p>
                                        <p class="mt-2 text-xs text-slate-400">Réponse du support · Aujourd’hui</p>
                                    </div>
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">S</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-500">
                                <span>Ticket #2048</span>
                                <span>Priorité normale</span>
                            </div>
                        </div>
                        <p class="mt-4 text-center text-xs text-slate-400">Illustration de l’espace de suivi</p>
                    </div>
                </div>
            </section>

            <section id="fonctionnalites" class="scroll-mt-12 py-20 sm:py-24">
                <div class="mx-auto max-w-7xl px-5 sm:px-8">
                    <div class="mx-auto max-w-2xl text-center">
                        <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Un support bien organisé</p>
                        <h2 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Tout le suivi, au même endroit</h2>
                        <p class="mt-4 text-lg leading-8 text-slate-600">Les outils essentiels pour transformer une demande en résolution, sans perdre le contexte.</p>
                    </div>

                    <div class="mt-14 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" class="size-5"><path d="M7 4h10a2 2 0 0 1 2 2v14l-7-4-7 4V6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 8h6M9 11h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </span>
                            <h3 class="mt-5 font-semibold text-slate-900">Demandes centralisées</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Créez un ticket avec un sujet, une description et une catégorie pour que la demande soit facile à comprendre.</p>
                        </article>
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" class="size-5"><path d="M12 3v9l6 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/></svg>
                            </span>
                            <h3 class="mt-5 font-semibold text-slate-900">Statuts faciles à suivre</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Repérez rapidement les demandes ouvertes, en cours ou résolues et gardez une vue claire sur leur progression.</p>
                        </article>
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" class="size-5"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                            </span>
                            <h3 class="mt-5 font-semibold text-slate-900">Priorités visibles</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Ajoutez un niveau de priorité pour aider l’équipe à organiser le traitement des demandes.</p>
                        </article>
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" class="size-5"><path d="M5 6.75A2.75 2.75 0 0 1 7.75 4h8.5A2.75 2.75 0 0 1 19 6.75v6.5A2.75 2.75 0 0 1 16.25 16h-4.1l-4.9 3.5V16h-.5A2.75 2.75 0 0 1 4 13.25v-6.5A2.75 2.75 0 0 1 6.75 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 9h8M8 12h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </span>
                            <h3 class="mt-5 font-semibold text-slate-900">Échanges conservés</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Retrouvez les réponses et commentaires dans le ticket, avec le contexte de la demande.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="comment-ca-marche" class="scroll-mt-12 border-y border-slate-200 bg-slate-50 py-20 sm:py-24">
                <div class="mx-auto max-w-7xl px-5 sm:px-8">
                    <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:items-center">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Simple pour tout le monde</p>
                            <h2 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">De la demande à la solution, sans détour.</h2>
                            <p class="mt-5 text-lg leading-8 text-slate-600">Chaque échange reste rattaché à sa demande. Le client et l’équipe partagent ainsi une même vue de l’avancement.</p>
                            @guest
                                <a href="{{ route('register') }}" class="mt-8 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                    Commencer maintenant <span aria-hidden="true">→</span>
                                </a>
                            @endguest
                        </div>
                        <ol class="space-y-4">
                            <li class="flex gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white">01</span>
                                <div><h3 class="font-semibold text-slate-900">Décrivez votre besoin</h3><p class="mt-1 text-sm leading-6 text-slate-600">Créez un compte, choisissez une catégorie et expliquez votre demande.</p></div>
                            </li>
                            <li class="flex gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white">02</span>
                                <div><h3 class="font-semibold text-slate-900">Suivez son évolution</h3><p class="mt-1 text-sm leading-6 text-slate-600">Consultez le statut et retrouvez toutes les informations depuis votre espace.</p></div>
                            </li>
                            <li class="flex gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white">03</span>
                                <div><h3 class="font-semibold text-slate-900">Continuez la conversation</h3><p class="mt-1 text-sm leading-6 text-slate-600">Répondez dans le ticket pour garder un historique clair jusqu’à la résolution.</p></div>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            <section id="securite" class="scroll-mt-12 py-20 sm:py-24">
                <div class="mx-auto max-w-5xl px-5 sm:px-8">
                    <div class="rounded-3xl bg-indigo-950 px-7 py-10 text-center sm:px-12 sm:py-14">
                        <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-white/10 text-indigo-200" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" class="size-6"><path d="M12 3 5 6v5c0 4.6 2.9 8.3 7 10 4.1-1.7 7-5.4 7-10V6l-7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h2 class="mt-5 text-2xl font-bold text-white sm:text-3xl">Un espace privé pour vos demandes</h2>
                        <p class="mx-auto mt-4 max-w-2xl leading-7 text-indigo-100/80">Connectez-vous pour retrouver vos tickets et leurs échanges. Chaque utilisateur accède à son espace sécurisé.</p>
                        @guest
                            <a href="{{ route('register') }}" class="mt-8 inline-flex items-center justify-center rounded-lg bg-white px-5 py-3 text-sm font-semibold text-indigo-950 transition hover:bg-indigo-50">
                                Créer mon compte
                            </a>
                        @endguest
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-200 bg-slate-50">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <p>© {{ date('Y') }} {{ config('app.name', 'SupportDesk') }}. Tous droits réservés.</p>
                <div class="flex items-center gap-5">
                    @guest
                        <a href="{{ route('login') }}" class="transition hover:text-indigo-700">Connexion</a>
                        <a href="{{ route('register') }}" class="transition hover:text-indigo-700">Inscription</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="transition hover:text-indigo-700">Mon espace</a>
                    @endguest
                </div>
            </div>
        </footer>
    </body>
</html>
