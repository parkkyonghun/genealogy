<header class="sticky top-0 z-30 w-full shadow-sm glass border-b border-gray-200/50 dark:border-gray-700/50 print:hidden transition-all duration-300">
    {{-- menu --}}
    <livewire:navigation-menu />

    {{-- heading --}}
    @if (isset($heading))
        <div class="flex items-center px-4 py-3 bg-white/40 dark:bg-gray-800/40 backdrop-blur-md border-b border-gray-200/30 dark:border-gray-700/30 text-neutral-600 dark:text-neutral-200 shadow-inner">
            <div class="flex-1 max-w-7xl mx-auto flex items-center gap-3" aria-label="Page Heading">
                <x-ts-icon icon="tabler.arrow-bar-right" class="inline-block size-5 text-primary-default" alt="Arrow Icon" />
                <div class="font-medium tracking-wide">
                    {!! $heading !!}
                </div>
            </div>

            <div class="text-sm font-medium text-gray-500 dark:text-gray-400" aria-label="Current Date">
                <time datetime="{{ Carbon\Carbon::today()->toDateString() }}">
                    {{ Carbon\Carbon::today()->timezone(session('timezone') ?? 'UTC')->isoFormat('LL') }}
                </time>
            </div>
        </div>
    @endif
</header>
