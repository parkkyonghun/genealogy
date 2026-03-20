<?php

declare(strict_types=1);

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Person;
use Illuminate\View\View;

class PeopleController extends Controller
{
    private function checkPermission(string $permission): void
    {
        abort_unless(auth()->user()->hasPermission($permission), 403, __('app.unauthorized_access'));
    }

    public function search(): View
    {
        return view('back.people.search');
    }

    public function birthdays(int $months = 2): View
    {
        $people = Person::whereNotNull('dob')
            ->whereRaw("
                (EXTRACT(MONTH FROM NOW()) + {$months} > 12 AND (to_char(dob, 'MM-DD') >= to_char(NOW(), 'MM-DD') OR to_char(dob, 'MM-DD') <= to_char(NOW() + INTERVAL '{$months} months', 'MM-DD')))
                OR 
                (EXTRACT(MONTH FROM NOW()) + {$months} <= 12 AND (to_char(dob, 'MM-DD') >= to_char(NOW(), 'MM-DD') AND to_char(dob, 'MM-DD') <= to_char(NOW() + INTERVAL '{$months} months', 'MM-DD')))
            ")
            ->orderByRaw("(CASE WHEN to_char(dob, 'MM-DD') >= to_char(NOW(), 'MM-DD') THEN 0 ELSE 1 END), to_char(dob, 'MM-DD')")
            ->get();

        return view('back.people.birthdays', compact('months', 'people'));
    }

    public function add(): View
    {
        $this->checkPermission('person:create');

        return view('back.people.add.person');
    }

    public function show(Person $person): View
    {
        return view('back.people.show', compact('person'));
    }

    public function ancestors(Person $person): View
    {
        return view('back.people.ancestors', compact('person'));
    }

    public function descendants(Person $person): View
    {
        return view('back.people.descendants', compact('person'));
    }

    public function chart(Person $person): View
    {
        return view('back.people.chart', compact('person'));
    }

    public function tree(Person $person): View
    {
        return view('back.people.tree', compact('person'));
    }

    public function history(Person $person): View
    {
        return view('back.people.history', compact('person'));
    }

    public function datasheet(Person $person): View
    {
        return view('back.people.datasheet', compact('person'));
    }

    public function addFather(Person $person): View
    {
        $this->checkPermission('person:create');

        return view('back.people.add.father', compact('person'));
    }

    public function addMother(Person $person): View
    {
        $this->checkPermission('person:create');

        return view('back.people.add.mother', compact('person'));
    }

    public function addChild(Person $person): View
    {
        $this->checkPermission('person:create');

        return view('back.people.add.child', compact('person'));
    }

    public function addPartner(Person $person): View
    {
        $this->checkPermission('couple:create');

        return view('back.people.add.partner', compact('person'));
    }

    public function editContact(Person $person): View
    {
        $this->checkPermission('person:update');

        return view('back.people.edit.contact', compact('person'));
    }

    public function editDeath(Person $person): View
    {
        $this->checkPermission('person:update');

        return view('back.people.edit.death', compact('person'));
    }

    public function editFamily(Person $person): View
    {
        $this->checkPermission('person:update');

        return view('back.people.edit.family', compact('person'));
    }

    public function editFiles(Person $person): View
    {
        $this->checkPermission('person:update');

        return view('back.people.edit.files', compact('person'));
    }

    public function editPhotos(Person $person): View
    {
        $this->checkPermission('person:update');

        return view('back.people.edit.photos', compact('person'));
    }

    public function editProfile(Person $person): View
    {
        $this->checkPermission('person:update');

        return view('back.people.edit.profile', compact('person'));
    }

    public function editPartner(Person $person, Couple $couple): View
    {
        $this->checkPermission('couple:update');

        return view('back.people.edit.partner', compact('person', 'couple'));
    }
}
