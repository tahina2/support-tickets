
@php
    $user = auth()->user();

    $notifications = $user->notifications()
        ->latest()
        ->limit(5)
        ->get();

    $unreadCount = $user->unreadNotifications()->count();

    $eventLabels = [
        'ticket_created' => 'Nouveau ticket',
        'ticket_comment' => 'Nouveau commentaire',
        'ticket_assigned' => 'Ticket attribué',
        'ticket_status_changed' => 'Statut modifié',
    ];
@endphp

<flux:modal name="notifications-modal" class="w-full max-w-2xl">
    <div class="-m-6 overflow-hidden rounded-2xl bg-white">

        {{-- En-tête --}}
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">

            <div class="flex min-w-0 items-center gap-3">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <flux:icon.bell class="size-5" />
                </div>

                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-slate-900">
                        Notifications
                    </h2>

                    <p class="text-xs text-slate-500">
                        Suivez les activités de vos tickets
                    </p>
                </div>

                @if ($unreadCount > 0)
                    <span class="flex min-w-6 h-6 items-center justify-center rounded-full bg-red-500 px-2 text-xs font-bold text-white shadow-sm">
    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
</span>
                @endif
            </div>

            <div class="flex shrink-0 items-center gap-2">

                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="hidden items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50 sm:inline-flex"
                        >
                            <flux:icon.check class="size-4" />
                            Tout lire
                        </button>
                    </form>
                @endif

                <flux:modal.close>
                    <button
                        type="button"
                        aria-label="Fermer"
                        class="flex size-9 items-center justify-center rounded-lg text-slate-400 transition 
                        hover:bg-red-50 hover:text-ref-600">
                        <x-lucide-icon name="x" class="size-4" />
                    </button>
                </flux:modal.close>

            </div>
        </div>

        {{-- Action mobile --}}
        @if ($unreadCount > 0)
            <div class="border-b border-slate-100 px-5 py-3 sm:hidden">
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600"
                    >
                        <flux:icon.check class="size-4" />
                        Tout marquer comme lu
                    </button>
                </form>
            </div>
        @endif

        {{-- Liste des notifications --}}
        <div class="max-h-[min(65vh,34rem)] overflow-y-auto bg-slate-50/50 p-3 sm:p-4">

            @forelse ($notifications as $notification)

                @php
                    $event = $notification->data['event'] ?? '';
                    $isRead = $notification->read_at !== null;

                    $expiresAt = $notification->created_at->copy()->addDays(30);
                    $remainingDays = $expiresAt->isPast()? 0: (int) ceil(now()->diffInDays($expiresAt));
                @endphp

                <div
                    class="group relative mb-3 rounded-xl border p-4 transition duration-200 hover:shadow-sm
                    {{ $isRead
                        ? 'border-slate-200 bg-white'
                        : 'border-indigo-100 bg-indigo-50/60' }}"
                >

                    <div class="flex items-start gap-3">

                        {{-- Icône --}}
                        <a
                            href="{{ route('notifications.open', $notification->id) }}"
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl
                            {{ $isRead
                                ? 'bg-slate-100 text-slate-500'
                                : 'bg-indigo-100 text-indigo-600' }}"
                            aria-label="Ouvrir la notification"
                        >
                            <flux:icon.ticket class="size-5" />
                        </a>

                        {{-- Contenu --}}
                        <div class="min-w-0 flex-1">

                            <a
                                href="{{ route('notifications.open', $notification->id) }}"
                                class="block"
                            >
                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="text-sm font-bold text-slate-900">
                                        {{ $eventLabels[$event] ?? 'Activité sur un ticket' }}
                                    </h3>

                                    @unless ($isRead)
                                        <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-bold text-indigo-700">
                                            Nouveau
                                        </span>
                                    @endunless

                                </div>

                                <p class="mt-1 text-sm leading-5 text-slate-600">

                                    @if ($event === 'ticket_created')

                                        <span class="font-semibold text-slate-800">
                                            {{ $notification->data['actor'] ?? 'Un utilisateur' }}
                                        </span>

                                        a créé le ticket

                                        <span class="font-semibold text-slate-800">
                                            {{ $notification->data['ticket_title'] ?? '' }}
                                        </span>.

                                    @else

                                        {{ $notification->data['message'] ?? 'Une activité a eu lieu sur un ticket.' }}

                                        @if (!empty($notification->data['ticket_title']))
                                            <span class="mt-1 block text-xs text-slate-500">
                                                Ticket : {{ $notification->data['ticket_title'] }}
                                            </span>
                                        @endif

                                    @endif

                                </p>
                            </a>

                            {{-- Informations --}}
                            <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-slate-400">

                                <span class="inline-flex items-center gap-1">
                                    <flux:icon.clock class="size-3.5" />
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>

                                <span class="inline-flex items-center gap-1">
                                    <flux:icon.calendar class="size-3.5" />

                                    @if ($expiresAt->isPast())
                                        Expirée
                                    @else
                                        Expire dans {{ $remainingDays }} jour(s)
                                    @endif
                                </span>

                            </div>
                        </div>

                        {{-- Suppression --}}
                        <form
                            method="POST"
                            action="{{ route('notifications.destroy', $notification->id) }}"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette notification ?')"
                            class="shrink-0"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                title="Supprimer"
                                aria-label="Supprimer cette notification"
                                class="flex size-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600"
                            >
                                <flux:icon.trash class="size-4" />
                            </button>
                        </form>

                    </div>
                </div>

            @empty

                {{-- Aucune notification --}}
                <div class="rounded-xl border border-dashed border-slate-200 bg-white px-5 py-12 text-center">

                    <div class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <flux:icon.bell class="size-7" />
                    </div>

                    <h3 class="mt-4 text-sm font-bold text-slate-800">
                        Aucune notification
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Les nouvelles activités de vos tickets apparaîtront ici.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- Pied de modal --}}
        <div class="border-t border-slate-100 bg-white p-4">

            <a
                href="{{ route('notifications.index') }}"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
            >
                Voir toutes les notifications
                <flux:icon.arrow-right class="size-4" />
            </a>

        </div>

    </div>
</flux:modal>
