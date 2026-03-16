@section('title')
    &vert; {{ __('app.home') }}
@endsection

<x-app-layout>
    <x-slot name="heading">
        <div class="text-center">
            <h1 class="text-2xl font-bold">មរតក</h1>
            <p class="text-lg mt-1">សុភមង្គល លី ថារិទ្ធ</p>
        </div>
    </x-slot>

    <div class="w-full p-4 space-y-8 animate-fade-in-up">
        <div class="pb-10 dark:text-neutral-200">
            <div class="flex flex-col items-center pt-8 sm:pt-0">
                <div class="transform transition duration-500 hover:scale-110 drop-shadow-lg">
                    <x-authentication-card-logo />
                </div>

                <div class="w-full p-8 mt-10 overflow-hidden prose glass-card sm:max-w-5xl font-koulen text-gray-800 dark:text-gray-200">
                    <div class="opacity-90 leading-relaxed">
                        {!! $home !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
