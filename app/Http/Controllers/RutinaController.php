<?php

namespace App\Http\Controllers;

use App\Models\Rutina;
use App\Models\Instructor;
use Illuminate\Http\Request;

class RutinaController extends Controller
{
    // Listado de rutinas
    public function index()
    {
        $rutinas = Rutina::with('instructor')->get();
        return view('rutinas.index', compact('rutinas'));
    }

    // Formulario de creación
    public function create()
    {
        $instructores = Instructor::all();
        return view('rutinas.create', compact('instructores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'instructor_id' => 'required|exists:instructores,id',
            'nombre_rutina' => 'required|string|min:3',
            'dias_semana'    => 'required|integer|min:1|max:7',
            'objetivo'      => 'required|string',
        ]);

        Rutina::create($request->all());

        return redirect()->route('rutinas.index')->with('success', 'Rutina creada.');
    }

    public function destroy($id)
    {
        $rutina = Rutina::findOrFail($id);

        $rutina->delete();

        return redirect()->route('rutinas.index')->with('success', 'Rutina eliminada correctamente');
    }

    // Muestra el formulario con los datos cargados para editar
    public function edit($id)
    {
        $rutina = Rutina::findOrFail($id);
        $instructores = Instructor::all();
        return view('rutinas.edit', compact('rutina', 'instructores'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'instructor_id' => 'required|exists:instructores,id',
            'nombre_rutina' => 'required|string|min:3',
            'dias_semana'    => 'required|integer|min:1|max:7',
            'objetivo'      => 'required|string',
        ]);

        $rutina = Rutina::findOrFail($id);
        $rutina->update($request->all());

        return redirect()->route('rutinas.index')->with('success', 'Rutina actualizada correctamente');
    }
}