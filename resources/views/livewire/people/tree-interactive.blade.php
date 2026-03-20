<div>
    <div
        class="min-w-80 print:break-before-page flex flex-col rounded bg-white shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] dark:bg-neutral-700 text-neutral-800 dark:text-neutral-50">
        <div class="p-2 text-lg font-medium border-b-2 rounded-t h-14 min-h-min border-neutral-100 dark:border-neutral-600 dark:text-neutral-50">
            <div class="flex flex-wrap items-start justify-center gap-2">
                <div class="flex-1 flex-grow max-w-full min-w-max">
                    {{ __('app.family_tree') }}

                    <div class="inline-flex ml-2 border rounded" role="group">
                        @if ($ancestorLevels === $ancestorLevelsMin)
                            <x-ts-button square xs color="danger" class="border-0 rounded-l" wire:click="decrementAncestors" disabled>
                                <x-ts-icon icon="tabler.minus" class="size-5" />
                            </x-ts-button>
                        @else
                            <x-ts-button square xs color="secondary" class="border-0 rounded-l" wire:click="decrementAncestors">
                                <x-ts-icon icon="tabler.minus" class="size-5" />
                            </x-ts-button>
                        @endif

                        <div class="w-16 text-center">{{ $ancestorLevels }}</div>

                        @if ($ancestorLevels === $ancestorLevelsMax)
                            <x-ts-button square xs color="danger" class="border-0 rounded-r" wire:click="incrementAncestors" disabled>
                                <x-ts-icon icon="tabler.plus" class="size-5" />
                            </x-ts-button>
                        @else
                            <x-ts-button square xs color="secondary" class="border-0 rounded-r" wire:click="incrementAncestors">
                                <x-ts-icon icon="tabler.plus" class="size-5" />
                            </x-ts-button>
                        @endif
                    </div>
                </div>

                <div class="flex-1 flex-grow max-w-full min-w-max text-end">
                    <x-ts-button square xs color="secondary" disabled title="Coming soon">
                        <x-ts-icon icon="tabler.download" class="size-5" />
                        {{ __('app.family_tree_export') }}
                    </x-ts-button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto p-4">
            {{-- Ancestors --}}
            <div class="tree-rtl text-center animate-fade-in">
                <ul>
                    @foreach ($ancestors->where('degree', 0) as $root)
                        <x-tree-node.tree-person
                            :person="$root"
                            :ancestors="$ancestors"
                            :descendants="collect()"
                            :selectedPersonId="$selectedPersonId"
                            :direction="'ancestors'"
                            :level_current="0"
                            :level_max="$ancestorLevels"
                        />
                    @endforeach
                </ul>
            </div>

            {{-- Center Person + Partner --}}
            <div class="flex flex-col items-center gap-4 py-4 animate-fade-in">
                @php
                    $currentPartner = $showPartners ? $person->currentPartner() : null;
                @endphp

                <div class="flex items-center justify-center gap-6">
                    @if ($currentPartner && $currentPartner->sex === 'f')
                        <div class="tree-node animate-fade-in cursor-pointer"
                             wire:click="selectPerson({{ $currentPartner->id }})">
                            <figure class="w-24">
                                <div class="user-image">
                                    @if ($currentPartner->photo && Storage::exists('public/photos/' . $currentPartner->team_id . '/' . $currentPartner->photo))
                                        <img src="{{ asset('storage/photos-096/' . $currentPartner->team_id . '/' . $currentPartner->photo) }}" class="w-full rounded shadow-lg dark:shadow-black/30" alt="{{ $currentPartner->id }}" />
                                    @else
                                        <x-svg.person-no-image class="w-full rounded shadow-lg dark:shadow-black/30 fill-neutral-400" alt="no-image-found" />
                                    @endif

                                    @if ($currentPartner->dod or $currentPartner->yod)
                                        <div class="ribbon">{{ __('person.deceased') }}</div>
                                    @endif
                                </div>

                                <figcaption @class([
                                    'text-danger-600 dark:text-danger-400' => $currentPartner->dod or $currentPartner->yod,
                                    'text-primary-500 dark:text-primary-300' => !($currentPartner->dod or $currentPartner->yod),
                                ])>
                                    {{ implode(' ', array_filter([$currentPartner->firstname, $currentPartner->surname])) }}
                                </figcaption>
                            </figure>
                        </div>
                    @endif

                    <div class="tree-node active animate-fade-in shadow-lg">
                        <figure class="w-28">
                            <div class="user-image">
                                @if ($person->photo && Storage::exists('public/photos/' . $person->team_id . '/' . $person->photo))
                                    <img src="{{ asset('storage/photos-096/' . $person->team_id . '/' . $person->photo) }}" class="w-full rounded shadow-lg dark:shadow-black/30" alt="{{ $person->id }}" />
                                @else
                                    <x-svg.person-no-image class="w-full rounded shadow-lg dark:shadow-black/30 fill-neutral-400" alt="no-image-found" />
                                @endif

                                @if ($person->dod or $person->yod)
                                    <div class="ribbon">{{ __('person.deceased') }}</div>
                                @endif
                            </div>

                            <figcaption @class([
                                'text-danger-600 dark:text-danger-400' => $person->dod or $person->yod,
                                'text-primary-500 dark:text-primary-300' => !($person->dod or $person->yod),
                            ])>
                                {{ implode(' ', array_filter([$person->firstname, $person->surname])) }}
                            </figcaption>
                        </figure>
                    </div>

                    @if ($currentPartner && $currentPartner->sex === 'm')
                        <div class="tree-node animate-fade-in cursor-pointer"
                             wire:click="selectPerson({{ $currentPartner->id }})">
                            <figure class="w-24">
                                <div class="user-image">
                                    @if ($currentPartner->photo && Storage::exists('public/photos/' . $currentPartner->team_id . '/' . $currentPartner->photo))
                                        <img src="{{ asset('storage/photos-096/' . $currentPartner->team_id . '/' . $currentPartner->photo) }}" class="w-full rounded shadow-lg dark:shadow-black/30" alt="{{ $currentPartner->id }}" />
                                    @else
                                        <x-svg.person-no-image class="w-full rounded shadow-lg dark:shadow-black/30 fill-neutral-400" alt="no-image-found" />
                                    @endif

                                    @if ($currentPartner->dod or $currentPartner->yod)
                                        <div class="ribbon">{{ __('person.deceased') }}</div>
                                    @endif
                                </div>

                                <figcaption @class([
                                    'text-danger-600 dark:text-danger-400' => $currentPartner->dod or $currentPartner->yod,
                                    'text-primary-500 dark:text-primary-300' => !($currentPartner->dod or $currentPartner->yod),
                                ])>
                                    {{ implode(' ', array_filter([$currentPartner->firstname, $currentPartner->surname])) }}
                                </figcaption>
                            </figure>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Descendant level controls --}}
            <div class="text-center py-2">
                <div class="inline-flex ml-2 border rounded" role="group">
                    @if ($descendantLevels === $descendantLevelsMin)
                        <x-ts-button square xs color="danger" class="border-0 rounded-l" wire:click="decrementDescendants" disabled>
                            <x-ts-icon icon="tabler.minus" class="size-5" />
                        </x-ts-button>
                    @else
                        <x-ts-button square xs color="secondary" class="border-0 rounded-l" wire:click="decrementDescendants">
                            <x-ts-icon icon="tabler.minus" class="size-5" />
                        </x-ts-button>
                    @endif

                    <div class="w-16 text-center">{{ $descendantLevels }}</div>

                    @if ($descendantLevels === $descendantLevelsMax)
                        <x-ts-button square xs color="danger" class="border-0 rounded-r" wire:click="incrementDescendants" disabled>
                            <x-ts-icon icon="tabler.plus" class="size-5" />
                        </x-ts-button>
                    @else
                        <x-ts-button square xs color="secondary" class="border-0 rounded-r" wire:click="incrementDescendants">
                            <x-ts-icon icon="tabler.plus" class="size-5" />
                        </x-ts-button>
                    @endif
                </div>
            </div>

            {{-- Descendants --}}
            <div class="tree-ltr text-center animate-fade-in">
                <ul>
                    @foreach ($descendants->where('degree', 0) as $root)
                        <x-tree-node.tree-person
                            :person="$root"
                            :ancestors="collect()"
                            :descendants="$descendants"
                            :selectedPersonId="$selectedPersonId"
                            :direction="'descendants'"
                            :level_current="0"
                            :level_max="$descendantLevels"
                        />
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <link href="{{ asset('css/tree-ltr.css') }}" rel="stylesheet">
</div>
