<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RawDataGetter;
use Illuminate\Support\Facades\DB;

class IndoRegionRegencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $regencies = RawDataGetter::getRegencies();

        DB::table('regencies')->insert($regencies);
    }
}
