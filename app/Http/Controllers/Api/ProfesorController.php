<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profesor;
use Illuminate\Http\Request;

class ProfesorController extends Controller
{
    public function index()
    {
        $profesores = Profesor::orderBy('id_profesor', 'desc')->get();
        return response()->json($profesores);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'dni' => 'required|string|unique:profesores,dni',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:15',
            'email' => 'required|email|unique:profesores,email',
            'especialidad' => 'required|string|max:255',
        ]);

        $profesor = Profesor::create($validated);
        return response()->json($profesor, 201);
    }
}
