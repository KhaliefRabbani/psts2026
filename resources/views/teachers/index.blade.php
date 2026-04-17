@extends('layouts.app')

@section('title', 'Guru')
@section('subtitle', 'Data Guru')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Daftar Guru</h1>
    </div>
    <a href="{{ route('teachers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Guru
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if ($teachers->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat Lahir</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teachers as $index => $teacher)
                        <tr>
                            <td>{{ ($teachers->currentPage() - 1) * $teachers->perPage() + $index + 1 }}</td>
                            <td>
                                @if ($teacher->photo)
                                    <img src="{{ asset('storage/' . $teacher->photo) }}" alt="Foto {{ $teacher->name }}" 
                                        style="width: 50px; height: 60px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-image"></i> Tidak ada
                                    </span>
                                @endif
                            </td>
                            <td><code>{{ $teacher->nip }}</code></td>
                            <td>
                                <strong>{{ $teacher->name }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-{{ $teacher->gender == 'L' ? 'info' : 'danger' }}">
                                    {{ $teacher->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                            <td>{{ $teacher->birth_place }}</td>
                            <td>{{ $teacher->phone }}</td>
                            <td>
                                <a href="{{ route('teachers.show', $teacher->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Apakah anda yakin ingin menghapus guru ini?')" 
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
                {{ $teachers->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data guru. <a href="{{ route('teachers.create') }}">Tambah guru sekarang</a>
            </div>
        @endif
    </div>
</div>

@endsection
