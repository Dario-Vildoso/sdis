<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            if (DB::table('demo_seed_runs')->where('name', 'initial-demo')->exists()) {
                return;
            }

            $this->call(DatabaseSeeder::class);

            DB::table('demo_seed_runs')->insert([
                'name' => 'initial-demo',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }
}
