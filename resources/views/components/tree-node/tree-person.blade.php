@props(['person', 'ancestors', 'descendants', 'selectedPersonId', 'direction' => 'ancestors', 'level_current' => 0, 'level_max'])

@php
    $level_current++;

    $isActive = $selectedPersonId === $person->id;

    if ($direction === 'ancestors' && $ancestors->isNotEmpty()) {
        $person_sequence = $ancestors->firstWhere('id', $person->id)->sequence;
        $nextLevel = $ancestors->where('degree', $level_current)->filter(function ($item) use ($person_sequence) {
            return strpos($item->sequence, $person_sequence) !== false;
        });
    } elseif ($direction === 'descendants' && $descendants->isNotEmpty()) {
        $person_sequence = $descendants->firstWhere('id', $person->id)->sequence;
        $nextLevel = $descendants->where('degree', $level_current)->filter(function ($item) use ($person_sequence) {
            return strpos($item->sequence, $person_sequence) !== false;
        });
    } else {
        $nextLevel = collect();
    }
@endphp

<li>
    @if ($person)
        <div class="tree-node animate-fade-in cursor-pointer {{ $isActive ? 'active' : '' }}"
             wire:click="selectPerson({{ $person->id }})">
            <figure class="w-24">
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

        {{-- recursive children --}}
        @if ($level_current < $level_max && $nextLevel->isNotEmpty())
            <ul>
                @foreach ($nextLevel as $child)
                    <x-tree-node.tree-person
                        :person="$child"
                        :ancestors="$ancestors"
                        :descendants="$descendants"
                        :selectedPersonId="$selectedPersonId"
                        :direction="$direction"
                        :level_current="$level_current"
                        :level_max="$level_max"
                    />
                @endforeach
            </ul>
        @endif
    @endif
</li>
