<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RawDataGetter;
use Illuminate\Support\Facades\DB;

class IndoVillagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $villages = RawDataGetter::getVillages();

        DB::transaction(function() use($villages)
        {
            $collection = collect($villages);
            $parts = $collection->chunk(1000);
            foreach($parts as $subset)
            {
                DB::table('villages')->insert($subset->toArray());
            }
        });
    }
}
