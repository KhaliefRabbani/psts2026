@extends('layouts.app')

@section('title', 'Detail Guru Mata Pelajaran')
@section('subtitle', 'Detail Penugasan Guru ke Mata Pelajaran')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Detail Penugasan Guru Mata Pelajaran</h1>
    </div>
    <div>
        <a href="{{ route('teacher-subjects.edit', $teacherSubject->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('teacher-subjects.index') }}" class="btn btn-secondary">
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
                    <p class="h6">{{ $teacherSubject->teacher->name }}</p>
                </div>
                <div class="mb-0">
                    <label class="form-label text-muted">Mata Pelajaran</label>
                    <p class="h6">{{ $teacherSubject->subject->name }} <span class="badge bg-success">{{ $teacherSubject->subject->sks }} SKS</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
