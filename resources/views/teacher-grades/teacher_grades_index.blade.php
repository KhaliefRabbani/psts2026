@extends('layouts.app')

@section('title', 'Guru Kelas')
@section('subtitle', 'Data Penugasan Guru ke Kelas')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Daftar Guru Kelas</h1>
    </div>
    <a href="{{ route('teacher-grades.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Penugasan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Fitur ini akan dilengkapi pada tahap selanjutnya.
        </div>
    </div>
</div>

@endsection
