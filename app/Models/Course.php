<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    // Campos que permitimos que Vue rellene (nombre y descripción)
    protected $fillable = ['name', 'description'];

    /**
     * Relación: Un curso tiene muchos estudiantes.
     * Esto nos permitirá, por ejemplo, borrar un curso y que 
     * Laravel sepa qué estudiantes dependen de él.
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}