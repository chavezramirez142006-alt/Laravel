<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::orderBy('id_curso', 'desc')->get();
        return response()->json($cursos);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_curso' => 'required|string|max:255',
            'creditos' => 'required|integer',
            'descripcion' => 'nullable|string|max:500',
        ]);

        $curso = Curso::create($validated);
        return response()->json($curso, 201);
    }
}
