<?php

declare(strict_types=1);

namespace App\Livewire\People;

use App\Models\Person;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

class TreeInteractive extends Component
{
    /* -------------------------------------------------------------------------------------------- */
    // Properties
    /* -------------------------------------------------------------------------------------------- */

    public $person;

    public ?int $selectedPersonId = null;

    public int $ancestorLevels = 3;

    public int $ancestorLevelsMin = 1;

    public int $ancestorLevelsMax = 10;

    public int $descendantLevels = 3;

    public int $descendantLevelsMin = 1;

    public int $descendantLevelsMax = 10;

    public bool $showPartners = true;

    public Collection $ancestors;

    public Collection $descendants;

    /* -------------------------------------------------------------------------------------------- */
    // Lifecycle
    /* -------------------------------------------------------------------------------------------- */

    public function mount(): void
    {
        $this->selectedPersonId = $this->person->id;

        $this->loadAncestors();
        $this->loadDescendants();
    }

    /* -------------------------------------------------------------------------------------------- */
    // Actions
    /* -------------------------------------------------------------------------------------------- */

    public function selectPerson(int $id): void
    {
        $this->selectedPersonId = $id;
        $this->person           = Person::find($id);

        $this->loadAncestors();
        $this->loadDescendants();

        $this->dispatch('personSelected', id: $id);
    }

    public function incrementAncestors(): void
    {
        if ($this->ancestorLevels < $this->ancestorLevelsMax) {
            $this->ancestorLevels++;
        }
    }

    public function decrementAncestors(): void
    {
        if ($this->ancestorLevels > $this->ancestorLevelsMin) {
            $this->ancestorLevels--;
        }
    }

    public function incrementDescendants(): void
    {
        if ($this->descendantLevels < $this->descendantLevelsMax) {
            $this->descendantLevels++;
        }
    }

    public function decrementDescendants(): void
    {
        if ($this->descendantLevels > $this->descendantLevelsMin) {
            $this->descendantLevels--;
        }
    }

    /* -------------------------------------------------------------------------------------------- */
    // Data Loading
    /* -------------------------------------------------------------------------------------------- */

    private function loadAncestors(): void
    {
        $this->ancestors = collect(DB::select($this->getAncestorQuery()));

        $maxDegree               = $this->ancestors->max('degree') ?? 0;
        $this->ancestorLevelsMax = min((int) $maxDegree + 1, 10);

        if ($this->ancestorLevels > $this->ancestorLevelsMax) {
            $this->ancestorLevels = $this->ancestorLevelsMax;
        }
    }

    private function loadDescendants(): void
    {
        $this->descendants = collect(DB::select($this->getDescendantQuery()));

        $maxDegree                 = $this->descendants->max('degree') ?? 0;
        $this->descendantLevelsMax = min((int) $maxDegree + 1, 10);

        if ($this->descendantLevels > $this->descendantLevelsMax) {
            $this->descendantLevels = $this->descendantLevelsMax;
        }
    }

    /* -------------------------------------------------------------------------------------------- */
    // Recursive Queries
    /* -------------------------------------------------------------------------------------------- */

    private function getAncestorQuery(): string
    {
        $personId = $this->person->id;
        $maxLevel = $this->ancestorLevelsMax;

        return "
            WITH RECURSIVE ancestors AS (
                SELECT
                    id, firstname, surname, sex, father_id, mother_id, dod, yod, team_id, photo,
                    0 AS degree,
                    CAST(id AS VARCHAR(1024)) AS sequence
                FROM people
                WHERE deleted_at IS NULL AND id = $personId

                UNION ALL

                SELECT
                    p.id, p.firstname, p.surname, p.sex, p.father_id, p.mother_id, p.dod, p.yod, p.team_id, p.photo,
                    a.degree + 1 AS degree,
                    CAST(a.sequence || ',' || p.id AS VARCHAR(1024)) AS sequence
                FROM people p
                JOIN ancestors a ON p.id = a.father_id OR p.id = a.mother_id
                WHERE p.deleted_at IS NULL
                AND a.degree < $maxLevel
            )

            SELECT * FROM ancestors ORDER BY degree, sex DESC;
        ";
    }

    private function getDescendantQuery(): string
    {
        $personId = $this->person->id;
        $maxLevel = $this->descendantLevelsMax;

        return "
            WITH RECURSIVE descendants AS (
                SELECT
                    id, firstname, surname, sex, father_id, mother_id, dod, yod, team_id, photo, dob, yob,
                    0 AS degree,
                    CAST(id AS VARCHAR(1024)) AS sequence
                FROM people
                WHERE deleted_at IS NULL AND id = $personId

                UNION ALL

                SELECT
                    p.id, p.firstname, p.surname, p.sex, p.father_id, p.mother_id, p.dod, p.yod, p.team_id, p.photo, p.dob, p.yob,
                    d.degree + 1 AS degree,
                    CAST(d.sequence || ',' || p.id AS VARCHAR(1024)) AS sequence
                FROM people p
                JOIN descendants d ON d.id = p.father_id OR d.id = p.mother_id
                WHERE p.deleted_at IS NULL
                AND d.degree < $maxLevel
            )

            SELECT * FROM descendants ORDER BY degree, dob, yob;
        ";
    }

    /* -------------------------------------------------------------------------------------------- */
    // Render
    /* -------------------------------------------------------------------------------------------- */

    public function render(): View
    {
        return view('livewire.people.tree-interactive');
    }
}
