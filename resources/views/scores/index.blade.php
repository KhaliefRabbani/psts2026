@extends('layouts.app')

@section('title', 'Nilai')
@section('subtitle', 'Data Nilai Siswa')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Daftar Nilai</h1>
    </div>
    <a href="{{ route('scores.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Input Nilai
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if ($scores->count())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS Siswa</th>
                            <th>Nama Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Nilai</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($scores as $index => $score)
                        <tr>
                            <td>{{ ($scores->currentPage() - 1) * $scores->perPage() + $index + 1 }}</td>
                            <td><code>{{ $score->student->nis }}</code></td>
                            <td>{{ $score->student->name }}</td>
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
                            <td>
                                <a href="{{ route('scores.show', $score->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('scores.edit', $score->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('scores.destroy', $score->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Apakah anda yakin ingin menghapus nilai ini?')" 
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
                {{ $scores->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data nilai. <a href="{{ route('scores.create') }}">Input nilai sekarang</a>
            </div>
        @endif
    </div>
</div>

@endsection
