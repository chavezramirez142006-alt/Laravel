<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Alumno extends Model
{
    use HasFactory;
    // 1. Declarar la llave primaria personalizada
    protected $primaryKey = 'id_alumno';
    // 2. Permitir asignación masiva para estos campos
    protected $fillable = [
        'nombre',
        'apellidos',
        'fecha_nacimiento',
        'dni',
        'direccion',
        'telefono',
        'email',
        'estado_matricula'
    ];
}
