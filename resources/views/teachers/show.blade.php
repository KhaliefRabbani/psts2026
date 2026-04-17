@extends('layouts.app')

@section('title', 'Detail Guru')
@section('subtitle', 'Detail Guru - ' . $teacher->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Detail Guru: {{ $teacher->name }}</h1>
    </div>
    <div>
        <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Guru</h5>
            </div>
            <div class="card-body">
                @if ($teacher->photo)
                    <div class="mb-3 text-center">
                        <img src="{{ asset('storage/' . $teacher->photo) }}" alt="Foto {{ $teacher->name }}" 
                            style="max-width: 100%; border-radius: 5px;">
                    </div>
                @endif
                <div class="mb-3">
                    <label class="form-label text-muted">NIP</label>
                    <p class="h6"><code>{{ $teacher->nip }}</code></p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Nama</label>
                    <p class="h6">{{ $teacher->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Jenis Kelamin</label>
                    <p class="h6">
                        <span class="badge bg-{{ $teacher->gender == 'L' ? 'info' : 'danger' }}">
                            {{ $teacher->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </span>
                    </p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Tempat Lahir</label>
                    <p class="h6">{{ $teacher->birth_place }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Tanggal Lahir</label>
                    <p class="h6">{{ $teacher->birth_date->format('d F Y') }}</p>
                </div>
                <div class="mb-0">
                    <label class="form-label text-muted">Telepon</label>
                    <p class="h6">{{ $teacher->phone }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Kelas yang Diampu ({{ $grades->total() }})</h5>
            </div>
            <div class="card-body">
                @if ($grades->count())
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($grades as $index => $grade)
                                <tr>
                                    <td>{{ ($grades->currentPage() - 1) * $grades->perPage() + $index + 1 }}</td>
                                    <td>{{ $grade->name }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> Belum ada kelas yang diampu.
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Mata Pelajaran yang Diajar ({{ $subjects->total() }})</h5>
            </div>
            <div class="card-body">
                @if ($subjects->count())
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mata Pelajaran</th>
                                    <th>SKS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subjects as $index => $subject)
                                <tr>
                                    <td>{{ ($subjects->currentPage() - 1) * $subjects->perPage() + $index + 1 }}</td>
                                    <td>{{ $subject->name }}</td>
                                    <td><span class="badge bg-success">{{ $subject->sks }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> Belum ada mata pelajaran yang diajar.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
