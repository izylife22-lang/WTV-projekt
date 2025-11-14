<?php



namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('movies')->insert([
            [
                'title' => 'Iron Man',
                'description' => 'Tony Stark, génius, miliardář...',
                'poster_url' => 'poster_iron_man.jpg',
                'release_year' => 2008,
                'phase' => 'Phase 1',
                'rating' => 7.9,
            ],
            [
                'title' => 'Captain America: The First Avenger',
                'description' => 'Příběh Steva Rogerse, který se promění v supervojáka.',
                'poster_url' => 'poster_cap_1.jpg',
                'release_year' => 2011,
                'phase' => 'Phase 1',
                'rating' => 7.5,
            ],
            
        ]);
    }
}
