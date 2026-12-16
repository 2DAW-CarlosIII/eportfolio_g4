<?php

namespace Database\Seeders;
use App\Models\ModuloFormativo;
use App\Models\CicloFormativo;
use App\Models\User;
use App\Models\Matricula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class MatriculaSeeder extends Seeder
{
    public function run(): void
    {
        $codCiclo = CicloFormativo::where('codigo', 'DAPW3')->pluck('id');
        $modulosCicloSegundo = ModuloFormativo::where('ciclo_formativo_id', $codCiclo)->where('curso_escolar', 'SEGUNDO')->pluck('id');
        $modulosCicloPrimero = ModuloFormativo::where('ciclo_formativo_id', $codCiclo)->where('curso_escolar', 'PRIMERO')->pluck('id');
        $primerEstudiante = User::first()->value('id');
        $restoEstudiantes = User::where('id', '>', '1')->pluck('id');
        User::find(1)->modulosMatriculados()->attach($modulosCicloSegundo);
        User::where('id', '>', 1)->get()->each(function ($user) use ($modulosCicloPrimero) {
            $user->modulosMatriculados()->attach($modulosCicloPrimero);
        });
    }
}
