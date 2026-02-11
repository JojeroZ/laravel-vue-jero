<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Campos que permitimos rellenar desde el formulario de Vue
    protected $fillable = ['name', 'email', 'course_id'];

    /**
     * Relación inversa: Un estudiante pertenece a un curso.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}