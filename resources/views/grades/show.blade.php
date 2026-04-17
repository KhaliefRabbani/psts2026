@extends('layouts.app')

@section('title', 'Detail Kelas')
@section('subtitle', 'Detail Kelas - ' . $grade->name)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Detail Kelas: {{ $grade->name }}</h1>
    </div>
    <div>
        <a href="{{ route('grades.edit', $grade->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('grades.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Kelas</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Nama Kelas</label>
                    <p class="h5">{{ $grade->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Kapasitas</label>
                    <p class="h5">{{ $grade->capacity }} Siswa</p>
                </div>
                <div class="mb-0">
                    <label class="form-label text-muted">Terisi</label>
                    <p class="h5">{{ $students->total() }} Siswa</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Siswa ({{ $students->total() }})</h5>
            <a href="{{ route('students.create', ['grade_id' => $grade->id]) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Siswa
            </a>
        </div>
    </div>
    <div class="card-body">
        @if ($students->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat Lahir</th>
                            <th>Tanggal Lahir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $index => $student)
                        <tr>
                            <td>{{ ($students->currentPage() - 1) * $students->perPage() + $index + 1 }}</td>
                            <td><code>{{ $student->nis }}</code></td>
                            <td>
                                <strong>{{ $student->name }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-{{ $student->gender == 'L' ? 'info' : 'danger' }}">
                                    {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                            <td>{{ $student->birth_place }}</td>
                            <td>{{ $student->birth_date->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Apakah anda yakin ingin menghapus siswa ini?')" 
                                        title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $students->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada siswa di kelas ini.
            </div>
        @endif
    </div>
</div>

@endsection
