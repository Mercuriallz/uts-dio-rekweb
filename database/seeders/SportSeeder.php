<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class SportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("sport")->insert([
            [
                "name" => "Soccer",
                "description" => "A team sport played between two teams of eleven players with a spherical ball.",
                "on_date" => "2023-01-15",
                "off_date" => "2023-12-15",
                "location" => "Stadium A",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "name" => "Basketball",
                "description" => "A team sport where two teams, most commonly of five players each, opposing one another on a rectangular court.",
                "on_date" => "2023-02-01",
                "off_date" => "2023-11-30",
                "location" => "Arena B",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "name" => "Tennis",
                "description" => "A racket sport that can be played individually against a single opponent or between two teams of two players each.",
                "on_date" => "2023-03-10",
                "off_date" => "2023-10-20",
                "location" => "Court C",
                "created_at" => now(),
                "updated_at" => now()
            ]
            ]);
    }
}
