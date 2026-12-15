<?php

namespace Database\Seeders;
use App\Models\ModuloFormativo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
Use App\Models\User;
class MatriculaSeeder extends Seeder
{
    $ciclos2DAW = ModuloFormativo::all()->
    public function run(): void
    {
        User::factory()->create([
            'estudiante_id'=>1,

        ]);
    }
}
