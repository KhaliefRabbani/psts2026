@extends('layouts.app')

@section('title', 'Detail Guru Kelas')
@section('subtitle', 'Detail Penugasan Guru ke Kelas')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Detail Penugasan Guru Kelas</h1>
    </div>
    <div>
        <a href="{{ route('teacher-grades.edit', $teacherGrade->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('teacher-grades.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Penugasan</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Guru</label>
                    <p class="h6">{{ $teacherGrade->teacher->name }}</p>
                </div>
                <div class="mb-0">
                    <label class="form-label text-muted">Kelas</label>
                    <p class="h6">{{ $teacherGrade->grade->name }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
