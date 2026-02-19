@props(['submit'])

<div {{ $attributes->merge(['class' => 'row']) }}>
    <div class="col-md-4">
        <x-section-title>
            <x-slot name="title">{{ $title }}</x-slot>
            <x-slot name="description">{{ $description }}</x-slot>
        </x-section-title>
    </div>

    <div class="col-md-8 mt-md-0">
        <form wire:submit="{{ $submit }}">
            <div class="p-4 bg-white shadow {{ isset($actions) ? 'rounded-top' : 'rounded' }}">
                <div class="row g-3">
                    {{ $form }}
                </div>
            </div>

            @if (isset($actions))
                <div class="d-flex align-items-center justify-content-end px-4 py-3 bg-light text-end shadow rounded-bottom">
                    {{ $actions }}
                </div>
            @endif
        </form>
    </div>
</div>