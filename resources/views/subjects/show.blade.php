@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')
@section('subtitle', 'Detail Mata Pelajaran - ' . $subject->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Detail Mata Pelajaran: {{ $subject->name }}</h1>
    </div>
    <div>
        <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Mata Pelajaran</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Nama Mata Pelajaran</label>
                    <p class="h6">{{ $subject->name }}</p>
                </div>
                <div class="mb-0">
                    <label class="form-label text-muted">SKS</label>
                    <p class="h6">
                        <span class="badge bg-primary">{{ $subject->sks }} SKS</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Guru yang Mengajar Mata Pelajaran Ini ({{ $teachers->total() }})</h5>
            </div>
            <div class="card-body">
                @if ($teachers->count())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIP</th>
                                    <th>Nama Guru</th>
                                    <th>Telepon</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teachers as $index => $teacher)
                                <tr>
                                    <td>{{ ($teachers->currentPage() - 1) * $teachers->perPage() + $index + 1 }}</td>
                                    <td><code>{{ $teacher->nip }}</code></td>
                                    <td>{{ $teacher->name }}</td>
                                    <td>{{ $teacher->phone }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        {{ $teachers->links() }}
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i> Belum ada guru yang mengajar mata pelajaran ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
