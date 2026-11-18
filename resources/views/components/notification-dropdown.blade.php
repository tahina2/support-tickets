<flux:modal.trigger name="notifications-modal">
    <button
        type="button"
        class="group relative inline-flex size-10 items-center justify-center rounded-xl text-slate-500 transition-all duration-200 hover:bg-indigo-50 hover:text-indigo-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500"
        aria-label="Ouvrir les notifications"
        aria-haspopup="dialog"
        title="Notifications"
    >
        <flux:icon.bell
            variant="outline"
            class="size-5 transition-transform duration-200 group-hover:scale-110"
        />

        @php
            $unreadCount = auth()->user()
                ->unreadNotifications()
                ->count();
        @endphp

        @if ($unreadCount > 0)
            <span
                class="absolute right-1 top-1 flex min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold leading-4 text-white ring-2 ring-white"
                aria-label="{{ $unreadCount }} notifications non lues"
            >
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>
</flux:modal.trigger>