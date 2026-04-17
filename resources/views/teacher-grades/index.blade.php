@extends('layouts.app')

@section('title', 'Guru Kelas')
@section('subtitle', 'Data Penugasan Guru ke Kelas')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Daftar Penugasan Guru Kelas</h1>
    </div>
    <a href="{{ route('teacher-grades.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Penugasan
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if ($teacherGrades->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIP Guru</th>
                            <th>Nama Guru</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teacherGrades as $index => $teacherGrade)
                        <tr>
                            <td>{{ ($teacherGrades->currentPage() - 1) * $teacherGrades->perPage() + $index + 1 }}</td>
                            <td><code>{{ $teacherGrade->teacher->nip }}</code></td>
                            <td>{{ $teacherGrade->teacher->name }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $teacherGrade->grade->name }}</span>
                            </td>
                            <td>
                                <a href="{{ route('teacher-grades.show', $teacherGrade->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('teacher-grades.edit', $teacherGrade->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('teacher-grades.destroy', $teacherGrade->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Apakah anda yakin ingin menghapus penugasan ini?')" 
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
                {{ $teacherGrades->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data penugasan guru kelas. <a href="{{ route('teacher-grades.create') }}">Tambah penugasan sekarang</a>
            </div>
        @endif
    </div>
</div>

@endsection
