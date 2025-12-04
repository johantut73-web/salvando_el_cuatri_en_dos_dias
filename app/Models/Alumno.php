<?php

//app/Models/Alumno.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Alumno extends Model
{
    //INDICA EL NOMBRE CORRECTO DE LA TABLA (ALUMNO)
    protected $table = 'alumno';

    //indica que la llave primaria es 'idalumno', no 'id'
    protected $primarykey = 'idalumno';

    //indica que la llave primaria es un entero (para evitar errores de tipo)
    protected $keytype = 'int';

    //indica que el id es autoincremental (si lo es en tu bd)
    //ya que la query busca ID=2, sabemos que es autoincremental.

    public $incrementing = true;

    //deshabilitar timestaps (como ya lo tenias)
    public $timestamp = false;

    //los campos que se pueden llenar 
    protected $fillabe = ['nombre', 'matricula'];
}
//min 11.42