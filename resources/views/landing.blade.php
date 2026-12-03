<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="SupportDesk : créez vos demandes, échangez avec votre équipe et suivez chaque résolution simplement.">

    <meta name="theme-color" content="#fffaf3">



    <title>{{ config('app.name', 'SupportDesk') }} — Votre support au quotidien</title>



    <link rel="icon" href="/favicon.ico" sizes="any">



    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>



<body class="bg-[#fffaf3] font-sans text-[#192b45] antialiased">



    {{-- NAVIGATION --}}

    <header class="relative z-50 border-b border-[#eee9df] bg-[#fffaf3]">

        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8">



            <a href="{{ route('home') }}" class="flex items-center gap-3">

             <img src="{{ asset('images/support-tickets-tahina.png') }}" alt="Logo SupportTicket" class="h-12 w-40 object-contain">
            

            </a>



            <div class="hidden items-center gap-8 text-sm font-semibold text-slate-600 md:flex">

                <a href="#accueil" class="transition hover:text-[#2457e6]">Accueil</a>

                <a href="#fonctionnalites" class="transition hover:text-[#2457e6]">Fonctionnalités</a>

                <a href="#fonctionnement" class="transition hover:text-[#2457e6]">Comment ça marche</a>

                <a href="#contact" class="transition hover:text-[#2457e6]">Contact</a>

            </div>



            <div class="flex items-center gap-3">

                @auth

                    <a href="{{ route('dashboard') }}"

                       class="inline-flex items-center gap-2 rounded-xl bg-[#2457e6] px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-800">

                        Mon espace
                        <i data-lucide="arrow-right" class="size-4" aria-hidden="true"></i>

                    </a>

                @else

                    <a href="{{ route('login') }}"

                       class="hidden text-sm font-bold text-[#192b45] transition hover:text-[#2457e6] sm:inline-flex">

                        Connexion

                    </a>



                    <a href="{{ route('register') }}"

                       class="rounded-xl bg-[#ff704f] px-5 py-3 text-sm font-bold text-white shadow-md shadow-orange-200 transition hover:-translate-y-0.5 hover:bg-[#ed583a]">

                        S'inscrire

                    </a>

                @endauth

            </div>

        </nav>

    </header>





    <main>



        {{-- HERO --}}

        <section id="accueil" class="relative overflow-hidden">



            <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 py-20 sm:px-8 lg:grid-cols-2 lg:py-28">



                <div class="relative z-10">



                    <div class="inline-flex items-center gap-2 rounded-full border border-[#dce6ff] bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#2457e6]">

                        <i data-lucide="sparkles" class="size-4 text-[#ff704f]" aria-hidden="true"></i>

                        Une nouvelle façon de gérer le support

                    </div>



                    <h1 class="mt-7 max-w-2xl text-5xl font-black leading-[1.12] tracking-tight text-[#192b45] sm:text-6xl lg:text-[68px]">

                        Le support devient

                        <span class="relative inline-block text-[#2457e6]">

                            plus simple.

                            <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 280 13" fill="none">

                                <path d="M3 9C75 2 188 2 276 8" stroke="#ff704f" stroke-width="5" stroke-linecap="round"/>

                            </svg>

                        </span>

                    </h1>



                    <p class="mt-8 max-w-lg text-lg leading-8 text-slate-600">

                        Une demande, un suivi, une réponse.

                        Avec SupportDesk, gardez toutes vos demandes d'assistance organisées et échangez facilement avec votre équipe.

                    </p>



                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">

                        @auth

                            <a href="{{ route('dashboard') }}"

                               class="inline-flex items-center justify-center gap-3 rounded-xl bg-[#2457e6] px-7 py-4 font-bold text-white shadow-lg shadow-blue-200 transition hover:-translate-y-1 hover:bg-blue-800">

                                Accéder à mon espace

                                <i data-lucide="arrow-right" class="size-5" aria-hidden="true"></i>

                            </a>

                        @else

                            <a href="{{ route('register') }}"

                               class="inline-flex items-center justify-center gap-3 rounded-xl bg-[#2457e6] px-7 py-4 font-bold text-white shadow-lg shadow-blue-200 transition hover:-translate-y-1 hover:bg-blue-800">

                                Créer mon compte

                                <i data-lucide="arrow-right" class="size-5" aria-hidden="true"></i>

                            </a>



                            <a href="{{ route('login') }}"

                               class="inline-flex items-center justify-center rounded-xl border border-[#deded8] bg-white px-7 py-4 font-bold text-[#192b45] transition hover:border-[#2457e6] hover:text-[#2457e6]">

                                Déjà inscrit ?

                            </a>

                        @endauth

                    </div>



                    <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium text-slate-500">

                        <span class="flex items-center gap-2">

                            <i data-lucide="circle-check" class="size-5 text-[#16a085]" aria-hidden="true"></i>

                            Simple à utiliser

                        </span>

                        <span class="flex items-center gap-2">

                            <i data-lucide="clock-3" class="size-5 text-[#16a085]" aria-hidden="true"></i>

                            Suivi en temps réel

                        </span>

                        <span class="flex items-center gap-2">

                            <i data-lucide="messages-square" class="size-5 text-[#16a085]" aria-hidden="true"></i>

                            Échanges centralisés

                        </span>

                    </div>

                </div>





                {{-- APERÇU DU SUPPORT --}}

                <div class="relative mx-auto w-full max-w-xl">



                    <div class="absolute -right-5 -top-8 size-28 rounded-full bg-[#ffcf70] opacity-80"></div>

                    <div class="absolute -bottom-7 -left-7 size-36 rounded-full bg-[#8bded1] opacity-80"></div>



                    <div class="relative overflow-hidden rounded-[2rem] border border-white bg-white p-5 shadow-2xl shadow-[#192b45]/10 sm:p-7">



                        <div class="flex items-center justify-between border-b border-slate-100 pb-5">

                            <div>

                                <p class="text-xs font-bold uppercase tracking-widest text-[#2457e6]">Votre espace</p>

                                <h2 class="mt-1 text-xl font-extrabold text-[#192b45]">Bonjour !</h2>

                                <p class="mt-1 text-sm text-slate-500">Voici un aperçu de votre support.</p>

                            </div>



                            <div class="flex size-12 items-center justify-center rounded-2xl bg-[#fff0e9] text-[#2457e6]">

                                <i data-lucide="messages-square" class="size-8" aria-hidden="true"></i>

                            </div>

                        </div>



                        {{-- Statistiques --}}

                        <div class="mt-6 grid grid-cols-2 gap-3">



                            <div class="rounded-2xl bg-[#edf2ff] p-5">

                                <div class="flex items-center justify-between">

                                    <span class="text-sm font-semibold text-[#2457e6]">Total</span>

                                    <i data-lucide="ticket" class="size-6 text-[#2457e6]" aria-hidden="true"></i>

                                </div>

                                <p class="mt-3 text-3xl font-black text-[#192b45]">128</p>

                                <p class="mt-1 text-xs text-slate-500">Demandes enregistrées</p>

                            </div>



                            <div class="rounded-2xl bg-[#fff3e4] p-5">

                                <div class="flex items-center justify-between">

                                    <span class="text-sm font-semibold text-[#b96b13]">En cours</span>

                                    <i data-lucide="clock-3" class="size-6 text-[#d47a19]" aria-hidden="true"></i>

                                </div>

                                <p class="mt-3 text-3xl font-black text-[#192b45]">24</p>

                                <p class="mt-1 text-xs text-slate-500">En traitement</p>

                            </div>



                            <div class="rounded-2xl bg-[#e9f7f7] p-5">

                                <div class="flex items-center justify-between">

                                    <span class="text-sm font-semibold text-[#168b91]">Ouverts</span>

                                    <i data-lucide="mail-open" class="size-6 text-[#168b91]" aria-hidden="true"></i>

                                </div>

                                <p class="mt-3 text-3xl font-black text-[#192b45]">18</p>

                                <p class="mt-1 text-xs text-slate-500">En attente</p>

                            </div>



                            <div class="rounded-2xl bg-[#eaf7ed] p-5">

                                <div class="flex items-center justify-between">

                                    <span class="text-sm font-semibold text-[#26834b]">Résolus</span>

                                    <i data-lucide="circle-check-big" class="size-6 text-[#26834b]" aria-hidden="true"></i>

                                </div>

                                <p class="mt-3 text-3xl font-black text-[#192b45]">86</p>

                                <p class="mt-1 text-xs text-slate-500">Demandes terminées</p>

                            </div>

                        </div>



                        {{-- Exemple de ticket --}}

                        <div class="mt-6 rounded-2xl border border-slate-100 p-4">

                            <div class="mb-4 flex items-center justify-between">

                                <h3 class="font-extrabold text-[#192b45]">Activité récente</h3>

                                <span class="text-xs font-bold text-[#2457e6]">Exemple</span>

                            </div>



                            <div class="flex items-center gap-3">

                                <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e9] text-[#2457e6]">

                                    <i data-lucide="laptop" class="size-6" aria-hidden="true"></i>

                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="truncate text-sm font-bold text-[#192b45]">Problème de connexion</p>

                                    <p class="text-xs text-slate-500">Assistance technique</p>

                                </div>

                                <span class="rounded-full bg-[#fff3e4] px-3 py-1 text-xs font-bold text-[#b96b13]">

                                    En cours

                                </span>

                            </div>



                            <div class="mt-4 flex items-center gap-3 border-t border-slate-100 pt-4">

                                <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#eaf7ed] text-[#26834b]">

                                    <i data-lucide="file-text" class="size-6" aria-hidden="true"></i>

                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="truncate text-sm font-bold text-[#192b45]">Demande d'information</p>

                                    <p class="text-xs text-slate-500">Service client</p>

                                </div>

                                <span class="rounded-full bg-[#eaf7ed] px-3 py-1 text-xs font-bold text-[#26834b]">

                                    Résolu

                                </span>

                            </div>

                        </div>



                    </div>



                    <p class="relative mt-5 text-center text-xs text-slate-400">

                        Aperçu illustratif — les données sont fictives.

                    </p>

                </div>



            </div>



            <div class="h-2 bg-gradient-to-r from-[#2457e6] via-[#16a085] to-[#ff704f]"></div>

        </section>





        {{-- FONCTIONNALITÉS --}}

        <section id="fonctionnalites" class="scroll-mt-24 bg-white py-24">



            <div class="mx-auto max-w-7xl px-5 sm:px-8">



                <div class="max-w-2xl">

                    <span class="text-sm font-extrabold uppercase tracking-widest text-[#ff704f]">

                        Ce que vous pouvez faire

                    </span>



                    <h2 class="mt-4 text-4xl font-black leading-tight tracking-tight text-[#192b45] sm:text-5xl">

                        Tout au même endroit.

                        <span class="text-[#2457e6]">Rien de compliqué.</span>

                    </h2>



                    <p class="mt-5 max-w-xl leading-8 text-slate-600">

                        Fini les demandes dispersées et les informations difficiles à retrouver. SupportDesk rassemble les outils essentiels pour faciliter votre assistance.

                    </p>

                </div>





                <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">



                    <article class="group rounded-3xl bg-[#edf2ff] p-7 transition duration-300 hover:-translate-y-2">

                        <div class="flex size-14 items-center justify-center rounded-2xl bg-[#2457e6] text-white shadow-lg shadow-blue-200">

                            <i data-lucide="circle-plus" class="size-8" aria-hidden="true"></i>

                        </div>

                        <h3 class="mt-7 text-lg font-extrabold text-[#192b45]">Créer une demande</h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">

                            Décrivez votre problème, choisissez une catégorie et envoyez votre ticket en quelques instants.

                        </p>

                        <span class="mt-6 block font-bold text-[#2457e6] transition group-hover:translate-x-1">01 —</span>

                    </article>



                    <article class="group rounded-3xl bg-[#fff3e4] p-7 transition duration-300 hover:-translate-y-2">

                        <div class="flex size-14 items-center justify-center rounded-2xl bg-[#ff9e43] text-white shadow-lg shadow-orange-200">

                            <i data-lucide="scan-search" class="size-8" aria-hidden="true"></i>

                        </div>

                        <h3 class="mt-7 text-lg font-extrabold text-[#192b45]">Suivre les demandes</h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">

                            Consultez les statuts de vos tickets et sachez où en est chaque demande.

                        </p>

                        <span class="mt-6 block font-bold text-[#d47a19] transition group-hover:translate-x-1">02 —</span>

                    </article>



                    <article class="group rounded-3xl bg-[#e9f7f7] p-7 transition duration-300 hover:-translate-y-2">

                        <div class="flex size-14 items-center justify-center rounded-2xl bg-[#168b91] text-white shadow-lg shadow-teal-200">

                            <i data-lucide="flag" class="size-8" aria-hidden="true"></i>

                        </div>

                        <h3 class="mt-7 text-lg font-extrabold text-[#192b45]">Gérer les priorités</h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">

                            Distinguez les demandes urgentes et aidez votre équipe à mieux organiser son travail.

                        </p>

                        <span class="mt-6 block font-bold text-[#168b91] transition group-hover:translate-x-1">03 —</span>

                    </article>



                    <article class="group rounded-3xl bg-[#eaf7ed] p-7 transition duration-300 hover:-translate-y-2">

                        <div class="flex size-14 items-center justify-center rounded-2xl bg-[#26834b] text-white shadow-lg shadow-green-200">

                            <i data-lucide="messages-square" class="size-8" aria-hidden="true"></i>

                        </div>

                        <h3 class="mt-7 text-lg font-extrabold text-[#192b45]">Échanger facilement</h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">

                            Retrouvez les commentaires et les réponses directement dans chaque ticket.

                        </p>

                        <span class="mt-6 block font-bold text-[#26834b] transition group-hover:translate-x-1">04 —</span>

                    </article>



                </div>

            </div>

        </section>





        {{-- FONCTIONNEMENT --}}

        <section id="fonctionnement" class="scroll-mt-24 bg-[#192b45] py-24 text-white">



            <div class="mx-auto max-w-7xl px-5 sm:px-8">



                <div class="mx-auto max-w-2xl text-center">

                    <span class="text-sm font-bold uppercase tracking-widest text-[#ffb47e]">

                        Simple du début à la fin

                    </span>



                    <h2 class="mt-4 text-4xl font-black sm:text-5xl">

                        Comment ça marche ?

                    </h2>



                    <p class="mt-5 leading-8 text-slate-300">

                        Pas besoin de procédures compliquées. Trois étapes suffisent pour gérer une demande.

                    </p>

                </div>



                <div class="relative mt-16 grid gap-10 md:grid-cols-3">



                    <div class="hidden md:absolute md:left-[17%] md:right-[17%] md:top-9 md:block md:border-t-2 md:border-dashed md:border-slate-500"></div>



                    <article class="relative text-center">

                        <div class="relative z-10 mx-auto flex size-[72px] items-center justify-center rounded-3xl bg-[#2457e6] text-white shadow-xl shadow-blue-950/40">

                            <i data-lucide="ticket" class="size-10" aria-hidden="true"></i>

                        </div>

                 </div>

                        <h3 class="mt-7 text-xl font-extrabold">Créez votre ticket</h3>

                        <p class="mx-auto mt-4 max-w-xs text-sm leading-7 text-slate-300">

                            Inscrivez-vous et expliquez clairement votre besoin à travers une nouvelle demande.

                        </p>

                    </article>



                    <article class="relative text-center">

                        <div class="relative z-10 mx-auto flex size-[72px] items-center justify-center rounded-3xl bg-[#ff704f] text-white shadow-xl shadow-orange-950/30">

                            <i data-lucide="bell-ring" class="size-10" aria-hidden="true"></i>

                        </div>

                        <h3 class="mt-7 text-xl font-extrabold">Suivez son évolution</h3>

                        <p class="mx-auto mt-4 max-w-xs text-sm leading-7 text-slate-300">

                            Consultez le statut de votre ticket et restez informé grâce aux notifications.

                        </p>

                    </article>



                    <article class="relative text-center">

                        <div class="relative z-10 mx-auto flex size-[72px] items-center justify-center rounded-3xl bg-[#16a085] text-white shadow-xl shadow-teal-950/30">

                            <i data-lucide="headset" class="size-10" aria-hidden="true"></i>

                        </div>

                        <h3 class="mt-7 text-xl font-extrabold">Obtenez une réponse</h3>

                        <p class="mx-auto mt-4 max-w-xs text-sm leading-7 text-slate-300">

                            Échangez avec votre équipe de support jusqu'à la résolution de votre demande.

                        </p>

                    </article>



                </div>



                <div class="mt-16 text-center">

                    @auth

                        <a href="{{ route('dashboard') }}"

                           class="inline-flex items-center gap-3 rounded-xl bg-white px-7 py-4 font-bold text-[#192b45] transition hover:bg-[#ffcf70]">

                            Découvrir mon espace

                            <i data-lucide="arrow-right" class="size-5" aria-hidden="true"></i>

                        </a>

                    @else

                        <a href="{{ route('register') }}"

                           class="inline-flex items-center gap-3 rounded-xl bg-[#ff704f] px-7 py-4 font-bold text-white transition hover:-translate-y-1 hover:bg-[#ed583a]">

                            Rejoindre SupportDesk

                            <i data-lucide="arrow-right" class="size-5" aria-hidden="true"></i>

                        </a>

                    @endauth

                </div>



            </div>

        </section>





        {{-- CONTACT --}}

        <section id="contact" class="scroll-mt-24 bg-[#fffaf3] py-24">



            <div class="mx-auto max-w-7xl px-5 sm:px-8">



                <div class="grid items-center gap-12 lg:grid-cols-2">



                    <div>

                        <span class="text-sm font-extrabold uppercase tracking-widest text-[#ff704f]">

                            Restons en contact

                        </span>



                        <h2 class="mt-5 text-4xl font-black leading-tight text-[#192b45] sm:text-5xl">

                            Une question ?

                            <span class="text-[#2457e6]">Nous sommes à votre écoute.</span>

                        </h2>



                        <p class="mt-6 max-w-lg leading-8 text-slate-600">

                            Vous souhaitez en savoir plus sur SupportDesk ou poser une question ? Retrouvez ici les coordonnées du créateur de la plateforme.

                        </p>

                    </div>





                    <div class="relative overflow-hidden rounded-[2rem] bg-[#2457e6] p-8 text-white shadow-xl shadow-blue-200 sm:p-10">



                        <div class="absolute -right-12 -top-12 size-48 rounded-full border-[30px] border-white/10"></div>

                        <div class="absolute -bottom-16 -left-12 size-48 rounded-full bg-[#ff704f]"></div>



                        <div class="relative">

                            <div class="flex items-center gap-4">

                                <div class="flex size-16 items-center justify-center rounded-2xl bg-white text-[#2457e6]">

                                    <i data-lucide="user-round" class="size-10" aria-hidden="true"></i>

                                </div>

                                <div>

                                    <p class="text-sm font-semibold text-blue-100">Créateur de SupportDesk</p>

                                    <h3 class="mt-1 text-xl font-extrabold">Tahina Andriamamonjy</h3>

                                </div>

                            </div>



                            <div class="mt-9 space-y-4">



                                <a href="tel:+261387135965"

                                   class="flex items-center gap-4 rounded-2xl bg-white/10 p-4 transition hover:bg-white/20">

                                    <span class="flex size-11 items-center justify-center rounded-xl bg-white text-[#2457e6]">

                                        <i data-lucide="phone" class="size-6" aria-hidden="true"></i>

                                    </span>

                                    <span>

                                        <span class="block text-xs text-blue-100">Téléphone</span>

                                        <span class="font-bold">0387135965</span>

                                    </span>

                                </a>



                                <a href="mailto:notahinaandria94@gmail.com"

                                   class="flex items-center gap-4 rounded-2xl bg-white/10 p-4 transition hover:bg-white/20">

                                    <span class="flex size-11 items-center justify-center rounded-xl bg-white text-[#2457e6]">

                                        <i data-lucide="mail" class="size-6" aria-hidden="true"></i>

                                    </span>

                                    <span class="min-w-0">

                                        <span class="block text-xs text-blue-100">Adresse e-mail</span>

                                        <span class="break-all font-bold">notahinaandria94@gmail.com</span>

                                    </span>

                                </a>



                            </div>

                        </div>

                    </div>



                </div>

            </div>

        </section>



    </main>





    {{-- FOOTER --}}

    <footer class="bg-white">



        <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8">



            <div class="flex flex-col gap-6 border-b border-slate-100 pb-7 md:flex-row md:items-center md:justify-between">



                <a href="{{ route('home') }}" class="flex items-center gap-3">

                    <span class="flex size-10 items-center justify-center rounded-xl bg-[#2457e6] text-white">

                        <i data-lucide="headset" class="size-6" aria-hidden="true"></i>

                    </span>

                    <span class="text-lg font-extrabold text-[#192b45]">

                        Support<span class="text-[#2457e6]">Desk.</span>

                    </span>

                </a>



                <div class="flex flex-wrap gap-5 text-sm font-semibold text-slate-500">

                    <a href="#accueil" class="transition hover:text-[#2457e6]">Accueil</a>

                    <a href="#fonctionnalites" class="transition hover:text-[#2457e6]">Fonctionnalités</a>

                    <a href="#fonctionnement" class="transition hover:text-[#2457e6]">Fonctionnement</a>

                    <a href="#contact" class="transition hover:text-[#2457e6]">Contact</a>

                </div>



            </div>



            <div class="flex flex-col gap-3 pt-6 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">

                <p>© {{ date('Y') }} SupportDesk. Tous droits réservés.</p>

                <p>Conçu avec soin par Tahina · <a href="mailto:notahinaandria94@gmail.com" class="font-semibold text-[#2457e6] hover:underline">Nous contacter</a></p>

            </div>



        </div>

    </footer>



</body>

</html>

