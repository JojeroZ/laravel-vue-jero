<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Listar estudiantes incluyendo los datos de su curso
    public function index()
    {
        $students = Student::with('course')->get();
        return response()->json($students, 200);
    }

    // Guardar un nuevo estudiante (recibirá course_id desde Vue)
    public function store(Request $request)
    {
        $student = Student::create($request->all());
        return response()->json($student, 201);
    }

    public function show($id)
    {
        // También incluimos el curso al ver uno solo
        return response()->json(Student::with('course')->findOrFail($id), 200);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return response()->json($student, 200);
    }

    public function destroy($id)
    {
        Student::destroy($id);
        return response()->json(null, 204);
    }
}