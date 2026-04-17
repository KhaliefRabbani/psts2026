<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScoreRequest;
use App\Models\Score;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

class ScoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $scores = Score::with(['student', 'subject', 'teacher'])->paginate(10);
        return view('scores.index', compact('scores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::with('grade')->get();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        return view('scores.create', compact('students', 'subjects', 'teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreScoreRequest $request)
    {
        Score::create($request->validated());
        return redirect()->route('scores.index')->with('success', 'Nilai berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Score $score)
    {
        return view('scores.show', compact('score'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Score $score)
    {
        $students = Student::with('grade')->get();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        return view('scores.edit', compact('score', 'students', 'subjects', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreScoreRequest $request, Score $score)
    {
        $score->update($request->validated());
        return redirect()->route('scores.index')->with('success', 'Nilai berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Score $score)
    {
        $score->delete();
        return redirect()->route('scores.index')->with('success', 'Nilai berhasil dihapus');
    }
}
