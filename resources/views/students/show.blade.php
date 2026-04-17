@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('subtitle', 'Detail Siswa - ' . $student->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Detail Siswa: {{ $student->name }}</h1>
    </div>
    <div>
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Siswa</h5>
            </div>
            <div class="card-body">
                @if ($student->photo)
                    <div class="mb-3 text-center">
                        <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto {{ $student->name }}" 
                            style="max-width: 100%; border-radius: 5px;">
                    </div>
                @endif
                <div class="mb-3">
                    <label class="form-label text-muted">NIS</label>
                    <p class="h6"><code>{{ $student->nis }}</code></p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Nama</label>
                    <p class="h6">{{ $student->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Jenis Kelamin</label>
                    <p class="h6">
                        <span class="badge bg-{{ $student->gender == 'L' ? 'info' : 'danger' }}">
                            {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </span>
                    </p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Kelas</label>
                    <p class="h6">{{ $student->grade->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Tempat Lahir</label>
                    <p class="h6">{{ $student->birth_place }}</p>
                </div>
                <div class="mb-0">
                    <label class="form-label text-muted">Tanggal Lahir</label>
                    <p class="h6">{{ $student->birth_date->format('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Nilai Siswa</h5>
            </div>
            <div class="card-body">
                @if ($scores->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Guru</th>
                                    <th>Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($scores as $index => $score)
                                <tr>
                                    <td>{{ ($scores->currentPage() - 1) * $scores->perPage() + $index + 1 }}</td>
                                    <td>{{ $score->subject->name }}</td>
                                    <td>{{ $score->teacher->name }}</td>
                                    <td>
                                        <strong>{{ $score->score }}</strong>
                                    </td>
                                    <td>
                                        @if ($score->score >= 85)
                                            <span class="badge bg-success">Sangat Baik</span>
                                        @elseif ($score->score >= 75)
                                            <span class="badge bg-info">Baik</span>
                                        @elseif ($score->score >= 65)
                                            <span class="badge bg-warning">Cukup</span>
                                        @else
                                            <span class="badge bg-danger">Kurang</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        {{ $scores->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Belum ada data nilai untuk siswa ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
