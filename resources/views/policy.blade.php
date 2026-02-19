<x-guest-layout>
    <div class="pt-4 bg-light">
        <div class="min-vh-100 d-flex flex-column align-items-center pt-6 pt-sm-0">
            <div>
                <x-authentication-card-logo />
            </div>

            <div class="w-100 w-sm-75 mt-4 p-4 bg-white shadow-sm overflow-hidden rounded-lg prose">
                {!! $policy !!}
            </div>
        </div>
    </div>
</x-guest-layout>