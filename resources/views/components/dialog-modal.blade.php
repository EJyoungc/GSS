@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="px-4 py-3">
        <div class="h5 font-weight-medium text-gray-900">
            {{ $title }}
        </div>

        <div class="mt-4 text-sm text-gray-600">
            {{ $content }}
        </div>
    </div>

    <div class="d-flex flex-row justify-content-end px-4 py-3 bg-light text-end">
        {{ $footer }}
    </div>
</x-modal>