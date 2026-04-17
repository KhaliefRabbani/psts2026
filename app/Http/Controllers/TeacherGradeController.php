<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeacherGradeRequest;
use App\Models\TeacherGrade;
use App\Models\Teacher;
use App\Models\Grade;

class TeacherGradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teacherGrades = TeacherGrade::with(['teacher', 'grade'])->paginate(10);
        return view('teacher-grades.index', compact('teacherGrades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers = Teacher::all();
        $grades = Grade::all();
        return view('teacher-grades.create', compact('teachers', 'grades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeacherGradeRequest $request)
    {
        TeacherGrade::create($request->validated());
        return redirect()->route('teacher-grades.index')->with('success', 'Penugasan guru kelas berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(TeacherGrade $teacherGrade)
    {
        return view('teacher-grades.show', compact('teacherGrade'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TeacherGrade $teacherGrade)
    {
        $teachers = Teacher::all();
        $grades = Grade::all();
        return view('teacher-grades.edit', compact('teacherGrade', 'teachers', 'grades'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTeacherGradeRequest $request, TeacherGrade $teacherGrade)
    {
        $teacherGrade->update($request->validated());
        return redirect()->route('teacher-grades.index')->with('success', 'Penugasan guru kelas berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TeacherGrade $teacherGrade)
    {
        $teacherGrade->delete();
        return redirect()->route('teacher-grades.index')->with('success', 'Penugasan guru kelas berhasil dihapus');
    }
}
