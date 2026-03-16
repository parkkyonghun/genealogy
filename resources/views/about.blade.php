@section('title')
    &vert; {{ __('app.about') }}
@endsection

<x-app-layout>
    <x-slot name="heading">
        {{ __('app.about') }}
    </x-slot>

    <div class="w-full p-4 space-y-8 animate-fade-in-up">
        <div class="pb-10 dark:text-neutral-200">
            <div class="flex flex-col items-center pt-8 sm:pt-0">
                <div class="transform transition duration-500 hover:scale-110 drop-shadow-lg">
                    <x-authentication-card-logo />
                </div>

                <div class="w-full p-8 mt-10 overflow-hidden prose glass-card sm:max-w-5xl text-gray-800 dark:text-gray-200">
                    <div class="opacity-90 leading-relaxed">
                        {!! $about !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
