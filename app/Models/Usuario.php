<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_usuario';

    public function area()
    {
        return $this->belongsTo(Area::class, 'id_area', 'id_area');
    }

    public function cargo()
    {
        return $this->belongsTo(Cargo::class, 'id_cargo', 'id_Cargo');
    }

    public function horarioDeTrabajo()
    {
        return $this->belongsTo(HorarioDeTrabajo::class, 'id_horario', 'id_Horario');
    }
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'id_usuario', 'id_usuario');
    }
}