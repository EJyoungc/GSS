<x-app-layout>
    <x-slot name="header">
        <h2 class="font-weight-semibold text-xl text-gray-800 leading-tight">
            {{ __('API Tokens') }}
        </h2>
    </x-slot>

    <div>
        <div class="container-fluid py-5">
            @livewire('api.api-token-manager')
        </div>
    </div>
</x-app-layout>