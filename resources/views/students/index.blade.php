@extends('layouts.app')

@section('title', 'Siswa')
@section('subtitle', 'Data Siswa')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Daftar Siswa</h1>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Siswa
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if ($students->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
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
                            <td>
                                @if ($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto {{ $student->name }}" 
                                        style="width: 50px; height: 60px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-image"></i> Tidak ada
                                    </span>
                                @endif
                            </td>
                            <td><code>{{ $student->nis }}</code></td>
                            <td>
                                <strong>{{ $student->name }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $student->grade->name }}</span>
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
                <i class="bi bi-info-circle"></i> Belum ada data siswa. <a href="{{ route('students.create') }}">Tambah siswa sekarang</a>
            </div>
        @endif
    </div>
</div>

@endsection
