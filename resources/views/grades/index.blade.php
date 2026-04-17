@extends('layouts.app')

@section('title', 'Kelas')
@section('subtitle', 'Data Kelas')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Daftar Kelas</h1>
    </div>
    <a href="{{ route('grades.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kelas
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if ($grades->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Kapasitas</th>
                            <th>Terisi</th>
                            <th>Persentase</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($grades as $index => $grade)
                        <tr>
                            <td>{{ ($grades->currentPage() - 1) * $grades->perPage() + $index + 1 }}</td>
                            <td><strong>{{ $grade->name }}</strong></td>
                            <td>{{ $grade->capacity }}</td>
                            <td>{{ $grade->students()->count() }}</td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" role="progressbar" 
                                        style="width: {{ ($grade->students()->count() / $grade->capacity) * 100 }}%"
                                        aria-valuenow="{{ $grade->students()->count() }}" 
                                        aria-valuemin="0" 
                                        aria-valuemax="{{ $grade->capacity }}">
                                        {{ round(($grade->students()->count() / $grade->capacity) * 100, 1) }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('grades.show', $grade->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('grades.edit', $grade->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Apakah anda yakin ingin menghapus kelas ini?')" 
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
                {{ $grades->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data kelas. <a href="{{ route('grades.create') }}">Tambah kelas sekarang</a>
            </div>
        @endif
    </div>
</div>

@endsection
