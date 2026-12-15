<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Http\Requests\ModuloFormativoRequest;
use Illuminate\Http\RedirectResponse;
use App\Models\ModuloFormativo;
use App\Models\CicloFormativo;
use Illuminate\Http\Request;

class ModuloFormativoController extends Controller
{

    public function index(Request $request): View
{
    $consulta = ModuloFormativo::query();

    if ($request->filled('curso')) {
    $consulta->where('curso_escolar', $request->input('curso'));
    }

    $totalModulos = $consulta->count();
    $totalHoras = $consulta->sum('horas_totales');

    return view('modulos-formativos.index', [
        'modulos' => $consulta->get(),
        'totalModulos' => $totalModulos,
        'totalHoras' => $totalHoras,
    ]);
}

    public function show($id): View
{
    $modulo = ModuloFormativo::findOrFail($id);
    $ciclo = CicloFormativo::find($modulo->ciclo_formativo_id);

    return view('modulos-formativos.show', [
        'id' => $id,
        'modulo' => $modulo,
        'ciclo' => $ciclo,
    ]);
}

    public function create(): View
    {
        return view('modulos-formativos.create');
    }


    public function edit($id): View
{
    $modulo = ModuloFormativo::findOrFail($id);
    $ciclo = CicloFormativo::find($modulo->ciclo_formativo_id);

    return view('modulos-formativos.edit', [
        'id' => $id,
        'modulo' => $modulo,
        'ciclo' => $ciclo,
        'titulo' => 'Modificar módulo formativo ' . $id,
    ]);
}

    public function store(ModuloFormativoRequest $request): RedirectResponse
    {
    $datos = $request->validated();

    return redirect()
        ->route('modulos-formativos.index')
        ->with('mensaje', 'Módulo formativo «' . $datos['nombre'] . '» creado.');
    }   

    public function update(ModuloFormativoRequest $request, $id): RedirectResponse
    {
    ModuloFormativo::findOrFail($id);

    $datos = $request->validated();

    return redirect()
        ->route('modulos-formativos.show', $id)
        ->with('mensaje', 'Módulo formativo «' . $datos['nombre'] . '» actualizado.');
    }
}
