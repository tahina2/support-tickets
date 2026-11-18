<x-layouts::app title="Notifications">

    @php
        $eventLabels = [
            'ticket_created' => 'Nouveau ticket',
            'ticket_comment' => 'Nouveau commentaire',
            'ticket_assigned' => 'Ticket attribué',
            'ticket_status_changed' => 'Statut modifié',
        ];
    @endphp

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6">

        {{-- EN-TÊTE --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                        <flux:icon.bell class="size-6" />
                    </span>

                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                            Notifications
                        </h1>

                        <p class="mt-1 text-sm text-slate-500">
                            Suivez toutes les activités de vos tickets.
                        </p>
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-2 text-sm text-slate-500">
                    <span class="font-medium text-slate-700">
                        {{ $notifications->total() }}
                    </span>
                    notifications au total

                    @if (($unreadCount ?? 0) > 0)
                        <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700">
                            {{ $unreadCount }} non lues
                        </span>
                    @endif
                </div>
            </div>

            @if (($unreadCount ?? auth()->user()->unreadNotifications()->count()) > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2"
                    >
                        <flux:icon.check-check class="size-4" />
                        Tout marquer comme lu
                    </button>
                </form>
            @endif

        </div>


        {{-- MESSAGE DE SUCCÈS --}}
        @if (session('success'))
            <div
                role="status"
                class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
            >
                <flux:icon.check-circle class="size-5 shrink-0" />
                {{ session('success') }}
            </div>
        @endif


        {{-- LISTE DES NOTIFICATIONS --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-slate-900">
                    Toutes les notifications
                </h2>

                <span class="text-xs font-medium text-slate-500">
                    Plus récentes en premier
                </span>
            </div>

            @forelse ($notifications as $notification)

                @php
                    $event = $notification->data['event'] ?? '';

                    $isUnread = is_null($notification->read_at);

                    $eventLabel = $eventLabels[$event] ?? 'Activité sur un ticket';

                    $iconColor = $isUnread
                        ? 'bg-indigo-100 text-indigo-700'
                        : 'bg-slate-100 text-slate-500';

                    $badgeColor = $isUnread
                        ? 'bg-indigo-50 text-indigo-700'
                        : 'bg-slate-100 text-slate-600';
                @endphp

                <a
                    href="{{ route('notifications.open', $notification->id) }}"
                    class="group flex gap-4 border-b border-slate-100 px-5 py-5 transition last:border-b-0 hover:bg-slate-50 sm:px-6
                    {{ $isUnread ? 'bg-indigo-50/40' : 'bg-white' }}"
                >

                    {{-- ICÔNE --}}
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ $iconColor }}">

                        @switch($event)

                            @case('ticket_created')
                                <flux:icon.ticket class="size-5" />
                                @break

                            @case('ticket_comment')
                                <flux:icon.message-square class="size-5" />
                                @break

                            @case('ticket_assigned')
                                <flux:icon.user-check class="size-5" />
                                @break

                            @case('ticket_status_changed')
                                <flux:icon.refresh-cw class="size-5" />
                                @break

                            @default
                                <flux:icon.bell class="size-5" />

                        @endswitch

                    </span>


                    {{-- CONTENU --}}
                    <span class="min-w-0 flex-1">

                        <span class="flex flex-wrap items-center gap-2">

                            <span class="font-semibold text-slate-900">
                                {{ $eventLabel }}
                            </span>

                            <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $badgeColor }}">
                                {{ $isUnread ? 'Non lue' : 'Lue' }}
                            </span>

                        </span>


                        <span class="mt-2 block text-sm leading-6 text-slate-600">

                            @if ($event === 'ticket_created')

                                <span class="font-semibold text-slate-800">
                                    {{ $notification->data['actor'] ?? 'Un utilisateur' }}
                                </span>

                                a créé le ticket.

                            @else

                                {{ $notification->data['message'] ?? 'Une activité a eu lieu sur un ticket.' }}

                            @endif

                        </span>


                        @if (!empty($notification->data['ticket_title']))

                            <span class="mt-2 block text-sm font-medium text-slate-700">
                                <span class="text-slate-500">Ticket :</span>
                                {{ $notification->data['ticket_title'] }}
                            </span>

                        @endif


                        <span class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-500">

                            <span class="inline-flex items-center gap-1">
                                <flux:icon.clock class="size-3.5" />
                                {{ $notification->created_at->diffForHumans() }}
                            </span>

                            <span>
                                {{ $notification->created_at->format('d/m/Y à H:i') }}
                            </span>

                        </span>

                        <span class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 transition group-hover:text-indigo-800">
                            Voir le ticket
                            <flux:icon.arrow-right class="size-3.5 transition-transform group-hover:translate-x-1" />
                        </span>

                    </span>


                    {{-- INDICATEUR NON LU --}}
                    @if ($isUnread)
                        <span class="mt-2 size-2 shrink-0 rounded-full bg-indigo-600"
                              aria-label="Notification non lue">
                        </span>
                    @endif

                </a>

            @empty

                <div class="px-6 py-16 text-center">

                    <span class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <flux:icon.bell-off class="size-8" />
                    </span>

                    <h3 class="mt-4 font-semibold text-slate-900">
                        Aucune notification
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        Les mises à jour de vos tickets apparaîtront ici.
                    </p>

                    <a
                        href="{{ route('tickets.index') }}"
                        class="mt-5 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                    >
                        <flux:icon.ticket class="size-4" />
                        Consulter les tickets
                    </a>

                </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}
        @if ($notifications->hasPages())
            <div class="pt-2">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>

</x-layouts::app>
