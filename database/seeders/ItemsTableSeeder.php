<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

 
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
 
class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = json_decode(file_get_contents(database_path('seeders/data/items_data.json')), true);

        foreach ($items as $item) {
            DB::table('items')->insert([
                'location_id'      => $item[0],
                'code'             => $item[1],
                'name'             => $item[2],
                'sub_name'         => $item[3],
                'sku'              => $item[4],
                'ledger'           => $item[5],
                'dashboard'        => $item[6],
                'gl_code'          => $item[7],
                'location_code'    => $item[8],
                'department_code'  => $item[9],
                'kpis'             => $item[10],
                'status'           => $item[11],
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }
    }
}
