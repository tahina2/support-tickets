@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand :name="config('app.name', 'Laravel')" {{ $attributes }}>
        <x-slot name="logo" class="flex size-8 items-center justify-center overflow-hidden rounded-md">
            <img src="{{ asset('images/support-tickets-tahina.png') }}" alt="" class="size-full object-contain">
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="config('app.name', 'Laravel')" {{ $attributes }}>
        <x-slot name="logo" class="flex size-8 items-center justify-center overflow-hidden rounded-md">
            <img src="{{ asset('images/support-tickets-tahina.png') }}" alt="" class="size-full object-contain">
        </x-slot>
    </flux:brand>
@endif
