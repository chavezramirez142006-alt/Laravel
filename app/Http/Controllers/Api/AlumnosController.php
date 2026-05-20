<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnosController extends Controller
{
    // Método para devolver todos los alumnos (Petición GET)
    public function index()
    {
        $alumnos = Alumno::orderBy('id_alumno', 'desc')->get();
        return response()->json($alumnos);
    }
    // Método para guardar un nuevo alumno(Petición POST)
    public function store(Request $request)
    {
        // 1. Validamos los datos que llegan de React
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'dni' => 'required|string|max:15|unique:alumnos,dni',
            'email' => 'required|email|unique:alumnos,email',
            'estado_matricula' => 'required|in:matriculado,inactivo',
        ]);
        // 2. Guardamos en la base de datos
        $alumno = Alumno::create($validated);
        // 3. Respondemos con código 201 (Created)
        return response()->json($alumno, 201);
    }
}
