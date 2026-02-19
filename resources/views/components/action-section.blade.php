<div {{ $attributes->merge(['class' => 'row']) }}>
    <div class="col-md-4">
        <x-section-title>
            <x-slot name="title">{{ $title }}</x-slot>
            <x-slot name="description">{{ $description }}</x-slot>
        </x-section-title>
    </div>

    <div class="col-md-8 mt-md-0">
        <div class="p-4 bg-white shadow rounded">
            {{ $content }}
        </div>
    </div>
</div>