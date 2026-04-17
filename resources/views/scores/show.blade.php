@extends('layouts.app')

@section('title', 'Detail Nilai')
@section('subtitle', 'Detail Nilai Siswa')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Detail Nilai Siswa</h1>
    </div>
    <div>
        <a href="{{ route('scores.edit', $score->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('scores.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Nilai</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Siswa</label>
                    <p class="h6">{{ $score->student->name }} ({{ $score->student->nis }})</p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Mata Pelajaran</label>
                    <p class="h6">{{ $score->subject->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Guru</label>
                    <p class="h6">{{ $score->teacher->name }}</p>
                </div>
                <div class="mb-0">
                    <label class="form-label text-muted">Nilai</label>
                    <p class="h6">
                        <strong>{{ $score->score }}</strong>
                        @if ($score->score >= 85)
                            <span class="badge bg-success">Sangat Baik</span>
                        @elseif ($score->score >= 75)
                            <span class="badge bg-info">Baik</span>
                        @elseif ($score->score >= 65)
                            <span class="badge bg-warning">Cukup</span>
                        @else
                            <span class="badge bg-danger">Kurang</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
