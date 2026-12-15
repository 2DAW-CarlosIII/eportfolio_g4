<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamiliaProfesionalRequest;
use App\Models\FamiliaProfesional;
use Illuminate\Http\Request;

class FamiliaProfesionalController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');

        $familias = FamiliaProfesional::query()
            ->when($buscar, fn ($consulta) => $consulta->where('nombre', 'like', '%' . $buscar . '%'))
            ->orderBy('nombre')
            ->get();

        return view('familias-profesionales.index', [
            'familias' => $familias,
            'buscar' => $buscar,
        ]);
    }

    public function show($id)
    {
        $familia = FamiliaProfesional::findOrFail($id);

        return view('familias-profesionales.show', [
            'id' => $familia->id,
            'familia' => $familia,
        ]);
    }

    public function create()
    {
        return view('familias-profesionales.create');
    }

    public function store(FamiliaProfesionalRequest $request)
    {
        $datos = $request->validated();

        return redirect()
            ->route('familias-profesionales.index')
            ->with('mensaje', "Familia profesional «{$datos['nombre']}» creada.");
    }

    public function edit($id)
    {
        $familia = FamiliaProfesional::findOrFail($id);

        return view('familias-profesionales.edit', [
            'id' => $familia->id,
            'familia' => $familia,
        ]);
    }

    public function update(FamiliaProfesionalRequest $request, $id)
    {
        $familia = FamiliaProfesional::findOrFail($id);
        $datos = $request->validated();

        return redirect()
            ->route('familias-profesionales.show', $familia->id)
            ->with('mensaje', "Familia profesional «{$datos['nombre']}» actualizada.");
    }
}
