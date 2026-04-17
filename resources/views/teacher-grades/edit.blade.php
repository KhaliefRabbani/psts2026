@extends('layouts.app')

@section('title', 'Edit Guru Kelas')
@section('subtitle', 'Edit Penugasan Guru ke Kelas')

@section('content')
<div class="page-header">
    <h1>Edit Penugasan Guru Kelas</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('teacher-grades.update', $teacherGrade->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="teacher_id" class="form-label">Guru <span class="text-danger">*</span></label>
                        <select class="form-select @error('teacher_id') is-invalid @enderror" 
                            id="teacher_id" name="teacher_id" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id', $teacherGrade->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->nip }} - {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="grade_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                        <select class="form-select @error('grade_id') is-invalid @enderror" 
                            id="grade_id" name="grade_id" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($grades as $grade)
                                <option value="{{ $grade->id }}" {{ old('grade_id', $teacherGrade->grade_id) == $grade->id ? 'selected' : '' }}>
                                    {{ $grade->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('grade_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                        <a href="{{ route('teacher-grades.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
