<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HorarioDeTrabajo extends Model
{
    use HasFactory;

    protected $table = 'horario_de_trabajos';

    protected $primaryKey = 'id_Horario';

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_horario', 'id_Horario');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'id_horario', 'id_Horario');
    }
}