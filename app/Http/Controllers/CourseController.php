<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Listar todos los cursos
    public function index()
    {
        return response()->json(Course::all(), 200);
    }

    // Guardar un nuevo curso
    public function store(Request $request)
    {
        $course = Course::create($request->all());
        return response()->json($course, 201);
    }

    // Mostrar un curso específico
    public function show($id)
    {
        return response()->json(Course::findOrFail($id), 200);
    }

    // Actualizar un curso
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $course->update($request->all());
        return response()->json($course, 200);
    }

    // Eliminar un curso
    public function destroy($id)
    {
        Course::destroy($id);
        return response()->json(null, 204);
    }
}