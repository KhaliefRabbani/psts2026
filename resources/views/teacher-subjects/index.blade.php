@extends('layouts.app')

@section('title', 'Guru Mata Pelajaran')
@section('subtitle', 'Data Penugasan Guru ke Mata Pelajaran')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Daftar Penugasan Guru Mata Pelajaran</h1>
    </div>
    <a href="{{ route('teacher-subjects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Penugasan
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if ($teacherSubjects->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIP Guru</th>
                            <th>Nama Guru</th>
                            <th>Mata Pelajaran</th>
                            <th>SKS</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teacherSubjects as $index => $teacherSubject)
                        <tr>
                            <td>{{ ($teacherSubjects->currentPage() - 1) * $teacherSubjects->perPage() + $index + 1 }}</td>
                            <td><code>{{ $teacherSubject->teacher->nip }}</code></td>
                            <td>{{ $teacherSubject->teacher->name }}</td>
                            <td>{{ $teacherSubject->subject->name }}</td>
                            <td>
                                <span class="badge bg-success">{{ $teacherSubject->subject->sks }} SKS</span>
                            </td>
                            <td>
                                <a href="{{ route('teacher-subjects.show', $teacherSubject->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('teacher-subjects.edit', $teacherSubject->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('teacher-subjects.destroy', $teacherSubject->id) }}" method="POST" class="d-inline">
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
                {{ $teacherSubjects->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data penugasan guru mata pelajaran. <a href="{{ route('teacher-subjects.create') }}">Tambah penugasan sekarang</a>
            </div>
        @endif
    </div>
</div>

@endsection
