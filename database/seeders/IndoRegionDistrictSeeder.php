<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RawDataGetter;
use Illuminate\Support\Facades\DB;

class IndoRegionDistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $districts = RawDataGetter::getDistricts();

        DB::table('districts')->insert($districts);
    }
}
