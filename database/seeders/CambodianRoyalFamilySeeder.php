<?php

namespace Database\Seeders;

use App\Models\Couple;
use App\Models\Person;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Facades\CauserResolver;

class CambodianRoyalFamilySeeder extends Seeder
{
    protected $royal_family_team = 1;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->royal_family_team = DB::table('teams')->value('id') ?? 1;

        $user                  = User::find(1);
        if ($user) {
            $user->current_team_id = $this->royal_family_team;
            $user->save();
            auth()->login($user);
            CauserResolver::setCauser($user);
        }

        $this->generateCambodianRoyalFamilyTestData();

        if ($user) {
            auth()->logout();
        }
    }

    protected function generateCambodianRoyalFamilyTestData(): void
    {
        $people = [
            'Ang Duong' => ['id' => 1001, 'firstname' => 'Ang', 'surname' => 'Duong', 'yob' => '1796', 'yod' => '1860', 'sex' => 'm', 'photo' => '1001_001_demo.png', 'summary' => 'The patriarch from whom both the Norodom and Sisowath royal houses descend.', 'team_id' => $this->royal_family_team],
            
            'Norodom' => ['id' => 1002, 'firstname' => 'Norodom', 'surname' => 'Norodom', 'yob' => '1834', 'yod' => '1904', 'sex' => 'm', 'photo' => '1002_001_demo.png', 'summary' => 'Son of Ang Duong and the founder of the House of Norodom.', 'team_id' => $this->royal_family_team],
            'Sisowath' => ['id' => 1003, 'firstname' => 'Sisowath', 'surname' => 'Sisowath', 'yob' => '1840', 'yod' => '1927', 'sex' => 'm', 'photo' => '1003_001_demo.png', 'summary' => 'Son of Ang Duong, founded the House of Sisowath.', 'team_id' => $this->royal_family_team],

            'Norodom_Sutharot' => ['id' => 1004, 'firstname' => 'Norodom', 'surname' => 'Sutharot', 'yob' => '1872', 'yod' => '1945', 'sex' => 'm', 'photo' => '1004_001_demo.png', 'summary' => 'Prince Norodom Sutharot, son of King Norodom.', 'team_id' => $this->royal_family_team],
            'Sisowath_Monivong' => ['id' => 1005, 'firstname' => 'Sisowath', 'surname' => 'Monivong', 'yob' => '1875', 'yod' => '1941', 'sex' => 'm', 'photo' => '1005_001_demo.png', 'summary' => 'King Sisowath Monivong, son of King Sisowath.', 'team_id' => $this->royal_family_team],

            'Norodom_Suramarit' => ['id' => 1006, 'firstname' => 'Norodom', 'surname' => 'Suramarit', 'yob' => '1896', 'yod' => '1960', 'sex' => 'm', 'photo' => '1006_001_demo.png', 'summary' => 'King Norodom Suramarit, grandson of Norodom. Father of Sihanouk.', 'team_id' => $this->royal_family_team],
            'Sisowath_Kossamak' => ['id' => 1007, 'firstname' => 'Sisowath', 'surname' => 'Kossamak', 'yob' => '1904', 'yod' => '1975', 'sex' => 'f', 'photo' => '1007_001_demo.png', 'summary' => 'Queen Sisowath Kossamak, wife of Norodom Suramarit. Mother of Sihanouk.', 'team_id' => $this->royal_family_team],

            'Sihanouk' => ['id' => 1008, 'firstname' => 'Norodom', 'surname' => 'Sihanouk', 'nickname' => 'Sihanouk', 'yob' => '1922', 'yod' => '2012', 'sex' => 'm', 'photo' => '1008_001_demo.png', 'summary' => 'King Norodom Sihanouk. Reigned as King multiple times and a pivotal figure in Cambodian history.', 'team_id' => $this->royal_family_team],
            'Monineath' => ['id' => 1009, 'firstname' => 'Norodom', 'surname' => 'Monineath', 'birthname' => 'Paule Monique Izzi', 'yob' => '1936', 'sex' => 'f', 'photo' => '1009_001_demo.png', 'summary' => 'Queen Norodom Monineath Sihanouk, wife of Norodom Sihanouk.', 'team_id' => $this->royal_family_team],
            
            'Sihamoni' => ['id' => 1010, 'firstname' => 'Norodom', 'surname' => 'Sihamoni', 'yob' => '1953', 'sex' => 'm', 'photo' => '1010_001_demo.png', 'summary' => 'Current King of Cambodia, ascending the throne in 2004. He is unmarried and has no children.', 'team_id' => $this->royal_family_team],
            'Ranariddh' => ['id' => 1011, 'firstname' => 'Norodom', 'surname' => 'Ranariddh', 'yob' => '1944', 'yod' => '2021', 'sex' => 'm', 'photo' => '1011_001_demo.png', 'summary' => 'Prince Norodom Ranariddh, half-brother of King Sihamoni. Played a significant role in Cambodian politics.', 'team_id' => $this->royal_family_team]
        ];

        $models = [];
        foreach ($people as $key => $data) {
            $models[$key] = Person::updateOrCreate(
                ['id' => $data['id']],
                collect($data)->except('id')->toArray()
            );
        }

        // Parent relationships (Ang Duong's sons)
        $models['Norodom']->update(['father_id' => $models['Ang Duong']->id]);
        $models['Sisowath']->update(['father_id' => $models['Ang Duong']->id]);

        // Norodom's line
        $models['Norodom_Sutharot']->update(['father_id' => $models['Norodom']->id]);
        $models['Norodom_Suramarit']->update(['father_id' => $models['Norodom_Sutharot']->id]);

        // Sisowath's line
        $models['Sisowath_Monivong']->update(['father_id' => $models['Sisowath']->id]);
        $models['Sisowath_Kossamak']->update(['father_id' => $models['Sisowath_Monivong']->id]);

        // Sihanouk's parents
        $models['Sihanouk']->update([
            'father_id' => $models['Norodom_Suramarit']->id,
            'mother_id' => $models['Sisowath_Kossamak']->id
        ]);

        // Sihamoni (son of Sihanouk)
        $models['Sihamoni']->update([
            'father_id' => $models['Sihanouk']->id,
            'mother_id' => $models['Monineath']->id
        ]);

        // Ranariddh (son of Sihanouk)
        $models['Ranariddh']->update(['father_id' => $models['Sihanouk']->id]);

        // Couples (married pairs)
        Couple::updateOrCreate(
            ['person1_id' => $models['Norodom_Suramarit']->id, 'person2_id' => $models['Sisowath_Kossamak']->id],
            [
                'is_married' => 1,
                'has_ended' => 1,
                'team_id' => $this->royal_family_team
            ]
        );

        Couple::updateOrCreate(
            ['person1_id' => $models['Sihanouk']->id, 'person2_id' => $models['Monineath']->id],
            [
                'is_married' => 1,
                'has_ended' => 1,
                'team_id' => $this->royal_family_team
            ]
        );
    }
}
