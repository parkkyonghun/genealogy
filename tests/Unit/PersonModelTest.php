<?php

namespace Tests\Unit;

use App\Models\Person;
use Carbon\Carbon;
use Tests\TestCase;

class PersonModelTest extends TestCase
{
    /** @test */
    public function it_calculates_age_correctly_for_deceased_person_with_dob_and_yod()
    {
        $person = new Person([
            'dob' => '1950-06-15',
            'yod' => 2020,
        ]);

        $this->assertEquals(70, $person->age);
    }

    /** @test */
    public function it_calculates_age_correctly_for_deceased_person_with_yob_and_dod()
    {
        $person = new Person([
            'yob' => 1950,
            'dod' => '2020-06-15',
        ]);

        $this->assertEquals(70, $person->age);
    }
}
