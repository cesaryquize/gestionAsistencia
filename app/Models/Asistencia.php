<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_asistencia';
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
    public function horarioDeTrabajo()
    {
        return $this->belongsTo(HorarioDeTrabajo::class, 'id_horario', 'id_Horario');
    }
}