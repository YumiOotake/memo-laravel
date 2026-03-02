<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthorsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $params = [];

        for ($i=1; $i <=20 ; $i++) {
            $isLongBio = rand(0, 1);
            $isActive = rand(0 ,1);

            $params[] = [
                'name' => 'Author' . $i,
                'bio' => $isLongBio ? 'これは長文の自己紹介です。' . Str::random(300) : '短文bioです。',
                'age' => rand(0, 1) ? rand(20, 70) : null,
                'is_active' => $isActive,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('authors')->insert($params);

    }
}
