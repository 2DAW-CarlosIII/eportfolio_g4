<?php

namespace App\Http\Controllers;

use App\Models\CicloFormativo;
use App\Models\FamiliaProfesional;
use App\Http\Requests\CicloFormativoRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CicloFormativoController extends Controller
{
    public function index(Request $request): View
    {
        $consulta = CicloFormativo::query();

        if ($request->filled('grado')) {
            $consulta->where('grado', $request->input('grado'));
        }

        $ciclosFormativos = $consulta->get();

        return view('ciclos-formativos.index', [
            'ciclosFormativos' => $ciclosFormativos,
            'cantidad' => $ciclosFormativos->count(),
            'gradoSeleccionado' => $request->input('grado'),
        ]);
    }

    public function show(int $id): View
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);

        $familiaProfesional = FamiliaProfesional::find(
            $cicloFormativo->familia_profesional_id
        );

        return view('ciclos-formativos.show', [
            'cicloFormativo' => $cicloFormativo,
            'codigoFamilia' => $familiaProfesional?->codigo,
            'id' => $id,
        ]);
    }

    public function create(): View
    {
        return view('ciclos-formativos.create');
    }

    public function edit(int $id): View
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);

        $familiaProfesional = FamiliaProfesional::find(
            $cicloFormativo->familia_profesional_id
        );

        return view('ciclos-formativos.edit', [
            'cicloFormativo' => $cicloFormativo,
            'codigoFamilia' => $familiaProfesional?->codigo,
            'id' => $id,
            'titulo' => 'Modificar ciclo formativo ' . $id,
        ]);
    }

    public function store(CicloFormativoRequest $request)
    {
        $datos = $request->validated();

        return redirect()
            ->route('ciclos-formativos.index')
            ->with('mensaje', 'Ciclo formativo «' . $datos['nombre'] . '» creado.');
    }

    public function update(CicloFormativoRequest $request, int $id)
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);

        $datos = $request->validated();

        return redirect()
            ->route('ciclos-formativos.show', ['id' => $id])
            ->with('mensaje', 'Ciclo formativo «' . $datos['nombre'] . '» actualizado.');
    }
}
