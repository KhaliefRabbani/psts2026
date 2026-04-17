<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeacherSubjectRequest;
use App\Models\TeacherSubject;
use App\Models\Teacher;
use App\Models\Subject;

class TeacherSubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teacherSubjects = TeacherSubject::with(['teacher', 'subject'])->paginate(10);
        return view('teacher-subjects.index', compact('teacherSubjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers = Teacher::all();
        $subjects = Subject::all();
        return view('teacher-subjects.create', compact('teachers', 'subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeacherSubjectRequest $request)
    {
        TeacherSubject::create($request->validated());
        return redirect()->route('teacher-subjects.index')->with('success', 'Penugasan guru mata pelajaran berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(TeacherSubject $teacherSubject)
    {
        return view('teacher-subjects.show', compact('teacherSubject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TeacherSubject $teacherSubject)
    {
        $teachers = Teacher::all();
        $subjects = Subject::all();
        return view('teacher-subjects.edit', compact('teacherSubject', 'teachers', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTeacherSubjectRequest $request, TeacherSubject $teacherSubject)
    {
        $teacherSubject->update($request->validated());
        return redirect()->route('teacher-subjects.index')->with('success', 'Penugasan guru mata pelajaran berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TeacherSubject $teacherSubject)
    {
        $teacherSubject->delete();
        return redirect()->route('teacher-subjects.index')->with('success', 'Penugasan guru mata pelajaran berhasil dihapus');
    }
}
